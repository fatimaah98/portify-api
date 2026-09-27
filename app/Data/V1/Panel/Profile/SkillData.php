<?php

namespace App\Data\V1\Panel\Profile;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class SkillData extends Data
{
    public function __construct(
        public string              $title,
        public int                 $percent,
        /* the per-skill note is optional: the panel may omit it (Optional) or send it empty (null),
           and in both cases nothing is written to the pivot */
        public string|null|Optional $description,
    )
    {
    }
}
