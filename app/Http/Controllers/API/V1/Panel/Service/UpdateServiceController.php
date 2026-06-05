<?php

namespace App\Http\Controllers\API\V1\Panel\Service;

use App\Data\V1\Panel\Service\UpdateServiceData;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Panel\Service\UpdateServiceRequest;
use App\Models\UserService;
use App\Services\V1\Panel\Service\UpdateServiceService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Routing\Attributes\Controllers\Authorize;

class UpdateServiceController extends Controller
{
    use ApiResponse, AuthorizesRequests;

    /**
     * Handle the incoming request.
     */
    #[Authorize("update", "service")]
    public function __invoke(
        UpdateServiceRequest $request,
        UpdateServiceService $updateServiceService,
        UserService          $service,
    )
    {
        try {
            $dto = UpdateServiceData::from($request->validated());
            $result = $updateServiceService->execute($dto, $service);
            return $this->success($result->id);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
