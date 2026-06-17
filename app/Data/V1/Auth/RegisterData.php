<?php

namespace App\Data\V1\Auth;

use Spatie\LaravelData\Attributes\Validation\Unique;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class RegisterData extends Data
{
    public function __construct(
        public readonly string          $fullname,
        #[Unique("users", 'email')]
        public readonly string|Optional $email,
        #[Unique("users", 'phone')]
        public readonly string          $phone,
        public readonly string          $password,
    )
    {
    }
}
