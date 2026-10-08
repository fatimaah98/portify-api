<?php

namespace App\Console\Commands;

use App\Enum\PackageTypeEnum;
use App\Models\Package;
use App\Models\User;
use App\Services\V1\General\Sms\SendSmsService;
use App\Services\V1\Panel\Package\ActivateUserPackageService;
use App\Services\V1\Panel\Package\CanActivateFreePackageService;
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
        $type = PackageTypeEnum::tryFromName($this->argument("type"));
        if (!$type) {
            $this->error("The type must be one of free, quarterly or yearly.");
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
        /* the row is written by the service, so this command and packages:activate-all give the same period */
        $activate = new ActivateUserPackageService();
        $userPackage = $activate->execute($user, $package);
        if (!$activate->closeRequest($user, $package, $userPackage)) {
            /* activating without a request is allowed, so this is only worth a note */
            $this->warn("There was no pending request for this plan. Activated anyway.");
        }
        $this->notify($sms, $user, $package);
        $this->info("[{$package->title}] is active until {$userPackage->expired_at->toDateTimeString()}.");
        return self::SUCCESS;
    }

    /**
     * The user paid outside the app, so the only sign the plan is on is this message.
     */
    private function notify(SendSmsService $sms, User $user, Package $package): void
    {
        try {
            $sms->execute($user->phone, ActivateUserPackageService::activatedMessage($package));
        } catch (Throwable $exception) {
            /* the subscription is already saved, so a failed message must not read as a failed activation */
            report($exception);
            $this->error("The subscription is active but the sms failed: {$exception->getMessage()}");
        }
    }
}
