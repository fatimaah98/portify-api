<?php

namespace App\Traits;

use App\Enum\UsernameEnum;

trait IdentifiesUserType
{
    public function getUsernameType(string|null $username = null): UsernameEnum
    {
        $username = $username ?? (request()->input('username'));
        return filter_var($username, FILTER_VALIDATE_EMAIL) ? UsernameEnum::EMAIL : UsernameEnum::PHONE;
    }

    public function getUsernameRules(bool $exists = false): array
    {
        $exists = [];
        if ($this->getUsernameType() === UsernameEnum::EMAIL) {
            $array = ['required', 'string', 'email'];
            if ($exists) {
                $exists = ["exists:users,email"];
            }
            return array_merge($array, $exists);
        }
        if ($exists) {
            $exists = ["exists:users,phone"];
        }
        return array_merge(['required', 'string', 'ir_mobile:zero'], $exists);
    }
}
