<?php

namespace App\Services\V1\Admin\User;

use App\Models\User;
use App\Services\UserDomainService;

class UpdateUserDomainService
{
    public function execute(User $user, string $domain): User
    {
        return app(UserDomainService::class)->assign($user, $domain, allowReplacement: true);
    }
}
