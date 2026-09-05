<?php

namespace App\Services\V1\Panel\Portfolio;

use App\Data\V1\General\CreateMediaData;
use App\Data\V1\Panel\Portfolio\UpdatePortfolioData;
use App\Http\Resources\V1\Panel\Portfolio\PortfolioResource;
use App\Models\User;
use App\Services\V1\General\Media\CreateMediaService;
use Spatie\LaravelData\Optional;

class UpdatePortfolioService
{
    public function execute(UpdatePortfolioData $dto, User $user)
    {
        $update = array_filter($dto->except("cv")->toArray(), fn($value) => !($value instanceof Optional));
        if ($dto->cv && !$dto->cv instanceof Optional) {
            if ($user->portfolio->cv) {
                $user->portfolio->cv()->delete();
            }
            $profileDto = CreateMediaData::from([
                "file" => $dto->cv,
                "alt" => $user->first_name,
                "title" => $user->first_name,
                "ip" => request()->ip(),
                "user_id" => $user->id,
            ]);
            $update["cv_id"] = (new CreateMediaService())->execute($profileDto)->id;
        }
        $user->portfolio()->update($update);
        return new PortfolioResource($user->portfolio->fresh()->load("cv"));
    }
}
