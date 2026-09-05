<?php

namespace App\Http\Resources\V1\Package;

use App\Enum\PackageTypeEnum;
use App\Models\Package;
use App\Services\V1\General\Template\GetUserTemplatesService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PackageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /**
         * @var Package $this
         */
        /* the price is kept per day in the database, so the plans page is given the total of the period too */
        $price = round((float)$this->price_per_day * $this->duration, 2);
        /* the column is named after the yearly plan, so no discount is read off the shorter ones */
        $discount = $this->type === PackageTypeEnum::YEARLY ? (int)$this->yearly_offer : 0;
        return [
            "id" => $this->id,
            "title" => $this->title,
            "type" => $this->type,
            "duration" => $this->duration,
            "price_per_day" => (float)$this->price_per_day,
            "price" => $price,
            "discount_percent" => $discount,
            "final_price" => round($price * (100 - $discount) / 100, 2),
            "description" => $this->description,
            /* what the plan unlocks, read from the same resolver the update path is gated by */
            "templates" => (new GetUserTemplatesService())->forType($this->type),
        ];
    }
}
