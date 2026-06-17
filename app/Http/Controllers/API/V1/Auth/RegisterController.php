<?php

namespace App\Http\Controllers\API\V1\Auth;

use App\Data\V1\Auth\RegisterData;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Auth\RegisterRequest;
use App\Services\V1\Auth\RegisterService;
use App\Traits\ApiResponse;
use Exception;

class RegisterController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        RegisterRequest $request,
        RegisterService $service
    )
    {
        try {
            $dto = RegisterData::from($request->validated());
            $result = $service->execute($dto);
            return $this->success($result);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
