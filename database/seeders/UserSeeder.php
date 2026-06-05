<?php

namespace Database\Seeders;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = base_path("database/seeders/json/users.json");
        if (!File::exists($path)) {
            $this->command->error("JSON back-links not found");
            return;
        }
        $json = File::get($path);
        $data = json_decode($json, true);
        foreach ($data as $datum) {
            $user = User::create([
                "email" => $datum["email"],
                "first_name" => $datum["fullname"],
                "phone" => $datum["phone"],
                "email_verified_at" => now(),
                "phone_verified_at" => now(),
                "domain" => $datum["host"],
                "password" => $datum["phone"],
            ]);
            if (!empty($datum["location"])) {
                $user->addresses()->create([
                    "city" => $datum["location"]
                ]);
            }
            $user->profile()->update([
                "job_title" => !empty($datum['jobTitle']) ? $datum['jobTitle'] : null,
                "experience" => !empty($datum['exprience']) ? $datum['exprience'] : null,
                "quote" => !empty($datum['qoute']) ? $datum['qoute'] : null,
                "about" => !empty($datum['about']) ? $datum['about'] : null,
            ]);
            if (count($datum['skills'])) {
                foreach ($datum['skills'] as $skill) {
                    $id = Skill::firstOrCreate([
                        "title" => $skill["label"],
                    ])->id;
                    $user->skills()->attach($id, ['percent' => (int)$skill['value'] ?? 0]);
                }
            }
        }
    }
}
