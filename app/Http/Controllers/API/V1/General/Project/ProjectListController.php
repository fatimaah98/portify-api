<?php

namespace App\Http\Controllers\API\V1\General\Project;

use App\Http\Controllers\Controller;
use App\Services\V1\General\Project\ProjectListService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;

class ProjectListController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request            $request,
        ProjectListService $service
    )
    {
        try {
            $result = $service->execute($request->domainUser, $request->integer("per_page", 10));
            return $this->successWithPagination($result);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
