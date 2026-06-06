<?php

namespace App\Http\Controllers\API\V1\Panel\Contact;

use App\Data\V1\Panel\Contact\UpdateContactData;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Panel\Contact\UpdateContactRequest;
use App\Models\Contact;
use App\Services\V1\Panel\Contact\UpdateContactService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Routing\Attributes\Controllers\Authorize;

class UpdateContactController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    #[Authorize("update", 'contact')]
    public function __invoke(
        UpdateContactRequest $request,
        UpdateContactService $service,
        Contact              $contact
    )
    {
        try {
            $dto = UpdateContactData::from($request->validated());
            $result = $service->execute($dto, $contact);
            return $this->success($result->id);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
