<?php

namespace App\Services\V1\Panel\Portfolio;

use App\Data\V1\General\CreateMediaData;
use App\Data\V1\Panel\Portfolio\UpdatePortfolioData;
use App\Http\Resources\V1\Panel\Portfolio\PortfolioResource;
use App\Models\User;
use App\Services\V1\General\Media\CreateMediaService;
use App\Services\V1\General\Template\GetUserTemplatesService;
use Exception;
use Spatie\LaravelData\Optional;

class UpdatePortfolioService
{
    /* the same sentence the request shows, kept in one place because both gates say it */
    public const TEMPLATE_NOT_IN_PACKAGE_MESSAGE = "این قالب در پلن فعلی شما موجود نیست.";

    /**
     * @throws Exception
     */
    public function execute(UpdatePortfolioData $dto, User $user)
    {
        $update = array_filter($dto->except("cv")->toArray(), fn($value) => !($value instanceof Optional));
        if ($dto->template && !$dto->template instanceof Optional) {
            /* the request already validates this; checked again here so no other caller can skip the package */
            $templates = array_column((new GetUserTemplatesService())->execute($user), "value");
            if (!in_array($dto->template, $templates, true)) {
                throw new Exception(self::TEMPLATE_NOT_IN_PACKAGE_MESSAGE);
            }
        }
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
        $user->load("activePackage.package");
        /* the user is passed along so the resource can list the templates without loading it again */
        return new PortfolioResource($user->portfolio->fresh()->load("cv")->setRelation("user", $user));
    }
}
