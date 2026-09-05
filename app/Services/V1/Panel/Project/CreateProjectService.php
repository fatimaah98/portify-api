<?php

namespace App\Services\V1\Panel\Project;

use App\Data\V1\General\CreateMediaData;
use App\Data\V1\Panel\Project\CreateProjectData;
use App\Models\Project;
use App\Models\User;
use App\Services\V1\General\Media\CreateMediaService;
use Spatie\LaravelData\Optional;

class CreateProjectService
{
    /**
     * Create a new class instance.
     */
    public function execute(CreateProjectData $data, User $user): Project
    {
        $create = $data->except("image")->toArray();
        if ($data->image && !$data->image instanceof Optional) {
            $dto = CreateMediaData::from([
                "title" => $data->title,
                "ip" => request()->getClientIp(),
                "user_id" => $user->id,
                "alt" => $data->title,
                "file" => $data->image
            ]);
            $create['media_id'] = (new CreateMediaService())->execute($dto)->id;
        }
        $project = $user->projects()->create($create);
        if ($data->links && !$data->links instanceof Optional) {
            foreach ($data->links as $link) {
                $project->links()->create([
                    "label" => $link->label,
                    "link" => $link->link,
                ]);
            }
        }
        return $project;
    }
}
