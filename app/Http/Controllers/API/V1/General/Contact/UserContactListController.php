<?php

namespace App\Http\Controllers\API\V1\General\Contact;

use App\Http\Controllers\Controller;
use App\Services\V1\General\Contact\UserContactListService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;

class UserContactListController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request                $request,
        UserContactListService $service,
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
