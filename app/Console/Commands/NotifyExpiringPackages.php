<?php

namespace App\Console\Commands;

use App\Models\UserPackage;
use App\Services\V1\General\Sms\SendSmsService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Throwable;

class NotifyExpiringPackages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'packages:notify-expiring';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Warn users whose subscription is about to expire';

    /**
     * Days before expiry each of the two warnings goes out.
     */
    private const FIRST_WARNING_DAYS = 7;
    private const LAST_WARNING_DAYS = 1;

    /**
     * Execute the console command.
     */
    public function handle(SendSmsService $sms): void
    {
        /* taking the site down needs no command: the middleware reads expired_at on every request */
        $sent = $this->notify($sms, self::FIRST_WARNING_DAYS, "first_warning_at")
            + $this->notify($sms, self::LAST_WARNING_DAYS, "last_warning_at");
        $this->info("$sent warning(s) sent.");
    }

    /**
     * Sends one of the two warnings to every subscription that is inside the window and has not had it yet.
     */
    private function notify(SendSmsService $sms, int $days, string $column): int
    {
        $sent = 0;
        $userPackages = UserPackage::query()
            ->with("user.activePackage")
            ->whereNull($column)
            ->whereNotNull("expired_at")
            ->where("expired_at", ">", Carbon::now())
            ->where("expired_at", "<=", Carbon::now()->addDays($days))
            /* a plan shorter than the window would be warned the day it starts, which is the 5 day trial */
            ->whereHas("package", fn(Builder $query) => $query->where("duration", ">", $days))
            ->get();
        foreach ($userPackages as $userPackage) {
            /* a user who renewed early keeps the old row, and that row must not warn about a site that stays up */
            if (!$userPackage->user || $userPackage->user->activePackage?->id !== $userPackage->id) {
                continue;
            }
            if (!$userPackage->user->phone) {
                continue;
            }
            try {
                $sms->execute($userPackage->user->phone, $this->message($userPackage));
            } catch (Throwable $exception) {
                /* one unreachable number must not stop the rest of the run; the row stays unstamped and retries tomorrow */
                report($exception);
                $this->error("failed for {$userPackage->user_id}: {$exception->getMessage()}");
                continue;
            }
            $userPackage->update([$column => Carbon::now()]);
            $sent++;
        }
        return $sent;
    }

    /**
     * One template for both warnings; the number of days comes from the row itself.
     */
    private function message(UserPackage $userPackage): string
    {
        $days = max(1, (int)ceil(Carbon::now()->diffInDays($userPackage->expired_at)));
        return "اشتراک پورتفولیو شما $days روز دیگر تمام می‌شود و بعد از آن سایت شما از دسترس خارج می‌شود."
            . " برای ادامه انتشار، اشتراک خود را تمدید کنید.";
    }
}
