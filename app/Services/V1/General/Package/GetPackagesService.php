<?php

namespace App\Services\V1\General\Package;

use App\Http\Resources\V1\Package\PackageResource;
use App\Models\Package;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GetPackagesService
{
    /**
     * The plan catalog. Ordered by type so the list reads free, quarterly, yearly like the pricing page does.
     */
    public function execute(): AnonymousResourceCollection
    {
        return PackageResource::collection(Package::query()->orderBy("type")->get());
    }
}
