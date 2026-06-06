<?php

namespace App\Http\Controllers\API\V1\Panel\Contact;

use App\Http\Controllers\Controller;
use App\Services\V1\Panel\Contact\ContactListService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;

class ContactListController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request            $request,
        ContactListService $service
    )
    {
        try {
            $result = $service->execute($request->user(), $request->integer("per_page", 10));
            return $this->successWithPagination($result);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
