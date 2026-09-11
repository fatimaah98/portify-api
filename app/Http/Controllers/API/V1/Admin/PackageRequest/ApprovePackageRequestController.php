<?php

namespace App\Http\Controllers\API\V1\Admin\PackageRequest;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\Admin\Package\AdminPackageRequestResource;
use App\Http\Resources\V1\Admin\Package\AdminSubscriptionResource;
use App\Models\PackageRequest;
use App\Services\V1\Admin\PackageRequest\ApprovePackageRequestService;
use App\Traits\ApiResponse;
use DomainException;
use Illuminate\Http\JsonResponse;

class ApprovePackageRequestController extends Controller
{
    use ApiResponse;

    public function __invoke(
        PackageRequest $packageRequest,
        ApprovePackageRequestService $service
    ): JsonResponse {
        try {
            $result = $service->execute($packageRequest);

            return $this->success([
                "package_request" => new AdminPackageRequestResource($result["package_request"]),
                "subscription" => new AdminSubscriptionResource($result["subscription"]),
            ]);
        } catch (DomainException $exception) {
            return $this->validationError($exception->getMessage(), code: 409);
        }
    }
}
