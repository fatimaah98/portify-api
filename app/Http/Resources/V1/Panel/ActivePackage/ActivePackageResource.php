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
        return [
            "expired_at" => ceil(Carbon::now()->diffInDays($this->expired_at)),
        ];
    }
}
