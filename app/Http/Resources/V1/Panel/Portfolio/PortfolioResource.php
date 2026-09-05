<?php

namespace App\Http\Resources\V1\Panel\Portfolio;

use App\Models\Portfolio;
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
         * @var Portfolio $this
         */
        return [
            "id" => $this->id,
            "user_id" => $this->user_id,
            // cv_id is kept for backwards compatibility; cv carries the media
            // object, whose appended url is the short link (e.g. /6fqee7).
            "cv_id" => $this->cv_id,
            "cv" => $this->cv,
            "template" => $this->template,
            // what the current package covers, so the panel can lock the rest
            "available_templates" => (new GetUserTemplatesService())->execute($this->user),
            "is_published" => $this->is_published,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,
        ];
    }
}
