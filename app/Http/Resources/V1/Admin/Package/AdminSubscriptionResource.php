<?php

namespace App\Http\Resources\V1\Admin\Package;

use App\Models\UserPackage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminSubscriptionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var UserPackage $this */
        $isExpired = !$this->expired_at || $this->expired_at->isPast();

        return [
            "id" => $this->id,
            "package" => $this->whenLoaded(
                "package",
                fn () => new AdminPackageResource($this->package)
            ),
            "started_at" => $this->started_at,
            "expired_at" => $this->expired_at,
            "days_left" => $isExpired ? 0 : max(0, (int) ceil(Carbon::now()->diffInDays($this->expired_at))),
            "is_expired" => $isExpired,
            "created_at" => $this->created_at,
        ];
    }
}
