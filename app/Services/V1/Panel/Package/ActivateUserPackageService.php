<?php

namespace App\Services\V1\Panel\Package;

use App\Enum\PackageRequestStatusEnum;
use App\Models\Package;
use App\Models\User;
use App\Models\UserPackage;
use Carbon\Carbon;

class ActivateUserPackageService
{
    /**
     * The only place a paid subscription row is written, so one activation and a bulk one can never
     * disagree about the period. A second writer that computes expired_at on its own is how a row
     * ends up naming the quarterly plan with most of a year left on it.
     */
    public function execute(User $user, Package $package): UserPackage
    {
        /* a new row every time, never a new expired_at on the old one: the warning stamps sit on the row,
           so moving the date would leave the new period with both warnings already sent */
        $userPackage = $user->packages()->create([
            "package_id" => $package->id,
            "started_at" => Carbon::now(),
            /* the length of the period is the duration of the plan and nothing else, and days left on a
               previous plan are not carried over */
            "expired_at" => Carbon::now()->addDays($package->duration),
        ]);
        /* the caller already has the plan in hand, so the resource and the sms do not load it again */
        return $userPackage->setRelation("package", $package);
    }

    /**
     * The request the user made from the panel is what an activation answers, so it is closed here.
     * False means the plan was activated without the user having asked for it, which is allowed.
     */
    public function closeRequest(User $user, Package $package, UserPackage $userPackage): bool
    {
        $packageRequest = $user->packageRequests()
            ->where("status", PackageRequestStatusEnum::PENDING)
            ->where("package_id", $package->id)
            ->oldest()
            ->first();
        if (!$packageRequest) {
            return false;
        }
        $packageRequest->update([
            "status" => PackageRequestStatusEnum::ACTIVATED,
            "activated_at" => Carbon::now(),
            "user_package_id" => $userPackage->id,
        ]);
        return true;
    }

    /**
     * The user paid outside the app, so this message is the only sign the plan is on.
     * Both activation commands send this same sentence.
     */
    public static function activatedMessage(Package $package): string
    {
        return "اشتراک پورتفولیو شما فعال شد و تا $package->duration روز آینده سایت شما در دسترس است.";
    }
}
