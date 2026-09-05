<?php

namespace App\Services\V1\Panel\Package;

use App\Enum\PackageRequestStatusEnum;
use App\Enum\PackageTypeEnum;
use App\Enum\SubscribeStatusEnum;
use App\Http\Resources\V1\Panel\ActivePackage\ActivePackageResource;
use App\Models\Package;
use App\Models\User;
use App\Models\UserPackage;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Cache;

class SubscribePackageService
{
    /* the panel shows this text as it is, so it is written once and in the language of the user */
    public const FREE_USED_MESSAGE = "اشتراک رایگان یک‌بار بیشتر قابل استفاده نیست. برای ادامه، پلن ماهانه یا سالانه را انتخاب کنید.";

    /**
     * The one path every plan goes through. The free plan starts right away, a paid one waits for the admin.
     *
     * @throws Exception
     */
    public function execute(User $user, Package $package): array
    {
        if ($package->type === PackageTypeEnum::FREE) {
            return [
                "status" => SubscribeStatusEnum::ACTIVATED,
                "active_package" => new ActivePackageResource($this->activateFree($user, $package)),
                "payment_url" => null,
                "request_id" => null,
            ];
        }
        return $this->requestPaid($user, $package);
    }

    /**
     * Starts the trial. It is not created at registration so the clock only runs once the user asks for it.
     * The trial is given once and is never renewed, not even after it expires.
     *
     * @throws Exception
     */
    private function activateFree(User $user, Package $package): UserPackage
    {
        /* the check and the write are one step behind a per user lock, because two clicks in the same
           moment would both pass the check and hand out two trials */
        $userPackage = Cache::lock("free-package:$user->id", 10)->get(function () use ($user, $package) {
            if (!(new CanActivateFreePackageService())->execute($user)) {
                throw new Exception(self::FREE_USED_MESSAGE);
            }
            return $user->packages()->create([
                "package_id" => $package->id,
                "started_at" => Carbon::now(),
                "expired_at" => Carbon::now()->addDays($package->duration),
            ]);
        });
        if (!$userPackage) {
            /* the lock is held by another request of the same user, so this one is the duplicate click */
            throw new Exception(self::FREE_USED_MESSAGE);
        }
        return $userPackage->setRelation("package", $package);
    }

    /**
     * There is no payment gateway yet: the request is written down, the user is sent to telegram,
     * and the admin activates the plan with the packages:activate command once the money arrives.
     *
     * @throws Exception
     */
    private function requestPaid(User $user, Package $package): array
    {
        $purchaseUrl = config("services.telegram.purchase_url");
        if (!$purchaseUrl) {
            /* the user is not told about a missing env key, the empty TELEGRAM_PURCHASE_URL is in the doc */
            throw new Exception("امکان خرید این پلن در حال حاضر فراهم نیست. لطفاً بعداً دوباره تلاش کنید.");
        }
        /* the newest choice is the one being paid for, so an older pending row must leave the admin list */
        $user->packageRequests()
            ->where("status", PackageRequestStatusEnum::PENDING)
            ->where("package_id", "!=", $package->id)
            ->update(["status" => PackageRequestStatusEnum::CANCELED]);
        /* asking twice for the same plan must not queue the same request twice */
        $packageRequest = $user->packageRequests()->firstOrCreate([
            "package_id" => $package->id,
            "status" => PackageRequestStatusEnum::PENDING,
        ]);
        return [
            "status" => SubscribeStatusEnum::PENDING_PAYMENT,
            "active_package" => null,
            "payment_url" => $purchaseUrl,
            "request_id" => $packageRequest->id,
        ];
    }
}
