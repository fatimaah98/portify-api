<?php

namespace App\Http\Controllers\API\V1\Panel\Project;

use App\Data\V1\Panel\Project\CreateProjectData;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Panel\Project\CreateProjectRequest;
use App\Models\Project;
use App\Services\V1\Panel\Project\CreateProjectService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Routing\Attributes\Controllers\Authorize;

class CreateProjectController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    #[Authorize("create", Project::class)]
    public function __invoke(
        CreateProjectRequest $request,
        CreateProjectService $service
    )
    {
        try {
            $dto = CreateProjectData::from($request->validated());
            $result = $service->execute($dto , $request->user());
            return $this->success($result->id);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
