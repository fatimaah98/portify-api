<?php

namespace App\Services\V1\Panel\Project;

use App\Http\Resources\V1\Panel\Project\ProjectResource;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ProjectListService
{
    public function execute(User $user, int $perPage = 10): LengthAwarePaginator
    {
        $query = $user->projects();
        $queryBuilder = QueryBuilder::for($query)
            ->allowedFilters(
                AllowedFilter::callback('search', function ($query, $search) {
                    return $query->where("title", "LIKE", "%{$search}%");
                })
            )
            ->allowedSorts("-created_at")
            ->paginate($perPage);
        return ProjectResource::collection($queryBuilder)->resource;
    }
}
