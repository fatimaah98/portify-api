<?php

namespace App\Models;

use App\Enum\UserStatusEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(["avatar_id", "logo_id", "job_title", "experience", "quote", "about", "user_id", "status"])]
class Profile extends Model
{
    use HasVersion4Uuids;

    protected $casts = [
        "status" => UserStatusEnum::class,
    ];

    public function avatar(): BelongsTo
    {
        return $this->belongsTo(MediaLibrary::class, 'avatar_id');
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(MediaLibrary::class, 'logo_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

