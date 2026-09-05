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
            $title = (!$data->title instanceof Optional && $data->title) ? $data->title : $project->title;
            $dto = CreateMediaData::from([
                "alt" => $title,
                "title" => $title,
                "file" => $data->image,
                "user_id" => $project->user_id,
                "ip" => request()->getClientIp(),
            ]);
            $update['media_id'] = (new CreateMediaService())->execute($dto)->id;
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
