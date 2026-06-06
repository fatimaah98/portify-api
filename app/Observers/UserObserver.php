<?php

namespace App\Observers;

use App\Enum\MenuItemTargetTypeEnum;
use App\Models\User;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        $user->profile()->create();
        $menu = $user->menus()->create([
            "name" => "main menu"
        ]);
        $menuItems = [
            "home",
            "services",
            "projects",
            "contact"
        ];
        foreach ($menuItems as $menuItem) {
            $menu->items()->create([
                "parent_id" => null,
                "name" => $menuItem,
                "link" => "/$menuItem",
                "target_type" => MenuItemTargetTypeEnum::SELF,
                "active" => true
            ]);
        }
        $user->portfolio()->create();
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
