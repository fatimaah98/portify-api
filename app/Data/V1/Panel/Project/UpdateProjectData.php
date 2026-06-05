<?php

namespace App\Data\V1\Panel\Project;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class UpdateProjectData extends Data
{
    public function __construct(
        public string|Optional       $title,
        public string|Optional       $summary,
        public string|Optional       $description,
        public UploadedFile|Optional $image,
        public array|Optional        $tags,
        #[DataCollectionOf(LinkData::class)]
        public array|Optional $links,
    )
    {
    }
}
