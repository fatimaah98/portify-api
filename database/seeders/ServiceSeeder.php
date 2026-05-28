<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = base_path("database/seeders/json/services.json");
        if (!File::exists($path)) {
            $this->command->error("JSON services not found");
            return;
        }
        $json = File::get($path);
        $data = json_decode($json, true);
        foreach ($data as $datum) {
            $user = User::firstWhere("phone", $datum["phone"]);
            $user->services()->create([
                "title" => $datum["title"],
                "icon" => $datum["icon"],
                "description" => $datum["description"],
            ]);
        }
    }
}
