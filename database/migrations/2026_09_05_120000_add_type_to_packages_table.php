<?php

use App\Enum\PackageTypeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->tinyInteger("type")->default(PackageTypeEnum::FREE->value)->after("title");
        });
        /* rows created before this column: a year or longer is the yearly plan, shorter is the monthly one */
        DB::table("packages")->where("duration", ">=", 365)->update(["type" => PackageTypeEnum::YEARLY->value]);
        DB::table("packages")->whereBetween("duration", [1, 364])->update(["type" => PackageTypeEnum::QUARTERLY->value]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn("type");
        });
    }
};
