<?php

namespace App\Http\Resources\V1\Admin\Package;

use App\Models\PackageRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminPackageRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var PackageRequest $this */
        return [
            "id" => $this->id,
            "status" => $this->status,
            "asked_at" => $this->created_at,
            "activated_at" => $this->activated_at,
            "package" => $this->whenLoaded(
                "package",
                fn () => new AdminPackageResource($this->package)
            ),
            "subscription" => $this->whenLoaded(
                "userPackage",
                fn () => $this->userPackage ? new AdminSubscriptionResource($this->userPackage) : null
            ),
            "user" => $this->whenLoaded("user", fn () => $this->user ? [
                "id" => $this->user->id,
                "fullname" => $this->user->fullname,
                "email" => $this->user->email,
                "phone" => $this->user->phone,
                "domain" => $this->user->domain,
            ] : null),
        ];
    }
}
