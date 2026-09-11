<?php

namespace App\Http\Controllers\API\V1\Panel\Package;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\Panel\ActivePackage\ActivePackageResource;
use App\Http\Resources\V1\Panel\PackageRequest\PackageRequestResource;
use App\Models\Package;
use App\Services\V1\Panel\Package\SubscribePackageService;
use App\Traits\ApiResponse;
use DomainException;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubscribePackageController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request                 $request,
        SubscribePackageService $service,
        Package                 $package
    ): JsonResponse
    {
        try {
            $result = $service->execute($request->user(), $package);

            return $this->success([
                "active_package" => $result["active_package"]
                    ? new ActivePackageResource($result["active_package"])
                    : null,
                "package_request" => $result["package_request"]
                    ? new PackageRequestResource($result["package_request"])
                    : null,
            ]);
        } catch (DomainException $exception) {
            return $this->validationError($exception->getMessage(), code: 409);
        } catch (Exception $exception) {
            if ($exception->getMessage() !== SubscribePackageService::FREE_USED_MESSAGE) {
                throw $exception;
            }

            return $this->validationError($exception->getMessage());
        }
    }
}
