<?php

namespace App\Http\Controllers\API\V1\Panel\Service;

use App\Http\Controllers\Controller;
use App\Services\Panel\Service\ServiceListService;
use App\Traits\ApiResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use phpDocumentor\Reflection\Types\This;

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
            $pagination = $service->execute($request->integer("per_page", 10));
            return $this->successWithPagination($pagination);
        } catch (\Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
