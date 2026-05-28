<?php

namespace App\Models;

use App\Policies\UserPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(["user_id", "title", "icon", "description"])]
#[UsePolicy(UserPolicy::class)]
class UserService extends Model
{
    use HasVersion4Uuids;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
