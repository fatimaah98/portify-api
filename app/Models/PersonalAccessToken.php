<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;

class PersonalAccessToken extends \Laravel\Sanctum\PersonalAccessToken
{
    use HasVersion4Uuids;
}
