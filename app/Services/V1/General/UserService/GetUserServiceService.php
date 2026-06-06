<?php

namespace App\Services\V1\General\UserService;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class GetUserServiceService
{
    public function execute(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return $user->services()->orderByDesc("created_at")->paginate($perPage);
    }
}
