<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Package::create([
            "duration" => 30,
            "price_per_day" => 9.96,
            "yearly_offer" => 20,
        ]);
    }
}
