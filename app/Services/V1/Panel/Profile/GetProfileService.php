<?php

namespace App\Services\V1\Panel\Profile;

use App\Http\Resources\V1\Panel\User\UserResource;

class GetProfileService
{
    public function execute(): UserResource
    {
        /* activePackage.package exposes an immediately activated free plan or the current paid plan;
           the pending request shows the latest paid selection while it waits for the admin */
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
