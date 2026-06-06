<?php

namespace App\Http\Controllers\API\V1\Panel\Contact;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Services\V1\Panel\Contact\DeleteContactService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Routing\Attributes\Controllers\Authorize;

class DeleteContactController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    #[Authorize("delete", "contact")]
    public function __invoke(
        DeleteContactService $service,
        Contact              $contact,
    )
    {
        try {
            $service->execute($contact);
            return $this->success();
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
