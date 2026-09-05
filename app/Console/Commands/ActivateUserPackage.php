<?php

namespace App\Console\Commands;

use App\Enum\PackageRequestStatusEnum;
use App\Enum\PackageTypeEnum;
use App\Models\Package;
use App\Models\User;
use App\Models\UserPackage;
use App\Services\V1\General\Sms\SendSmsService;
use App\Services\V1\Panel\Package\CanActivateFreePackageService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Throwable;

class ActivateUserPackage extends Command
{
    protected $signature = 'packages:activate {phone} {type}';
    protected $description = 'Activate a subscription by hand once the payment has arrived';

    public function handle(SendSmsService $sms): int
    {
        $user = User::firstWhere("phone", $this->argument("phone"));
        if (!$user) {
            $this->error("No user has this phone number.");
            return self::FAILURE;
        }
        $type = $this->type($this->argument("type"));
        if (!$type) {
            $this->error("The type must be one of free, monthly or yearly.");
            return self::FAILURE;
        }
        /* the trial is once per user and is never renewed, so the command may not hand out a second one */
        if ($type === PackageTypeEnum::FREE && !(new CanActivateFreePackageService())->execute($user)) {
            $this->error("This user has had a subscription before, so the free plan is no longer available.");
            return self::FAILURE;
        }
        $package = Package::firstWhere("type", $type);
        if (!$package) {
            $this->error("There is no [{$this->argument('type')}] row in the packages table.");
            return self::FAILURE;
        }
        /* a new row every time, never a new expired_at on the old one: the warning stamps sit on the row,
           so moving the date would leave the new period with both warnings already sent */
        $userPackage = $user->packages()->create([
            "package_id" => $package->id,
            "started_at" => Carbon::now(),
            /* the period starts today, and days left on a previous plan are not carried over */
            "expired_at" => Carbon::now()->addDays($package->duration),
        ]);
        $this->closeRequest($user, $package, $userPackage);
        $this->notify($sms, $user, $package);
        $this->info("[{$package->title}] is active until {$userPackage->expired_at->toDateTimeString()}.");
        return self::SUCCESS;
    }

    /**
     * The request the user made from the panel is what this command answers, so it is closed here.
     */
    private function closeRequest(User $user, Package $package, UserPackage $userPackage): void
    {
        $packageRequest = $user->packageRequests()
            ->where("status", PackageRequestStatusEnum::PENDING)
            ->where("package_id", $package->id)
            ->oldest()
            ->first();
        if (!$packageRequest) {
            /* activating without a request is allowed, so this is only worth a note */
            $this->warn("There was no pending request for this plan. Activated anyway.");
            return;
        }
        $packageRequest->update([
            "status" => PackageRequestStatusEnum::ACTIVATED,
            "activated_at" => Carbon::now(),
            "user_package_id" => $userPackage->id,
        ]);
    }

    /**
     * The user paid outside the app, so the only sign the plan is on is this message.
     */
    private function notify(SendSmsService $sms, User $user, Package $package): void
    {
        try {
            $sms->execute(
                $user->phone,
                "اشتراک پورتفولیو شما فعال شد و تا $package->duration روز آینده سایت شما در دسترس است."
            );
        } catch (Throwable $exception) {
            /* the subscription is already saved, so a failed message must not read as a failed activation */
            report($exception);
            $this->error("The subscription is active but the sms failed: {$exception->getMessage()}");
        }
    }

    /**
     * The plan is named on the command line, and the type is what identifies it in the table.
     */
    private function type(string $type): ?PackageTypeEnum
    {
        return match (strtolower($type)) {
            "free" => PackageTypeEnum::FREE,
            "monthly" => PackageTypeEnum::MONTHLY,
            "yearly" => PackageTypeEnum::YEARLY,
            default => null,
        };
    }
}
