<?php

namespace App\Panel\Profile;

use App\Data\V1\General\CreateMediaData;
use App\Data\V1\Panel\Profile\UpdateProfileData;
use App\Models\Skill;
use App\Models\User;
use App\Services\V1\General\Media\CreateMediaService;
use Spatie\LaravelData\Optional;

class UpdateProfileService
{
    public function execute(UpdateProfileData $dto, User $user): User
    {
        $update = array_filter($dto->only('first_name', "last_name", "email", "phone", "domain", "password")->toArray(), fn($item) => !($item instanceof Optional));
        $user->update($update);
        $update = array_filter($dto->only("job_title", "experience", "quote", 'about')->toArray(), fn($item) => !($item instanceof Optional));
        $profile = $user->profile;
        if ($dto->avatar && !($dto->avatar instanceof Optional)) {
            if ($profile->avatar) {
                $profile->avatar()->delete();
            }
            $dto = CreateMediaData::from([
                "file" => $dto->avatar,
                "user_id" => $user->id,
                "ip" => request()->ip(),
                "title" => $user->first_name,
                "alt" => $user->first_name,
            ]);
            $update['avatar_id'] = (new CreateMediaService())->execute($dto)->id;
        }
        if ($dto->logo && !($dto->logo instanceof Optional)) {
            if ($profile->logo) {
                $profile->logo()->delete();
            }
            $dto = CreateMediaData::from([
                "file" => $dto->logo,
                "alt" => $user->first_name,
                "title" => $user->first_name,
                "ip" => request()->ip(),
                "user_id" => $user->id,
            ]);
            $update["logo_id"] = (new CreateMediaService())->execute($dto)->id;
        }
        $profile->update($update);
        if ($dto->skills && !($dto->skills instanceof Optional)) {
            $user->skills()->detach();
            foreach ($dto->skills as $skill) {
                $id = Skill::firstOrCreate([
                    "title" => $skill->label,
                ]);
                $user->skills()->attach($id);
            }
        }
        return $user->refresh();
    }
}
