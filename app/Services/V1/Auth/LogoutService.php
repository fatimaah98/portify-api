<?php

namespace App\Services\V1\Auth;

use App\Models\User;
use Exception;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class LogoutService
{
    public function execute(User $user): void
    {
        try {
            $user->currentAccessToken()->delete();
        } catch (Exception $exception) {
            throw new BadRequestException($exception->getMessage());
        }
    }
}
