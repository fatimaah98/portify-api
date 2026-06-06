<?php

namespace App\Http\Controllers\API\V1\Panel\Menu;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use App\V1\Panel\Menu\GetMenuService;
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
            $result = $service->execute($request->user());
            return $this->success($result);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
