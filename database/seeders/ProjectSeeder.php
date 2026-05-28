<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = base_path("database/seeders/json/projects.json");
        if (!File::exists($path)) {
            $this->command->error("JSON projects not found");
            return;
        }
        $json = File::get($path);
        $data = json_decode($json, true);
        foreach ($data as $datum) {
            $user = User::firstWhere("phone", $datum['phone']);
            if ($user) {
                $user->projects()->create([
                    "title" => $datum['title'],
                    "summary" => $datum['summary'],
                    "description" => $datum['description'],
                    "tags" => $datum['tags'],
                ]);
            }
        }
    }
}
