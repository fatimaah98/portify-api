<?php

namespace App\Services\V1\Panel\Service;

use App\Models\UserService;
use Spatie\QueryBuilder\QueryBuilder;

class ServiceListService
{
    /**
     * Create a new class instance.
     */
    public function execute(int $perPage = 10)
    {
        $query = UserService::query();
        return QueryBuilder::for($query)
            ->defaultSort("-created_at")
            ->paginate($perPage);
    }
}
