<?php

namespace App\Http\Resources\V1\Panel\ActivePackage;

use App\Models\UserPackage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivePackageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /**
         * @var UserPackage $this
         */
        $isExpired = !$this->expired_at || $this->expired_at->isPast();
        return [
            "id" => $this->id,
            /* the plan itself, so the panel can name it without a second request */
            "title" => $this->package?->title,
            "type" => $this->package?->type,
            "duration" => $this->package?->duration,
            "started_at" => $this->started_at,
            "expired_at" => $this->expired_at,
            /* what the countdown and the warning banner are drawn from */
            "days_left" => $isExpired ? 0 : max(0, (int)ceil(Carbon::now()->diffInDays($this->expired_at))),
            /* true means the public site is already answering 403 */
            "is_expired" => $isExpired,
        ];
    }
}
