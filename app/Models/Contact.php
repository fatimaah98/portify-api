<?php

namespace App\Models;

use App\Enum\ContactPlatformEnum;
use App\Policies\ContactPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(["platform", "key", "value"])]
#[UsePolicy(ContactPolicy::class)]
class Contact extends Model
{
    use HasVersion4Uuids;

    protected $casts = [
        "platform" => ContactPlatformEnum::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
