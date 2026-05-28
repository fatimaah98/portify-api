<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(["title", "logo_id"])]
class Skill extends Model
{
    use HasVersion4Uuids;

    public function logo(): BelongsTo
    {
        return $this->belongsTo(MediaLibrary::class);
    }
}
