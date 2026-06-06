<?php

namespace App\Services\V1\Panel\Contact;

use App\Models\User;
use Spatie\QueryBuilder\QueryBuilder;

class ContactListService
{
    public function execute(User $user, int $perPage = 10)
    {
        $query = $user->contacts();
        return QueryBuilder::for($query)
            ->allowedSorts('created_at')
            ->defaultSort("-created_at")
            ->paginate($perPage);
    }
}
