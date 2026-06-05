<?php

namespace App\Services\V1\Panel\Project;

use App\Data\V1\General\CreateMediaData;
use App\Data\V1\Panel\Project\UpdateProjectData;
use App\Models\Project;
use App\Services\V1\General\Media\CreateMediaService;
use Spatie\LaravelData\Optional;

class UpdateProjectService
{
    /**
     * Create a new class instance.
     */
    public function execute(UpdateProjectData $data, Project $project): Project
    {
        $update = array_filter($data->except("image", "links")->toArray(), fn($item) => !($item instanceof Optional));
        if ($data->image && !$data->image instanceof Optional) {
            if ($project->media) {
                $project->media()->delete();
            }
            $dto = CreateMediaData::from([
                "alt" => $data->title ?? $project->title,
                "title" => $data->title ?? $project->title,
                "description" => $data->description ?? $project->description,
                "file" => $data->image,
                "ip" => request()->getClientIp(),
            ]);
            $update['media_id'] = (new CreateMediaService())->execute($dto);
        }
        if ($data->links && !$data->links instanceof Optional) {
            $project->links()->delete();
            foreach ($data->links as $link) {
                $project->links()->create($link->toArray());
            }
        }
        $project->update($update);
        return $project->fresh();
    }
}
