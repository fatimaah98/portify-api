<?php

use App\Enum\PackageTypeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        /* the free trial grows from 5 days to a month and the monthly plan becomes a three month one.
           type 2 keeps its value, so user_packages and package_requests rows keep pointing at the same plan;
           a period already written keeps its own expired_at, only new activations use the new duration */
        DB::table("packages")->where("type", PackageTypeEnum::FREE->value)->update([
            "duration" => 30,
            "updated_at" => now(),
        ]);
        DB::table("packages")->where("type", PackageTypeEnum::QUARTERLY->value)->update([
            "title" => "quarterly",
            "duration" => 90,
            "updated_at" => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table("packages")->where("type", PackageTypeEnum::FREE->value)->update([
            "duration" => 5,
            "updated_at" => now(),
        ]);
        DB::table("packages")->where("type", PackageTypeEnum::QUARTERLY->value)->update([
            "title" => "monthly",
            "duration" => 30,
            "updated_at" => now(),
        ]);
    }
};
