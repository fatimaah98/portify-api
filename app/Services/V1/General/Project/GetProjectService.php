<?php

namespace App\Services\V1\General\Project;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;

class GetProjectService
{
    public function execute(User $user, Project $project)
    {
        if ($project->user()->is($user)) {
            return $project->load(["media", "links"]);
        } else {
            throw new AuthenticationException(__("response.You do not have access to this project"));
        }
    }
}
