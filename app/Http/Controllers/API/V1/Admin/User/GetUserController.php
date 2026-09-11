<?php

namespace App\Http\Controllers\API\V1\Admin\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\V1\Admin\User\GetUserService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class GetUserController extends Controller
{
    use ApiResponse;

    public function __invoke(User $user, GetUserService $service): JsonResponse
    {
        return $this->success($service->execute($user));
    }
}
