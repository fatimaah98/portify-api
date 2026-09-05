<?php

namespace App\Services\V1\Panel\Portfolio;

use App\Http\Resources\V1\Panel\Portfolio\PortfolioResource;
use App\Models\User;

class GetPortfolioService
{
    public function execute(User $user)
    {
        $user->load("activePackage.package");
        /* the user is passed along so the resource can list the templates without loading it again */
        return new PortfolioResource($user->portfolio->load("cv")->setRelation("user", $user));
    }
}
