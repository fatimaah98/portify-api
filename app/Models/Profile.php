<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(["avatar_id", "logo_id", "job_title", "experience", "quote", "about", "user_id", "status"])]
class Profile extends Model
{
    use HasVersion4Uuids;

    public function avatar(): HasOne
    {
        return $this->hasOne(MediaLibrary::class);
    }

    public function logo(): HasOne
    {
        return $this->hasOne(MediaLibrary::class);
    }
}

