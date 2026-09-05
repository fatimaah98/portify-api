<?php

namespace App\Services\V1\Panel\Package;

use App\Models\User;

class CanActivateFreePackageService
{
    /**
     * The only place the "free plan once per user" rule lives, so the panel flag, the subscribe
     * endpoint and the admin command can never disagree about who still has a trial left.
     */
    public function execute(User $user): bool
    {
        /* one row is enough, expired or not: a trial that has already run is never given back,
           and a user who has paid before is past the trial anyway */
        return !$user->packages()->exists();
    }
}
