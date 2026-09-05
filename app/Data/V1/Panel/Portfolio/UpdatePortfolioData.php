<?php

namespace App\Data\V1\Panel\Portfolio;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class UpdatePortfolioData extends Data
{
    public function __construct(
        public UploadedFile|Optional $cv,
        public string|Optional       $template,
        public bool|Optional         $is_published,
    )
    {
    }
}
