<?php

namespace App\Data\V1\Panel\Project;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class CreateProjectData extends Data
{
    public function __construct(
        public string                $title,
        public string                $summary,
        public string                $description,
        public UploadedFile|Optional $image,
        public array                 $tags,
        #[DataCollectionOf(LinkData::class)]
        public array|Optional        $links,
    )
    {
    }
}
