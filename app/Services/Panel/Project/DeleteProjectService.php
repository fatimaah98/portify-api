<?php

namespace App\Services\Panel\Project;

use App\Models\Project;

class DeleteProjectService
{
    public function execute(Project $project): void
    {
        $project->delete();
    }
}
