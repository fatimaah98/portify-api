<?php

namespace App\Services\V1\General\Portfolio;

use App\Http\Resources\V1\Portfolio\PortfolioResource;
use App\Models\User;

class GetPortfolioService
{
    public function execute(User $user)
    {
        return new PortfolioResource($user);
    }
}
