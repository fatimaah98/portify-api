<?php

namespace App\Data\V1\Panel\Profile;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class UpdateProfileData extends Data
{
    public function __construct(
        public string|Optional       $first_name,
        public string|Optional       $last_name,
        public string|Optional       $email,
        public string|Optional       $phone,
        public string|Optional       $address,
        public string|Optional       $domain,
        public string|Optional       $password,
        public UploadedFile|Optional $avatar,
        public UploadedFile|Optional $logo,
        public string|Optional       $job_title,
        public string|Optional       $experience,
        public string|Optional       $quote,
        public string|Optional       $about,
        public SkillData|Optional    $skills
    )
    {
    }
}
