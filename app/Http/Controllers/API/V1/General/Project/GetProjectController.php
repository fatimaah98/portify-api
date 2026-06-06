<?php

namespace App\Http\Controllers\API\V1\General\Project;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\V1\General\Project\GetProjectService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;

class GetProjectController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request           $request,
        Project           $project,
        GetProjectService $service
    )
    {
        try {
            $result = $service->execute($request->domainUser, $project);
            return $this->success($result);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
