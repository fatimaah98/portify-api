<?php

namespace App\Data\Panel\Contact;

use App\ContactPlatformEnum;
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
