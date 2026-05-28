<?php

namespace App\Http\Controllers\API\V1\Panel\Project;

use App\Http\Controllers\Controller;
use App\Services\Panel\Project\ProjectListService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ProjectListController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request            $request,
        ProjectListService $service,
    )
    {
        try {
            $result = $service->execute();
            return $this->successWithPagination($result);
        } catch (\Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
