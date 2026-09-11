<?php

namespace App\Http\Resources\V1\Admin\Package;

use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminPackageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Package $this */
        return [
            "id" => $this->id,
            "title" => $this->title,
            "type" => $this->type,
            "duration" => $this->duration,
            "price_per_day" => (float) $this->price_per_day,
            "yearly_offer" => (int) $this->yearly_offer,
        ];
    }
}
