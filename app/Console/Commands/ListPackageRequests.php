<?php

namespace App\Console\Commands;

use App\Enum\PackageRequestStatusEnum;
use App\Models\PackageRequest;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;

class ListPackageRequests extends Command
{
    protected $signature = 'packages:requests {--all : Show answered and canceled requests too}';
    protected $description = 'List the subscription requests waiting for a manual activation';

    public function handle(): int
    {
        $packageRequests = PackageRequest::query()
            ->with(["user", "package"])
            ->when(
                !$this->option("all"),
                fn(Builder $query) => $query->where("status", PackageRequestStatusEnum::PENDING)
            )
            /* oldest first, because that is the order they should be answered in */
            ->oldest()
            ->get();
        if ($packageRequests->isEmpty()) {
            $this->info("No request is waiting.");
            return self::SUCCESS;
        }
        $this->table(
            ["asked at", "phone", "name", "plan", "status", "activate with"],
            $packageRequests->map(fn(PackageRequest $packageRequest) => [
                $packageRequest->created_at->toDateTimeString(),
                $packageRequest->user?->phone,
                trim("{$packageRequest->user?->first_name} {$packageRequest->user?->last_name}"),
                $packageRequest->package?->title,
                strtolower($packageRequest->status->name),
                /* ready to paste: the type name is exactly what packages:activate takes */
                "packages:activate {$packageRequest->user?->phone} "
                . strtolower($packageRequest->package?->type->name ?? ""),
            ])->all()
        );
        return self::SUCCESS;
    }
}
