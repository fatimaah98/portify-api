<?php

namespace App\Http\Controllers\API\V1\Admin\User;

use App\Enum\RoleEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Admin\User\UpdateUserRoleRequest;
use App\Http\Resources\V1\Admin\User\AdminUserResource;
use App\Models\User;
use App\Services\V1\Admin\User\UpdateUserRoleService;
use App\Traits\ApiResponse;
use DomainException;
use Illuminate\Http\JsonResponse;

class UpdateUserRoleController extends Controller
{
    use ApiResponse;

    public function __invoke(
        UpdateUserRoleRequest $request,
        User $user,
        UpdateUserRoleService $service
    ): JsonResponse {
        try {
            $user = $service->execute(
                $request->user(),
                $user,
                RoleEnum::from($request->integer("role"))
            );

            return $this->success(new AdminUserResource($user));
        } catch (DomainException $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
