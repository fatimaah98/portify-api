<?php

namespace App\Data\V1\Panel\Profile;

use Spatie\LaravelData\Data;

class SkillData extends Data
{
    public function __construct(
        public string $title,
        public int    $percent,
    )
    {
    }
}
