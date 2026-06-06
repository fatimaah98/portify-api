<?php

namespace App\Services\V1\Panel\Contact;

use App\Data\V1\Panel\Contact\CreateContactData;
use App\Models\Contact;
use App\Models\User;

class CreateContactService
{
    /**
     * @param CreateContactData $dto
     * @param User $user
     * @return Contact
     */
    public function execute(CreateContactData $dto, User $user): Contact
    {
        return $user->contacts()->create($dto->toArray());
    }
}
