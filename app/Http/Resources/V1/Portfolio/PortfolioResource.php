<?php

namespace App\Http\Resources\V1\Portfolio;

use App\Enum\TemplateEnum;
use App\Http\Resources\V1\Panel\Skill\SkillResource;
use App\Models\User;
use App\Services\V1\General\Template\GetUserTemplatesService;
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
        /* "cv_id", "template", "is_published"*/
        return [
            "id" => $this->id,
            "fullname" => $this->fullname,
            "menu" => $this->menus->first()->items->where("active", true)->values()->toArray(),
            "avatar" => $this->profile->avatar,
            "logo" => $this->profile->logo,
            "job_title" => $this->profile->job_title,
            "experience" => $this->profile->experience,
            "quote" => $this->profile->quote,
            "about" => $this->profile->about,
            "status" => $this->profile->status,
            "skills" => $this->whenLoaded("userSkills", SkillResource::collection($this->userSkills)),
            /* no address row exists until the user saves a location in the panel */
            "location" => $this->address?->city,
            "cv" => $this->portfolio->cv,
            "template" => $this->template($this->resource),
            "is_published" => $this->portfolio->is_published,
        ];
    }

    /**
     * A package that expired, or no longer covers the saved template, falls back to the free one.
     */
    private function template(User $user): TemplateEnum
    {
        $templates = (new GetUserTemplatesService())->execute($user);
        return in_array($user->portfolio->template, $templates, true)
            ? $user->portfolio->template
            : TemplateEnum::NEON;
    }
}
