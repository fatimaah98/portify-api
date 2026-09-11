<?php

namespace App\Services\V1\Admin\User;

use App\Http\Resources\V1\Admin\User\AdminUserResource;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class UserListService
{
    public function execute(int $perPage = 15): LengthAwarePaginator
    {
        $users = QueryBuilder::for(User::query())
            ->with([
                "profile.avatar",
                "profile.logo",
                "portfolio",
                "activePackage.package",
                "pendingPackageRequest.package",
            ])
            ->withCount(["packages", "packageRequests"])
            ->allowedFilters([
                AllowedFilter::callback("search", function (Builder $query, mixed $search): void {
                    $search = trim((string) $search);
                    $query->where(function (Builder $query) use ($search): void {
                        $query->where("first_name", "like", "%{$search}%")
                            ->orWhere("last_name", "like", "%{$search}%")
                            ->orWhere("email", "like", "%{$search}%")
                            ->orWhere("phone", "like", "%{$search}%")
                            ->orWhere("domain", "like", "%{$search}%");
                    });
                }),
                AllowedFilter::exact("role"),
                AllowedFilter::exact("status"),
            ])
            ->allowedSorts(["created_at", "first_name", "email", "role", "status"])
            ->defaultSort("-created_at")
            ->paginate($perPage);

        return AdminUserResource::collection($users)->resource;
    }
}
