<?php

namespace App\Services\V1\Panel\Package;

use App\Enum\PackageRequestStatusEnum;
use App\Enum\PackageTypeEnum;
use App\Models\Package;
use App\Models\PackageRequest;
use App\Models\User;
use App\Models\UserPackage;
use DomainException;
use Exception;
use Illuminate\Support\Facades\DB;

class SubscribePackageService
{
    public const FREE_USED_MESSAGE = "اشتراک رایگان یک‌بار بیشتر قابل استفاده نیست. برای ادامه، پلن ماهانه یا سالانه را انتخاب کنید.";
    public const PENDING_REQUEST_MESSAGE = "درخواست پکیج قبلی شما هنوز در انتظار بررسی است.";

    /**
     * Activate the free package immediately or store a paid package for the admin to review.
     *
     * @return array{active_package: ?UserPackage, package_request: ?PackageRequest}
     * @throws Exception
     */
    public function execute(User $user, Package $package): array
    {
        return DB::transaction(function () use ($user, $package) {
            /* every selection for this user is serialized, including simultaneous free activations */
            User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            $hasPendingRequest = $user->packageRequests()
                ->where("status", PackageRequestStatusEnum::PENDING)
                ->exists();

            if ($hasPendingRequest) {
                throw new DomainException(self::PENDING_REQUEST_MESSAGE);
            }

            if ($package->type === PackageTypeEnum::FREE) {
                if (!(new CanActivateFreePackageService())->execute($user)) {
                    throw new Exception(self::FREE_USED_MESSAGE);
                }

                $activePackage = (new ActivateUserPackageService())->execute($user, $package);

                return [
                    "active_package" => $activePackage,
                    "package_request" => null,
                ];
            }

            return [
                "active_package" => null,
                "package_request" => $this->requestPaid($user, $package),
            ];
        });
    }

    private function requestPaid(User $user, Package $package): PackageRequest
    {
        return $user->packageRequests()->create([
            "package_id" => $package->id,
            "status" => PackageRequestStatusEnum::PENDING,
        ])->setRelation("package", $package);
    }
}
