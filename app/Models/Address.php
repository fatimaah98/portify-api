<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;

#[Fillable("user_id", "city", "address")]
class Address extends Model
{
    use HasVersion4Uuids;
    //
}
