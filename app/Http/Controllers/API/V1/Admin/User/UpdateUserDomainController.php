<?php

namespace App\Http\Controllers\API\V1\Admin\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Admin\User\UpdateUserDomainRequest;
use App\Http\Resources\V1\Admin\User\AdminUserResource;
use App\Models\User;
use App\Services\V1\Admin\User\UpdateUserDomainService;
use App\Traits\ApiResponse;
use DomainException;
use Illuminate\Http\JsonResponse;

class UpdateUserDomainController extends Controller
{
    use ApiResponse;

    public function __invoke(
        UpdateUserDomainRequest $request,
        User $user,
        UpdateUserDomainService $service
    ): JsonResponse {
        try {
            $user = $service->execute($user, $request->validated("domain"));

            return $this->success(new AdminUserResource($user));
        } catch (DomainException $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
