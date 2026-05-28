<?php

namespace App\Data\V1\Panel\Service;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class CreateServiceData extends Data
{
    public function __construct(
        public string          $title,
        public string          $icon,
        public string|Optional $description,
    )
    {
    }
}
