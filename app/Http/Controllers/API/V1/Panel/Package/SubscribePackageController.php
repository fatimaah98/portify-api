<?php

namespace App\Http\Controllers\API\V1\Panel\Package;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Services\V1\Panel\Package\SubscribePackageService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;

class SubscribePackageController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request                 $request,
        SubscribePackageService $service,
        Package                 $package
    )
    {
        try {
            $result = $service->execute($request->user(), $package);
            return $this->created($result);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
