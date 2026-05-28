<?php

namespace App\Services\V1\Panel\Project;

use App\Data\V1\General\CreateMediaData;
use App\Data\V1\Panel\Project\CreateProjectData;
use App\Models\Project;
use App\Models\User;
use App\Services\V1\General\Media\CreateMediaService;

class CreateProjectService
{
    /**
     * Create a new class instance.
     */
    public function execute(CreateProjectData $data, User $user): Project
    {
        $create = $data->except("image");
        if ($data->image) {
            $dto = CreateMediaData::from([
                "title" => $data->title,
                "ip" => request()->getClientIp(),
                "user_id" => $user->id,
                "alt" => $data->title,
                "file" => $data->image
            ]);
            $create['image_id'] = (new CreateMediaService())->execute($dto)->id;
        }
        return $user->projects()->create($create);
    }
}
