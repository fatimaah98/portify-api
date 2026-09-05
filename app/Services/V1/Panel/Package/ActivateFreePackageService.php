<?php

namespace App\Services\V1\Panel\Package;

use App\Enum\PackageTypeEnum;
use App\Http\Resources\V1\Panel\ActivePackage\ActivePackageResource;
use App\Models\Package;
use App\Models\User;
use Carbon\Carbon;
use Exception;

class ActivateFreePackageService
{
    /**
     * Starts the trial. It is not created at registration so the clock only runs once the user asks for it.
     *
     * @throws Exception
     */
    public function execute(User $user): ActivePackageResource
    {
        /* one row is enough to know the trial was used, expired or not, so it can never be taken twice */
        if ($user->packages()->exists()) {
            throw new Exception("You have already used a subscription.");
        }
        $package = Package::firstWhere("type", PackageTypeEnum::FREE);
        if (!$package) {
            throw new Exception("The free package is not available.");
        }
        $userPackage = $user->packages()->create([
            "package_id" => $package->id,
            "started_at" => Carbon::now(),
            "expired_at" => Carbon::now()->addDays($package->duration),
        ]);
        return new ActivePackageResource($userPackage->setRelation("package", $package));
    }
}
