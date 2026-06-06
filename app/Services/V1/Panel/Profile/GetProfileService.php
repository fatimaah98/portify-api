<?php

namespace App\Services\V1\Panel\Profile;

use App\Http\Resources\V1\Panel\User\UserResource;

class GetProfileService
{
    public function execute(): UserResource
    {
        return new UserResource(request()->user()->load("profile.logo", "profile.avatar", "userSkills.skill", "address"));
    }
}
