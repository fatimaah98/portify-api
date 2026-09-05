<?php

namespace App\Models;

use App\Enum\PackageRequestStatusEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    "user_id",
    "package_id",
    "status",
    "activated_at",
    "user_package_id",
])]
class PackageRequest extends Model
{
    use HasVersion4Uuids;

    protected $casts = [
        "status" => PackageRequestStatusEnum::class,
        "activated_at" => "datetime",
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function userPackage(): BelongsTo
    {
        return $this->belongsTo(UserPackage::class);
    }
}
