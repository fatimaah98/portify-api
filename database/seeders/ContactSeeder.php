<?php

namespace Database\Seeders;

use App\Enum\ContactPlatformEnum;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use InvalidArgumentException;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = base_path("database/seeders/json/contacts.json");
        if (!File::exists($path)) {
            $this->command->error("JSON contacts not found");
            return;
        }
        $json = File::get($path);
        $data = json_decode($json, true);
        foreach ($data as $datum) {
            $user = User::firstWhere("phone", $datum['phone']);
            if ($user) {
                $platformEnum = match (strtolower($datum["platform"])) {
                    'email' => ContactPlatformEnum::EMAIL,
                    'phone' => ContactPlatformEnum::PHONE,
                    'linkedin' => ContactPlatformEnum::LINKEDIN,
                    'github' => ContactPlatformEnum::GITHUB,
                    'instagram' => ContactPlatformEnum::INSTAGRAM,
                    'twitter' => ContactPlatformEnum::TWITTER,
                    'facebook' => ContactPlatformEnum::FACEBOOK,
                    'whats_app',
                    'whatsapp' => ContactPlatformEnum::WHATS_APP,
                    default => throw new InvalidArgumentException("Unknown platform: {$datum['platform']}"),
                };
                $user->contacts()->create([
                    "platform" => $platformEnum,
                    "key" => empty($datum['label']) ? "not-set" : $datum['label'],
                    "value" => $datum['link'],
                ]);
            }
        }
    }
}
