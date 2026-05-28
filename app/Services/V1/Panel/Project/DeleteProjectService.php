<?php

namespace App\Services\V1\Panel\Project;

use App\Models\Project;

class DeleteProjectService
{
    public function execute(Project $project): void
    {
        $project->delete();
    }
}
