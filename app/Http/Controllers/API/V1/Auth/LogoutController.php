<?php

namespace App\Http\Controllers\API\V1\Auth;

use App\Http\Controllers\Controller;
use App\Services\V1\Auth\LogoutService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request       $request,
        LogoutService $service
    )
    {
        try {
            $service->execute($request->user());
            return $this->success();
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
