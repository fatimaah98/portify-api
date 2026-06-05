<?php

namespace App\Services\V1\Panel\Service;

use App\Models\User;
use Spatie\QueryBuilder\QueryBuilder;

class ServiceListService
{
    /**
     * Create a new class instance.
     */
    public function execute(User $user, int $perPage = 10)
    {
        $query = $user->services();
        return QueryBuilder::for($query)
            ->defaultSort("-created_at")
            ->paginate($perPage);
    }
}
