<?php

namespace App\Services\V1\General\Project;

use App\Models\User;

class ProjectListService
{
    public function execute(User $user, int $perPage = 10)
    {
        return $user->projects()
            ->with(["media", "links"])
            ->orderByDesc("created_at")
            ->paginate($perPage);
    }
}
