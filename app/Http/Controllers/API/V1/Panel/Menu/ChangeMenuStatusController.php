<?php

namespace App\Http\Controllers\API\V1\Panel\Menu;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Services\V1\Panel\Menu\ChangeMenuStatusService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;

class ChangeMenuStatusController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request                 $request,
        ChangeMenuStatusService $service,
        MenuItem                $menuItem
    )
    {
        try {
            $service->execute($menuItem);
            return $this->success();
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
