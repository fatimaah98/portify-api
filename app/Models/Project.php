<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(["user_id", "title", "summary", "description", "tags", "media_id"])]
class Project extends Model
{
    use HasVersion4Uuids;

    protected $casts = [
        "tags" => "array",
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(MediaLibrary::class);
    }

    public function links(): HasMany
    {
        return $this->hasMany(ProjectLink::class, 'project_id');
    }
}
