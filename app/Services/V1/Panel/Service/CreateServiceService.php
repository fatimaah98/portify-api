<?php

namespace App\Services\V1\Panel\Service;

use App\Data\V1\Panel\Service\CreateServiceData;
use App\Models\User;
use App\Models\UserService;
use Spatie\LaravelData\Optional;

class CreateServiceService
{
    /**
     * Create a new class instance.
     */
    public function execute(CreateServiceData $data, User $user): UserService
    {
        $create = array_filter($data->toArray(), fn($item) => !($item instanceof Optional));
        return $user->services()->create($create);
    }
}
