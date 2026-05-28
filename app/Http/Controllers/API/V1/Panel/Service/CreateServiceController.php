<?php

namespace App\Http\Controllers\API\V1\Panel\Service;

use App\Data\V1\Panel\Service\CreateServiceData;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Panel\Service\CreateServiceRequest;
use App\Services\V1\Panel\Service\CreateServiceService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Support\Facades\Auth;
use Laravel\Telescope\AuthorizesRequests;

class CreateServiceController extends Controller
{
    use ApiResponse, AuthorizesRequests;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        CreateServiceRequest $request,
        CreateServiceService $service,
    )
    {
        try {
            $dto = CreateServiceData::from($request->validated());
            $result = $service->execute($dto, Auth::user());
            return $this->success($result->id);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
