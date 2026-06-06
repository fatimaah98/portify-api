<?php

namespace App\Data\V1\Panel\Contact;

use App\Enum\ContactPlatformEnum;
use Spatie\LaravelData\Data;

class CreateContactData extends Data
{
    public function __construct(
        public ContactPlatformEnum $platform,
        public string              $value,
        public string              $key
    )
    {
    }
}
