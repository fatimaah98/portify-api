<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /*use WithoutModelEvents;*/

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ServiceSeeder::class,
            ProjectSeeder::class,
            ContactSeeder::class,
            PortfolioSeeder::class,
            PackageSeeder::class,
            UserPackageSeeder::class,
        ]);
    }
}
