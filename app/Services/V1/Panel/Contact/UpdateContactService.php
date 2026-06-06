<?php

namespace App\Services\V1\Panel\Contact;

use App\Data\V1\Panel\Contact\UpdateContactData;
use App\Models\Contact;

class UpdateContactService
{
    public function execute(UpdateContactData $dto, Contact $contact): Contact
    {
        $contact->update($dto->toArray());
        return $contact->refresh();
    }
}
