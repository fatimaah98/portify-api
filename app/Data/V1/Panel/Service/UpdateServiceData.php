<?php

namespace App\Data\V1\Panel\Service;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class UpdateServiceData extends Data
{
    public function __construct(
        public string|Optional $title,
        public string|Optional $icon,
        public string|Optional $description,
    )
    {
    }
}
