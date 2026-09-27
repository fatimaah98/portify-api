<?php

namespace App\Services\V1\Panel\Profile;

use App\Data\V1\General\CreateMediaData;
use App\Data\V1\Panel\Profile\UpdateProfileData;
use App\Models\Skill;
use App\Models\User;
use App\Services\V1\General\Media\CreateMediaService;
use Illuminate\Support\Facades\Hash;
use Spatie\LaravelData\Optional;

class UpdateProfileService
{
    public function execute(UpdateProfileData $dto, User $user): User
    {
        /* the panel posts the whole form every time, so a field the user has not filled arrives as null
           and must be left alone; an empty string is an explicit clear and is still written */
        $filled = fn($item) => !($item instanceof Optional) && !is_null($item);
        $update = array_filter($dto->only("fullname", "email", "phone", "domain")->toArray(), $filled);
        if ($dto->password && !$dto->password instanceof Optional) {
            if (Hash::check($dto->current_password, $user->password)) {
                $update['password'] = Hash::make($dto->password);
            }
        }
        if ($dto->fullname && !$dto->fullname instanceof Optional) {
            $update["first_name"] = $dto->fullname;
        }
        if (isset($update["fullname"])) unset($update["fullname"]);
        $user->update($update);
        $update = array_filter($dto->only("job_title", "experience", "quote", 'about', "status")->toArray(), $filled);
        $profile = $user->profile;
        if ($dto->avatar && !($dto->avatar instanceof Optional)) {
            if ($profile->avatar) {
                $profile->avatar()->delete();
            }
            $avatarDto = CreateMediaData::from([
                "file" => $dto->avatar,
                "user_id" => $user->id,
                "ip" => request()->ip(),
                "title" => $user->first_name,
                "alt" => $user->first_name,
            ]);
            $update['avatar_id'] = (new CreateMediaService())->execute($avatarDto)->id;
        }
        if ($dto->logo && !($dto->logo instanceof Optional)) {
            if ($profile->logo) {
                $profile->logo()->delete();
            }
            $profileDto = CreateMediaData::from([
                "file" => $dto->logo,
                "alt" => $user->first_name,
                "title" => $user->first_name,
                "ip" => request()->ip(),
                "user_id" => $user->id,
            ]);
            $update["logo_id"] = (new CreateMediaService())->execute($profileDto)->id;
        }
        $profile->update($update);
        if ($dto->location && !($dto->location instanceof Optional)) {
            /* one row per user: the old branch updated the existing address and then created a second
               one anyway, and address() is a hasOne, so it would start returning either of them */
            $user->address()->updateOrCreate(
                ["user_id" => $user->id],
                ["city" => $dto->location]
            );
        }
        if ($dto->skills && !($dto->skills instanceof Optional)) {
            $user->skills()->detach();
            foreach ($dto->skills as $skill) {
                $id = Skill::firstOrCreate([
                    "title" => $skill->title,
                ]);
                $pivot = ['percent' => $skill->percent];
                /* description is optional: only write it when the panel actually sent a value,
                   otherwise leave the nullable column empty */
                if (!($skill->description instanceof Optional) && !is_null($skill->description)) {
                    $pivot['description'] = $skill->description;
                }
                $user->skills()->attach($id, $pivot);
            }
        }
        return $user->refresh();
    }
}
