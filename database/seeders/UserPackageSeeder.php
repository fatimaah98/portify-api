<?php

namespace Database\Seeders;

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
                $user->activePackage()->create([
                    "package_id" => Package::first()->id,
                    "expired_at" => Carbon::now()->addYear()->subDays(90),
                ]);
            }
        });
    }
}
