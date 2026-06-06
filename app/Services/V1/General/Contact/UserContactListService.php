<?php

namespace App\Services\V1\General\Contact;

use App\Models\User;

class UserContactListService
{
    public function execute(User $user): array
    {
        return $user->contacts->sortByDesc("created_at")->values()->toArray();
    }
}
