<?php

namespace App\Http\Controllers\API\V1\General\UserService;

use App\Http\Controllers\Controller;
use App\Services\V1\General\UserService\GetUserServiceService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;

class GetUserServiceController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request               $request,
        GetUserServiceService $service
    )
    {
        try {
            $result = $service->execute($request->domainUser);
            return $this->successWithPagination($result);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
