<?php

namespace App\Data\V1\Panel\Project;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;

class CreateProjectData extends Data
{
    public function __construct(
        public string       $title,
        public string       $summary,
        public string       $description,
        public UploadedFile $image,
        public array        $tags,
    )
    {
    }
}
