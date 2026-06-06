<?php

namespace App\Http\Controllers\API\V1\Panel\Contact;

use App\Data\V1\Panel\Contact\CreateContactData;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Panel\Contact\CreateContactRequest;
use App\Services\V1\Panel\Contact\CreateContactService;
use App\Traits\ApiResponse;
use Exception;

class CreateContactController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(
        CreateContactRequest $request,
        CreateContactService $service
    )
    {
        try {
            $dto = CreateContactData::from($request->validated());
            $result = $service->execute($dto, $request->user());
            return $this->success($result->id);
        } catch (Exception $exception) {
            return $this->validationError($exception->getMessage());
        }
    }
}
