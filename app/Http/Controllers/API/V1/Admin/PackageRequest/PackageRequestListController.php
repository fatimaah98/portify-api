<?php

namespace App\Http\Controllers\API\V1\Admin\PackageRequest;

use App\Http\Controllers\Controller;
use App\Services\V1\Admin\PackageRequest\PackageRequestListService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PackageRequestListController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request, PackageRequestListService $service): JsonResponse
    {
        $perPage = min(max($request->integer("per_page", 15), 1), 100);

        return $this->successWithPagination(
            $service->execute($perPage, $request->input("filter.status"))
        );
    }
}
