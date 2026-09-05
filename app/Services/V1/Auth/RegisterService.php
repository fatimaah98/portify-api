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
        /* users has no fullname column, so the whole name goes to first_name, which is where the
           profile update and the user seeder put it too */
        $create["first_name"] = $data->fullname;
        unset($create["fullname"]);
        $user = User::create($create);
        $login = LoginViaPasswordData::from([
            "password" => $data->password,
            "username" => $user->phone
        ]);
        return (new LoginViaPasswordService())->execute($login);
    }
}
