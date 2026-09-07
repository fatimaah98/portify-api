<?php

namespace App\Http\Resources\V1\Panel\PackageRequest;

use App\Models\PackageRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PackageRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /**
         * @var PackageRequest $this
         */
        return [
            "id" => $this->id,
            "package_id" => $this->package_id,
            /* enough package data for both the subscribe response and the pending selection in the panel */
            "title" => $this->package?->title,
            "type" => $this->package?->type,
            "status" => $this->status,
            "asked_at" => $this->created_at,
        ];
    }
}
