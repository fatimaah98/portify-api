<?php

namespace App\Services\V1\General\Template;

use App\Enum\PackageTypeEnum;
use App\Enum\TemplateEnum;
use App\Models\User;

class GetUserTemplatesService
{
    /**
     * Templates the user is allowed to use, based on the package they bought.
     *
     * @return TemplateEnum[]
     */
    public function execute(User $user): array
    {
        return $this->forType($this->packageType($user));
    }

    /**
     * The tier map itself, so the plans page can say what each package unlocks without a user in hand.
     *
     * @return TemplateEnum[]
     */
    public function forType(PackageTypeEnum $type): array
    {
        return match ($type) {
            PackageTypeEnum::YEARLY => TemplateEnum::cases(),
            default => [TemplateEnum::NEON],
        };
    }

    /**
     * No package, or an expired one, is treated as the free plan.
     */
    private function packageType(User $user): PackageTypeEnum
    {
        $activePackage = $user->activePackage;
        if (!$activePackage || !$activePackage->expired_at || $activePackage->expired_at->isPast()) {
            return PackageTypeEnum::FREE;
        }
        return $activePackage->package?->type ?? PackageTypeEnum::FREE;
    }
}
