<?php

namespace App\Http\Controllers\API\V1\General\Package;

use App\Http\Controllers\Controller;
use App\Services\V1\General\Package\GetPackagesService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;

class PackageListController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request            $request,
        GetPackagesService $service
    )
    {
        try {
            $result = $service->execute();
            return $this->success($result);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
