<?php

namespace App\Services\V1\Panel\Portfolio;

use App\Http\Resources\V1\Panel\Portfolio\PortfolioResource;
use App\Models\User;

class GetPortfolioService
{
    public function execute(User $user)
    {
        return new PortfolioResource($user->portfolio->load("cv"));
    }
}
