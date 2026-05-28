<?php

namespace App\Panel\Profile;

class GetProfileService
{
    public function execute()
    {
        return request()->user()->load("profile.logo", "profile.avatar");
    }
}
