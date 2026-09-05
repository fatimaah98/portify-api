<?php

namespace App\Models;

use App\Enum\PackageTypeEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    "title",
    "type",
    "duration",
    "price_per_day",
    "yearly_offer",
])]
class Package extends Model
{
    use HasVersion4Uuids;

    protected $casts = [
        "type" => PackageTypeEnum::class,
    ];
}
