<?php

namespace App\Http\Resources\V1\Panel\User;

use App\Http\Resources\V1\Panel\ActivePackage\ActivePackageResource;
use App\Http\Resources\V1\Panel\PackageRequest\PackageRequestResource;
use App\Http\Resources\V1\Panel\Skill\SkillResource;
use App\Models\User;
use App\Services\V1\Panel\Package\CanActivateFreePackageService;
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
            "fullname" => $this->fullname,
            "job_title" => $this->profile->job_title,
            "experience" => $this->profile->experience,
            /* addresses.city is a required column, so there is no empty row to create at registration:
               a user has no address until the profile is saved with a location */
            "location" => $this->address?->city,
            "status" => $this->profile->status,
            "quote" => $this->profile->quote,
            "about" => $this->profile->about,
            "skills" => $this->whenLoaded('userSkills', function () {
                return SkillResource::collection($this->userSkills);
            }),
            "active_package" => $this->whenLoaded("activePackage", new ActivePackageResource($this->activePackage)),
            /* read from the same rule the subscribe endpoint enforces, so the button and the endpoint
               can never disagree: the trial is given once and is never renewed */
            "can_activate_free" => (new CanActivateFreePackageService())->execute($this->resource),
            /* a paid plan the user picked and paid for outside the app, still waiting on the admin */
            "pending_package_request" => $this->pendingPackageRequest
                ? new PackageRequestResource($this->pendingPackageRequest)
                : null,
        ];
    }
}
