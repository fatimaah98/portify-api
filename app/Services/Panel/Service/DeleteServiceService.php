<?php

namespace App\Services\Panel\Service;

use App\Models\UserService;

class DeleteServiceService
{
    /**
     * Create a new class instance.
     */
    public function execute(UserService $userService): void
    {
        $userService->delete();
    }

}
