<?php

namespace App\Http\Controllers\API\V1\Panel\Project;

use App\Data\V1\Panel\Project\UpdateProjectData;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Panel\Project\UpdateProjectRequest;
use App\Models\Project;
use App\Services\V1\Panel\Project\UpdateProjectService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Routing\Attributes\Controllers\Authorize;

class UpdateProjectController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    #[Authorize("update", 'project')]
    public function __invoke(
        UpdateProjectRequest $request,
        UpdateProjectService $service,
        Project              $project
    )
    {
        try {
            $dto = UpdateProjectData::from($request->validated());
            $result = $service->execute($dto, $project);
            return $this->success($result);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
