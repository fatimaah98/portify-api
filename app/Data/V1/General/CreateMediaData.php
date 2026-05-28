<?php

namespace App\Data\V1\General;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class CreateMediaData extends Data
{
    public function __construct(
        public UploadedFile    $file,
        public string|Optional $title,
        public string|Optional $alt,
        public string|OPtional $user_id,
        public string|Optional $ip,
    )
    {
    }
}
