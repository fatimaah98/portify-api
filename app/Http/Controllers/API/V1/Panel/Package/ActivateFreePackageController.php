<?php

namespace App\Http\Controllers\API\V1\Panel\Package;

use App\Http\Controllers\Controller;
use App\Services\V1\Panel\Package\ActivateFreePackageService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;

class ActivateFreePackageController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request                    $request,
        ActivateFreePackageService $service
    )
    {
        try {
            $result = $service->execute($request->user());
            return $this->created($result);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
