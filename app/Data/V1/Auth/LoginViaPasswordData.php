<?php

namespace App\Data\V1\Auth;

use Spatie\LaravelData\Data;

class LoginViaPasswordData extends Data
{
    public function __construct(
        public string $username,
        public string $password,
    )
    {
    }
}
