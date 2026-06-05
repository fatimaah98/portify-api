<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(["project_id", "label", "link"])]
class ProjectLink extends Model
{
    use HasVersion4Uuids;

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
