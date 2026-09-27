<?php

namespace App\Services;

use App\Models\User;
use DomainException;
use Illuminate\Database\QueryException;

class UserDomainService
{
    public const EMPTY_MESSAGE = "دامنه واردشده معتبر نیست.";
    public const ALREADY_ASSIGNED_MESSAGE = "این کاربر از قبل دامنه دارد.";
    public const TAKEN_MESSAGE = "این دامنه قبلاً برای کاربر دیگری ثبت شده است.";

    public function normalize(string $domain): string
    {
        $domain = strtolower(trim($domain));
        $domain = preg_replace('~^https?://~', '', $domain);
        $domain = explode('/', $domain)[0];

        return trim($domain, '.');
    }

    public function assign(User $user, string $domain, bool $allowReplacement = false): User
    {
        $domain = $this->normalize($domain);

        if ($domain === "") {
            throw new DomainException(self::EMPTY_MESSAGE);
        }

        if ($user->domain && $user->domain !== $domain && !$allowReplacement) {
            throw new DomainException(self::ALREADY_ASSIGNED_MESSAGE);
        }

        if (User::query()->where("domain", $domain)->whereKeyNot($user->id)->exists()) {
            throw new DomainException(self::TAKEN_MESSAGE);
        }

        try {
            $user->update(["domain" => $domain]);
        } catch (QueryException $exception) {
            if (in_array($exception->errorInfo[0] ?? null, ["23000", "23505"], true)) {
                throw new DomainException(self::TAKEN_MESSAGE, previous: $exception);
            }

            throw $exception;
        }

        return $user->refresh();
    }
}
