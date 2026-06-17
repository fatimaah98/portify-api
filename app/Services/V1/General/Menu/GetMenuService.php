<?php

namespace App\Services\V1\General\Menu;

use App\Models\User;

class GetMenuService
{
    /**
     * Create a new class instance.
     */
    public function execute(User $user)
    {
        return $user->menus->first()->items->where("active", true)->values()->toArray();
    }
}
