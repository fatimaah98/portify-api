<?php

namespace App\Models;

use App\Enum\MenuItemTargetTypeEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(["menu_id", "parent_id", "name", "link", "target_type", "active"])]
class MenuItem extends Model
{
    use HasVersion4Uuids;

    protected $casts = [
        "active" => "boolean",
        "target_type" => MenuItemTargetTypeEnum::class,
    ];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }
}
