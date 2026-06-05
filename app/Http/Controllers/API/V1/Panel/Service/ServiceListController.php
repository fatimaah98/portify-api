<?php

namespace App\Http\Controllers\API\V1\Panel\Service;

use App\Http\Controllers\Controller;
use App\Services\V1\Panel\Service\ServiceListService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class ServiceListController extends Controller
{
    use ApiResponse, AuthorizesRequests;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request            $request,
        ServiceListService $service
    )
    {
        try {
            $pagination = $service->execute($request->user(), $request->integer("per_page", 10));
            return $this->successWithPagination($pagination);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
