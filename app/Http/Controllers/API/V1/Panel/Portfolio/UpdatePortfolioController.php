<?php

namespace App\Http\Controllers\API\V1\Panel\Portfolio;

use App\Data\V1\Panel\Portfolio\UpdatePortfolioData;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Panel\Portfolio\UpdatePortfolioRequest;
use App\Services\V1\Panel\Portfolio\UpdatePortfolioService;
use App\Traits\ApiResponse;
use Exception;

class UpdatePortfolioController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        UpdatePortfolioRequest $request,
        UpdatePortfolioService $service
    )
    {
        try {
            $dto = UpdatePortfolioData::from($request->validated());
            $result = $service->execute($dto, $request->user());
            return $this->success($result);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
