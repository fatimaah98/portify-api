<?php

namespace App\Services\V1\Admin\PackageRequest;

use App\Enum\PackageRequestStatusEnum;
use App\Models\PackageRequest;
use App\Models\User;
use App\Models\UserPackage;
use App\Services\V1\Panel\Package\ActivateUserPackageService;
use DomainException;
use Illuminate\Support\Facades\DB;

class ApprovePackageRequestService
{
    public const NOT_PENDING_MESSAGE = "این درخواست دیگر در وضعیت انتظار نیست.";

    /**
     * @return array{package_request: PackageRequest, subscription: UserPackage}
     */
    public function execute(PackageRequest $packageRequest): array
    {
        return DB::transaction(function () use ($packageRequest): array {
            User::query()
                ->whereKey($packageRequest->user_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRequest = PackageRequest::query()
                ->with(["user", "package"])
                ->lockForUpdate()
                ->findOrFail($packageRequest->id);

            if ($lockedRequest->status !== PackageRequestStatusEnum::PENDING) {
                throw new DomainException(self::NOT_PENDING_MESSAGE);
            }

            $subscription = (new ActivateUserPackageService())->execute(
                $lockedRequest->user,
                $lockedRequest->package
            );
            $subscription->setRelation("package", $lockedRequest->package);

            $lockedRequest->update([
                "status" => PackageRequestStatusEnum::ACTIVATED,
                "activated_at" => now(),
                "user_package_id" => $subscription->id,
            ]);

            $lockedRequest->setRelation("userPackage", $subscription);
            $lockedRequest->setRelation("user", $lockedRequest->user);
            $lockedRequest->setRelation("package", $lockedRequest->package);

            return [
                "package_request" => $lockedRequest,
                "subscription" => $subscription,
            ];
        });
    }
}
