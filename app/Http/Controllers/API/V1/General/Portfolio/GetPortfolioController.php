<?php

namespace App\Http\Controllers\API\V1\General\Portfolio;

use App\Http\Controllers\Controller;
use App\Services\V1\General\Portfolio\GetPortfolioService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;

class GetPortfolioController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request             $request,
        GetPortfolioService $service
    )
    {
        try {
            $result = $service->execute($request->domainUser);
            return $this->success($result);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
