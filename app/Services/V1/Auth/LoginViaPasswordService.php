<?php

namespace App\Services\V1\Auth;

use App\Data\V1\Auth\LoginViaPasswordData;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class LoginViaPasswordService
{
    /**
     * Create a new class instance.
     */
    public function execute(LoginViaPasswordData $data): array
    {
        $user = User::firstWhere("phone", $data->username);
        if (!$user) {
            throw new BadRequestHttpException(__("reponse.Username or password is incorrect"));
        }
        if (!Hash::check($data->password, $user->password)) {
            throw new BadRequestHttpException(__("reponse.Username or password is incorrect"));
        }
        $token = $user->createToken("login")->plainTextToken;
        return [
            "user" => $user,
            "token" => $token
        ];
    }
}
