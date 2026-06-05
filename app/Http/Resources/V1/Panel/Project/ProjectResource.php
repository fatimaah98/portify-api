<?php

namespace App\Http\Resources\V1\Panel\Project;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /**
         * @var Project $this
         */
        return [
            "id" => $this->id,
            "title" => $this->title,
            "summary" => $this->summary,
            "description" => $this->description,
            "tags" => $this->tags,
            "media" => $this->media,
            "links" => $this->links,
            "created_at" => $this->created_at,
        ];
    }
}
