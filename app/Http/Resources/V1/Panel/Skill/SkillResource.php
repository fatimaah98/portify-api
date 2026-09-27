<?php

namespace App\Http\Resources\V1\Panel\Skill;

use App\Models\UserSkill;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SkillResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /**
         * @var UserSkill $this
         */
        return [
            "title" => $this->skill->title,
            "percent" => $this->percent,
            "description" => $this->description,
        ];
    }
}
