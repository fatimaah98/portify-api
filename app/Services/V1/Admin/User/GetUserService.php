<?php

namespace App\Services\V1\Admin\User;

use App\Http\Resources\V1\Admin\User\AdminUserResource;
use App\Models\User;

class GetUserService
{
    public function execute(User $user): AdminUserResource
    {
        $user->load([
            "profile.avatar",
            "profile.logo",
            "address",
            "portfolio.cv",
            "activePackage.package",
            "pendingPackageRequest.package",
            "packages" => fn ($query) => $query->with("package")->latest("started_at"),
            "packageRequests" => fn ($query) => $query->with(["package", "userPackage.package"])->latest(),
        ]);

        return new AdminUserResource($user);
    }
}
