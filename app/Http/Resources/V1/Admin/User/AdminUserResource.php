<?php

namespace App\Http\Resources\V1\Admin\User;

use App\Http\Resources\V1\Admin\Package\AdminPackageRequestResource;
use App\Http\Resources\V1\Admin\Package\AdminSubscriptionResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var User $this */
        return [
            "id" => $this->id,
            "fullname" => $this->fullname,
            "email" => $this->email,
            "phone" => $this->phone,
            "role" => $this->role,
            "status" => $this->status,
            "email_verified_at" => $this->email_verified_at,
            "phone_verified_at" => $this->phone_verified_at,
            "domain" => $this->domain,
            "registered_at" => $this->created_at,
            "profile" => $this->whenLoaded("profile", fn () => $this->profile ? [
                "job_title" => $this->profile->job_title,
                "experience" => $this->profile->experience,
                "status" => $this->profile->status,
                "quote" => $this->profile->quote,
                "about" => $this->profile->about,
                "avatar" => $this->profile->relationLoaded("avatar") ? $this->profile->avatar : null,
                "logo" => $this->profile->relationLoaded("logo") ? $this->profile->logo : null,
            ] : null),
            "address" => $this->whenLoaded("address", fn () => $this->address ? [
                "city" => $this->address->city,
                "address" => $this->address->address,
            ] : null),
            "portfolio" => $this->whenLoaded("portfolio", fn () => $this->portfolio ? [
                "id" => $this->portfolio->id,
                "template" => $this->portfolio->template,
                "is_published" => $this->portfolio->is_published,
                "cv" => $this->portfolio->relationLoaded("cv") ? $this->portfolio->cv : null,
                "created_at" => $this->portfolio->created_at,
                "updated_at" => $this->portfolio->updated_at,
            ] : null),
            "subscription_count" => $this->whenCounted("packages"),
            "package_request_count" => $this->whenCounted("packageRequests"),
            "active_package" => $this->whenLoaded(
                "activePackage",
                fn () => $this->activePackage ? new AdminSubscriptionResource($this->activePackage) : null
            ),
            "pending_package_request" => $this->whenLoaded(
                "pendingPackageRequest",
                fn () => $this->pendingPackageRequest
                    ? new AdminPackageRequestResource($this->pendingPackageRequest)
                    : null
            ),
            "subscriptions" => $this->whenLoaded(
                "packages",
                fn () => AdminSubscriptionResource::collection($this->packages)
            ),
            "package_requests" => $this->whenLoaded(
                "packageRequests",
                fn () => AdminPackageRequestResource::collection($this->packageRequests)
            ),
        ];
    }
}
