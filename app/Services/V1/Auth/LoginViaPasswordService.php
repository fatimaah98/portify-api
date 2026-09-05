<?php

namespace App\Services\V1\Auth;

use App\Data\V1\Auth\LoginViaPasswordData;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class LoginViaPasswordService
{
    /* the panel shows this sentence to the user, and the project has no lang files, so it lives here
       next to the other user facing messages instead of behind a translation key */
    public const INVALID_CREDENTIALS_MESSAGE = "شماره موبایل یا رمز عبور درست نیست.";

    /**
     * Create a new class instance.
     */
    public function execute(LoginViaPasswordData $data): array
    {
        $user = User::firstWhere("phone", $data->username);
        if (!$user) {
            throw new BadRequestHttpException(self::INVALID_CREDENTIALS_MESSAGE);
        }
        if (!Hash::check($data->password, $user->password)) {
            throw new BadRequestHttpException(self::INVALID_CREDENTIALS_MESSAGE);
        }
        $token = $user->createToken("login")->plainTextToken;
        return [
            "user" => $user,
            "token" => $token
        ];
    }
}
