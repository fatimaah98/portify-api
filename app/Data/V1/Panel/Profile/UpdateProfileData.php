<?php

namespace App\Data\V1\Panel\Profile;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class UpdateProfileData extends Data
{
    /**
     * Every rule in UpdateProfileRequest is nullable, so the panel is allowed to post a field the user
     * has not filled in yet. Optional means the key never arrived, null means it arrived empty, and the
     * service treats both as "nothing to write" — without the null in these types the dto itself would
     * refuse to build and the request would die before reaching the service.
     */
    public function __construct(
        public string|null|Optional       $fullname,
        public string|null|Optional       $email,
        public string|null|Optional       $phone,
        public string|null|Optional       $location,
        public string|null|Optional       $domain,
        public string|null|Optional       $password,
        public string|null|Optional       $current_password,
        public UploadedFile|null|Optional $avatar,
        public UploadedFile|null|Optional $logo,
        public string|null|Optional       $job_title,
        public string|null|Optional       $experience,
        public string|null|Optional       $quote,
        public string|null|Optional       $about,
        /* the profiles.status column, kept as the raw int here and turned into UserStatusEnum by the
           model cast, the same way the portfolio dto keeps template as a string */
        public int|null|Optional          $status,
        #[DataCollectionOf(SkillData::class)]
        public array|null|Optional        $skills
    )
    {
    }
}
