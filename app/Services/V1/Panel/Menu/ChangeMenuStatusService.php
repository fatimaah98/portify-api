<?php

namespace App\Services\V1\Panel\Menu;

use App\Models\MenuItem;

class ChangeMenuStatusService
{
    public function execute(MenuItem $menuItem): void
    {
        $menuItem->update([
            "active" => !$menuItem->active,
        ]);
    }
}
