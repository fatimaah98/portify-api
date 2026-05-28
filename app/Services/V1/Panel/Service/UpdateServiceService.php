<?php

namespace App\Services\V1\Panel\Service;

use App\Data\V1\Panel\Service\UpdateServiceData;
use App\Models\UserService;
use Spatie\LaravelData\Optional;

class UpdateServiceService
{
    /**
     * Create a new class instance.
     */
    public function execute(UpdateServiceData $data, UserService $userService): UserService
    {
        $update = array_filter($data->toArray(), fn($item) => !($item instanceof Optional));
        $userService->update($update);
        return $userService->fresh();
    }
}
