<?php

namespace App\Http\Resources\V1\Panel\User;

use App\Http\Resources\V1\Panel\ActivePackage\ActivePackageResource;
use App\Http\Resources\V1\Panel\Skill\SkillResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /*
         * logo
         * profile
         * fullname
         * job_title
         * location
         * experience
         * status
         * quote
         * about
         * skills
         * */
        /**
         * @var User $this
         */
        return [
            "id" => $this->id,
            "logo" => $this->profile->logo,
            "avatar" => $this->profile->avatar,
            "fullname" => "$this->first_name $this->last_name",
            "job_title" => $this->profile->job_title,
            "experience" => $this->profile->experience,
            "location" => $this->address->city,
            "status" => $this->profile->status,
            "quote" => $this->profile->quote,
            "about" => $this->profile->about,
            "skills" => $this->whenLoaded('userSkills', function () {
                return SkillResource::collection($this->userSkills);
            }),
            "active_package" => $this->whenLoaded("activePackage", new ActivePackageResource($this->activePackage)),
        ];
    }
}
