<?php

namespace App\Models;

use App\Enum\MediaLibraryStatusEnum;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class MediaLibrary extends Model
{
    use HasVersion4Uuids;

    protected $fillable = [
        "title",
        "alt",
        "slug",
        "user_id",
        "uploader_id",
        "size",
        "extension",
        "mime_type",
        "path",
        "preview_path",
        "description",
        "content",
        "thumbnail_id",
        "width",
        "height",
        "ip",
        "status",
        "error_message",
        "in_use",
    ];
    protected $casts = [
        "in_use" => "boolean",
    ];
    protected $appends = [
        "url"
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function children(): HasMany
    {
        return $this->hasMany(MediaLibrary::class, 'parent_id', 'id')->orderBy("item_type");
    }
    public function getUrlAttribute(): string
    {
        return route("view-media", ['media' => $this->slug]);
    }
}
