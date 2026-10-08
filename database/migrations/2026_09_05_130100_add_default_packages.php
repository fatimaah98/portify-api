<?php

use App\Enum\PackageTypeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        /* production only ever had the 30 day row, so the plans a user can actually reach are created here.
           PackageSeeder covers a fresh install; this keeps an existing database in the same shape. */
        $plans = [
            PackageTypeEnum::FREE->value => ["title" => "free", "duration" => 5, "price_per_day" => 0, "yearly_offer" => 0],
            PackageTypeEnum::QUARTERLY->value => ["title" => "monthly", "duration" => 30, "price_per_day" => 9.96, "yearly_offer" => 20],
            PackageTypeEnum::YEARLY->value => ["title" => "yearly", "duration" => 365, "price_per_day" => 9.96, "yearly_offer" => 20],
        ];
        foreach ($plans as $type => $plan) {
            $existing = DB::table("packages")->where("type", $type)->first();
            if (!$existing) {
                DB::table("packages")->insert([
                    "id" => (string)Str::uuid(),
                    "type" => $type,
                    "title" => $plan["title"],
                    "duration" => $plan["duration"],
                    "price_per_day" => $plan["price_per_day"],
                    "yearly_offer" => $plan["yearly_offer"],
                    "created_at" => now(),
                    "updated_at" => now(),
                ]);
                continue;
            }
            /* the row that already existed has no title, and the dashboard now shows it */
            if (!$existing->title) {
                DB::table("packages")->where("id", $existing->id)->update([
                    "title" => $plan["title"],
                    "updated_at" => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /* the rows are reference data other tables point at, so dropping them is not reversible by design */
    }
};
