<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    "user_id",
    "package_id",
    "started_at",
    "expired_at",
    "first_warning_at",
    "last_warning_at",
])]
class UserPackage extends Model
{
    use HasVersion4Uuids;

    protected $casts = [
        "expired_at" => "datetime",
        "started_at" => "datetime",
        "first_warning_at" => "datetime",
        "last_warning_at" => "datetime",
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
