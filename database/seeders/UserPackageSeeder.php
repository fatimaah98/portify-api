<?php

namespace Database\Seeders;

use App\Enum\PackageTypeEnum;
use App\Models\Package;
use App\Models\User;
use App\Services\V1\Panel\Package\ActivateUserPackageService;
use Illuminate\Database\Seeder;

class UserPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /* the yearly plan, so seeded users can try every template */
        $package = Package::firstWhere("type", PackageTypeEnum::YEARLY);
        if (!$package) {
            /* PackageSeeder has not run, and a subscription without a plan is not worth writing */
            return;
        }
        $activate = new ActivateUserPackageService();
        User::query()->each(function ($user) use ($activate, $package) {
            if ($user instanceof User) {
                /* written by the same service the activation commands use, so a seeded row can never
                   say one plan and carry the period of another */
                $activate->execute($user, $package);
            }
        });
    }
}
