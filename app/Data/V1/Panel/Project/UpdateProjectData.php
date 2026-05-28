<?php

namespace App\Data\V1\Panel\Project;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Optional;
use Spatie\LaravelData\Data;

class UpdateProjectData extends Data
{
    public function __construct(
        public string|Optional       $title,
        public string|Optional       $summary,
        public string|Optional       $description,
        public UploadedFile|Optional $image,
        public array|Optional        $tags,
    )
    {
    }
}
