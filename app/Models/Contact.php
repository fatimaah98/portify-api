<?php

namespace App\Models;

use App\ContactPlatformEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;

#[Fillable(["platform", "key", "value"])]
class Contact extends Model
{
    use HasVersion4Uuids;

    protected $casts = [
        "platform" => ContactPlatformEnum::class,
    ];
}
