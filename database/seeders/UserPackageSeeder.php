<?php

namespace Database\Seeders;

use App\Enum\PackageTypeEnum;
use App\Models\Package;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class UserPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->each(function ($user) {
            if ($user instanceof User) {
                /* the yearly plan, so seeded users can try every template */
                $user->activePackage()->create([
                    "package_id" => Package::firstWhere("type", PackageTypeEnum::YEARLY)->id,
                    "expired_at" => Carbon::now()->addYear()->subDays(90),
                ]);
            }
        });
    }
}
