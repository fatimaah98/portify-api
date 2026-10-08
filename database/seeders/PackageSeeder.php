<?php

namespace Database\Seeders;

use App\Enum\PackageTypeEnum;
use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /* keyed on type so re-seeding an existing database does not add a second copy of a plan */
        Package::firstOrCreate([
            "type" => PackageTypeEnum::FREE,
        ], [
            "title" => "free",
            "duration" => 30,
            "price_per_day" => 0,
        ]);
        Package::firstOrCreate([
            "type" => PackageTypeEnum::QUARTERLY,
        ], [
            "title" => "quarterly",
            "duration" => 90,
            "price_per_day" => 9.96,
            "yearly_offer" => 20,
        ]);
        Package::firstOrCreate([
            "type" => PackageTypeEnum::YEARLY,
        ], [
            "title" => "yearly",
            "duration" => 365,
            "price_per_day" => 9.96,
            "yearly_offer" => 20,
        ]);
    }
}
