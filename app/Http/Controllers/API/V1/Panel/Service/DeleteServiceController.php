<?php

namespace App\Http\Controllers\API\V1\Panel\Service;

use App\Http\Controllers\Controller;
use App\Models\UserService;
use App\Services\V1\Panel\Service\DeleteServiceService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;

class DeleteServiceController extends Controller
{
    use ApiResponse, AuthorizesRequests;

    /**
     * Handle the incoming request.
     */
    #[Authorize("delete", "userService")]
    public function __invoke(
        Request              $request,
        UserService          $userService,
        DeleteServiceService $service
    )
    {
        try {
            $service->execute($userService);
            return $this->success();
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
