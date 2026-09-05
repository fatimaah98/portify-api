<?php

namespace Database\Seeders;

use App\Enum\TemplateEnum;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = base_path("database/seeders/json/portfolios.json");
        if (!File::exists($path)) {
            $this->command->error("JSON portfolio not found");
            return;
        }
        $json = File::get($path);
        $data = json_decode($json, true);
        foreach ($data as $datum) {
            $user = User::firstWhere("phone", $datum['phone']);
            if ($user) {
                $user->menus()->first()->items()->whereNotIn("name", $datum['menu'])->update([
                    "active" => false,
                ]);
                $user->portfolio()->update([
                    "is_published" => $datum['isPublished'],
                    /* the json still carries the legacy theme names, anything unknown starts on the free template */
                    "template" => TemplateEnum::tryFrom($datum['theme'] ?? "") ?? TemplateEnum::NEON,
                ]);
            }
        }
    }
}
