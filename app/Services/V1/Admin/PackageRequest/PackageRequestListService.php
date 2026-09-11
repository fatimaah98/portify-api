<?php

namespace App\Services\V1\Admin\PackageRequest;

use App\Enum\PackageRequestStatusEnum;
use App\Http\Resources\V1\Admin\Package\AdminPackageRequestResource;
use App\Models\PackageRequest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class PackageRequestListService
{
    public function execute(int $perPage = 15, int|string|null $status = null): LengthAwarePaginator
    {
        $status ??= PackageRequestStatusEnum::PENDING->value;
        if ($status !== "all") {
            $status = PackageRequestStatusEnum::tryFrom((int) $status)?->value
                ?? PackageRequestStatusEnum::PENDING->value;
        }

        $query = PackageRequest::query()->with(["user", "package", "userPackage.package"]);

        if ($status !== "all") {
            $query->where("status", $status);
        }

        $packageRequests = QueryBuilder::for($query)
            ->allowedFilters([
                AllowedFilter::callback("search", function (Builder $query, mixed $search): void {
                    $search = trim((string) $search);
                    $query->whereHas("user", function (Builder $query) use ($search): void {
                        $query->where("first_name", "like", "%{$search}%")
                            ->orWhere("last_name", "like", "%{$search}%")
                            ->orWhere("email", "like", "%{$search}%")
                            ->orWhere("phone", "like", "%{$search}%")
                            ->orWhere("domain", "like", "%{$search}%");
                    });
                }),
                /* status is normalized above; declaring it prevents QueryBuilder from rejecting the filter. */
                AllowedFilter::callback("status", fn (Builder $query, mixed $value) => $query),
            ])
            ->allowedSorts(["created_at", "activated_at", "status"])
            ->defaultSort("created_at")
            ->paginate($perPage);

        return AdminPackageRequestResource::collection($packageRequests)->resource;
    }
}
