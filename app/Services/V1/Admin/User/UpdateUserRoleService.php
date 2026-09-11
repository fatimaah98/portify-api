<?php

namespace App\Services\V1\Admin\User;

use App\Enum\RoleEnum;
use App\Models\User;
use DomainException;

class UpdateUserRoleService
{
    public const OWN_ROLE_MESSAGE = "امکان تغییر نقش حساب خودتان وجود ندارد.";

    public function execute(User $admin, User $user, RoleEnum $role): User
    {
        if ($admin->is($user)) {
            throw new DomainException(self::OWN_ROLE_MESSAGE);
        }

        $user->update(["role" => $role]);

        return $user->refresh();
    }
}
