<?php

namespace App\Console\Commands;

use App\Enum\PackageTypeEnum;
use App\Models\Package;
use App\Models\User;
use App\Services\V1\General\Sms\SendSmsService;
use App\Services\V1\Panel\Package\ActivateUserPackageService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Throwable;

class ActivatePackageForEveryUser extends Command
{
    protected $signature = 'packages:activate-all {type}
        {--dry-run : Count the users that would be given the plan and write nothing}
        {--sms : Send the activation message to every user the plan is given to}
        {--force : Do not ask for a confirmation}';
    protected $description = 'Give every existing user the same subscription, one row each';

    public function handle(SendSmsService $sms): int
    {
        $type = PackageTypeEnum::tryFromName($this->argument("type"));
        if (!$type) {
            $this->error("The type must be one of quarterly or yearly.");
            return self::FAILURE;
        }
        /* the trial is once per user and is meant to be asked for, so it is not handed out in bulk */
        if ($type === PackageTypeEnum::FREE) {
            $this->error("The free plan is once per user and is never given in bulk. Use quarterly or yearly.");
            return self::FAILURE;
        }
        $package = Package::firstWhere("type", $type);
        if (!$package) {
            $this->error("There is no [{$this->argument('type')}] row in the packages table.");
            return self::FAILURE;
        }
        $users = $this->pending($package);
        $total = $users->count();
        if (!$total) {
            $this->info("Every user already holds a [{$package->title}] plan that has not expired.");
            return self::SUCCESS;
        }
        $this->line("[$total] users would be given [{$package->title}] for {$package->duration} days, "
            . "until " . Carbon::now()->addDays($package->duration)->toDateString() . ".");
        if ($this->option("dry-run")) {
            /* nothing was written, so the count above is the whole answer */
            $this->info("Dry run, nothing was written.");
            return self::SUCCESS;
        }
        if (!$this->option("force") && !$this->confirm("Write a subscription row for all [$total] of them?")) {
            $this->info("Nothing was written.");
            return self::SUCCESS;
        }
        return $this->activate($sms, $users, $package);
    }

    /**
     * Everyone who does not already hold a live row of this plan. Re-running the command is safe
     * because a user drops out of this list the moment the row is written.
     */
    private function pending(Package $package): Builder
    {
        return User::query()->whereDoesntHave("packages", function (Builder $query) use ($package) {
            $query->where("package_id", $package->id)
                /* expired_at is nullable, and a row without a date is not a period anyone is inside of */
                ->whereNotNull("expired_at")
                ->where("expired_at", ">", Carbon::now());
        });
    }

    /**
     * One row per user, written by the same service the single activation uses.
     */
    private function activate(SendSmsService $sms, Builder $users, Package $package): int
    {
        $activate = new ActivateUserPackageService();
        $activated = 0;
        $failed = [];
        /* the table is walked in pages so a large user list is never held in memory at once */
        $users->chunkById(100, function (Collection $chunk) use ($sms, $activate, $package, &$activated, &$failed) {
            foreach ($chunk as $user) {
                try {
                    $userPackage = $activate->execute($user, $package);
                    $activate->closeRequest($user, $package, $userPackage);
                    $activated++;
                    if ($this->option("sms")) {
                        $this->notify($sms, $user, $package);
                    }
                } catch (Throwable $exception) {
                    /* one bad row must not stop the run, so the phone is collected and reported at the end */
                    report($exception);
                    $failed[] = "$user->phone: {$exception->getMessage()}";
                }
            }
        });
        $this->info("[$activated] users now hold [{$package->title}].");
        if ($failed) {
            $this->error("[" . count($failed) . "] failed:");
            foreach ($failed as $failure) {
                $this->line("  $failure");
            }
            return self::FAILURE;
        }
        return self::SUCCESS;
    }

    /**
     * The same sentence the single activation sends. Off unless --sms is given, because a bulk run
     * would otherwise message the whole user table at once.
     */
    private function notify(SendSmsService $sms, User $user, Package $package): void
    {
        try {
            $sms->execute($user->phone, ActivateUserPackageService::activatedMessage($package));
        } catch (Throwable $exception) {
            /* the subscription is already saved, so a failed message must not read as a failed activation */
            report($exception);
            $this->warn("[$user->phone] is subscribed but the sms failed: {$exception->getMessage()}");
        }
    }
}
