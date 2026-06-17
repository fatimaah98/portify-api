<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    "title",
    "duration",
    "price_per_day",
    "yearly_offer",
])]
class Package extends Model
{
    use HasVersion4Uuids;
}
