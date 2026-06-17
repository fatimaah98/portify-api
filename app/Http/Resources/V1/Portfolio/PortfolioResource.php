<?php

namespace App\Http\Resources\V1\Portfolio;

use App\Http\Resources\V1\Panel\Skill\SkillResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PortfolioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /**
         * @var User $this
         */
        /* "cv_id", "theme", "is_published"*/
        return [
            "id" => $this->id,
            "fullname" => "$this->first_name $this->last_name",
            "menu" => $this->menus->first()->items->where("active", true)->values()->toArray(),
            "avatar" => $this->profile->avatar,
            "logo" => $this->profile->logo,
            "job_title" => $this->profile->job_title,
            "experience" => $this->profile->experience,
            "quote" => $this->profile->quote,
            "about" => $this->profile->about,
            "status" => $this->profile->status,
            "skills" => $this->whenLoaded("userSkills", SkillResource::collection($this->userSkills)),
            "location" => $this->address->city,
            "cv" => $this->portfolio->cv,
            "theme" => $this->portfolio->theme,
            "is_published" => $this->portfolio->is_published,
        ];
    }
}
