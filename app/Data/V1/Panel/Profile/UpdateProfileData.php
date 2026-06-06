<?php

namespace App\Data\V1\Panel\Profile;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class UpdateProfileData extends Data
{
    public function __construct(
        public string|Optional $fullname,
        public string|Optional $fires_name,
        public string|Optional       $email,
        public string|Optional       $phone,
        public string|Optional $location,
        public string|Optional       $domain,
        public string|Optional       $password,
        public string|Optional $current_password,
        public UploadedFile|Optional $avatar,
        public UploadedFile|Optional $logo,
        public string|Optional       $job_title,
        public string|Optional       $experience,
        public string|Optional       $quote,
        public string|Optional       $about,
        #[DataCollectionOf(SkillData::class)]
        public array|Optional  $skills
    )
    {
    }
}
