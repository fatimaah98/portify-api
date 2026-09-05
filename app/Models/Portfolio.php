<?php

namespace App\Models;

use App\Enum\TemplateEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(["user_id", "cv_id", "template", "is_published"])]
class Portfolio extends Model
{
    use HasVersion4Uuids;

    protected $casts = [
        "is_published" => "boolean",
        "template" => TemplateEnum::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cv(): BelongsTo
    {
        return $this->belongsTo(MediaLibrary::class);
    }
}
