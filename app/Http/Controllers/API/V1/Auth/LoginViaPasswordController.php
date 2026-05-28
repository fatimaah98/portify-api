<?php

namespace App\Http\Controllers\API\V1\Auth;

use App\Data\V1\Auth\LoginViaPasswordData;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Auth\LoginViaPasswordRequest;
use App\Services\V1\Auth\LoginViaPasswordService;
use App\Traits\ApiResponse;

class LoginViaPasswordController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        LoginViaPasswordRequest $request,
        LoginViaPasswordService $service
    )
    {
        try {
            $dto = LoginViaPasswordData::from($request->validated());
            $result = $service->execute($dto);
            return $this->success($result);
        } catch (\Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
