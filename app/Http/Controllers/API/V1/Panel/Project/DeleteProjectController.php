<?php

namespace App\Http\Controllers\API\V1\Panel\Project;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\V1\Panel\Project\DeleteProjectService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;

class DeleteProjectController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request              $request,
        Project              $project,
        DeleteProjectService $service,
    )
    {
        try {
            $service->execute($project);
            return $this->success();
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
