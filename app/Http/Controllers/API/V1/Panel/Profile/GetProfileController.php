<?php

namespace App\Http\Controllers\API\V1\Panel\Profile;

use App\Http\Controllers\Controller;
use App\Panel\Profile\GetProfileService;
use App\Traits\ApiResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class GetProfileController extends Controller
{
    use ApiResponse, AuthorizesRequests;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request           $request,
        GetProfileService $service
    )
    {
        try {
            $result = $service->execute();
            return $this->success($result);
        } catch (\Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
