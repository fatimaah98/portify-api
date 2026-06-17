<?php

namespace App\Services\V1\Auth;

use App\Data\V1\Auth\LoginViaPasswordData;
use App\Data\V1\Auth\RegisterData;
use App\Models\User;
use Spatie\LaravelData\Optional;

class RegisterService
{
    /**
     * Create a new class instance.
     */
    public function execute(RegisterData $data): array
    {
        $create = array_filter($data->toArray(), fn($value) => !$value instanceof Optional);
        $user = User::create($create);
        $login = LoginViaPasswordData::from([
            "password" => $data->password,
            "username" => $user->phone
        ]);
        return (new LoginViaPasswordService())->execute($login);
    }
}
