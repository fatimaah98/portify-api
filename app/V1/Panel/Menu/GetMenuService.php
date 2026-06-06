<?php

namespace App\V1\Panel\Menu;

use App\Models\User;

class GetMenuService
{
    public function execute(User $user)
    {
        return $user->menus()->first()->items;
    }
}
