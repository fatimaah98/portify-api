<?php

namespace App\Http\Controllers\API\V1\Panel\Profile;

use App\Data\V1\Panel\Profile\UpdateProfileData;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Panel\Profile\UpdateProfileRequest;
use App\Services\V1\Panel\Profile\UpdateProfileService;
use App\Traits\ApiResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class UpdateProfileController extends Controller
{
    use ApiResponse, AuthorizesRequests;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        UpdateProfileRequest $request,
        UpdateProfileService $service,
    )
    {
        try {
            $dto = UpdateProfileData::from($request->validated());
            $result = $service->execute($dto, Auth::user());
            return $this->success($result->id);
        } catch (\Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
