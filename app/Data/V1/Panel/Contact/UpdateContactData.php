<?php

namespace App\Data\V1\Panel\Contact;

use App\Enum\ContactPlatformEnum;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class UpdateContactData extends Data
{
    public function __construct(
        public ContactPlatformEnum|Optional $platform,
        public string|Optional              $value,
        public string|Optional              $key
    )
    {
    }
}
