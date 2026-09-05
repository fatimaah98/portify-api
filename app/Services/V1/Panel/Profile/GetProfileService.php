<?php

namespace App\Services\V1\Panel\Profile;

use App\Http\Resources\V1\Panel\User\UserResource;

class GetProfileService
{
    public function execute(): UserResource
    {
        /* activePackage.package feeds the subscription box in the panel, and the pending request
           is what it shows while a paid plan waits for the admin */
        return new UserResource(request()->user()
            ->load(
                "profile.logo",
                "profile.avatar",
                "userSkills.skill",
                "address",
                "activePackage.package",
                "pendingPackageRequest.package"
            ));
    }
}
