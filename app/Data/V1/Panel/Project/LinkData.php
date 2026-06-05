<?php

namespace App\Data\V1\Panel\Project;

use Spatie\LaravelData\Attributes\Validation\ActiveUrl;
use Spatie\LaravelData\Data;

class LinkData extends Data
{
    public function __construct(
        public string $label,
        #[ActiveUrl]
        public string $link,
    )
    {
    }
}
