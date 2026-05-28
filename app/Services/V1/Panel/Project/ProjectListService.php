<?php

namespace App\Services\V1\Panel\Project;

use App\Models\Project;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ProjectListService
{
    public function execute(): LengthAwarePaginator
    {
        $query = Project::query();
        return QueryBuilder::for($query)
            ->allowedFilters(
                AllowedFilter::callback('search', function ($query, $search) {
                    return $query->where("title", "LIKE", "%{$search}%");
                })
            )
            ->allowedSorts("-created_at")
            ->paginate();
    }
}
