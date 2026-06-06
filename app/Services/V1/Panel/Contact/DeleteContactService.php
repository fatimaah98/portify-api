<?php

namespace App\Services\V1\Panel\Contact;

use App\Models\Contact;

class DeleteContactService
{
    public function execute(Contact $contact): void
    {
        $contact->delete();
    }
}
