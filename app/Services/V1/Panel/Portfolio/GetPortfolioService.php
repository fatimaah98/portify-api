<?php

namespace App\Services\V1\Panel\Portfolio;

use App\Models\User;

class GetPortfolioService
{
    public function execute(User $user)
    {
        return $user->portfolio;
    }
}
