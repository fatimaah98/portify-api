<?php

namespace App\Http\Controllers\API\V1\General\Menu;

use App\Http\Controllers\Controller;
use App\Services\V1\General\Menu\GetMenuService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;

class GetMenuController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request        $request,
        GetMenuService $service
    )
    {
        try {
            $result = $service->execute($request->domainUser);
            return $this->success($result);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
