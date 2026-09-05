<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_packages', function (Blueprint $table) {
            /* stamped once each warning is sent, so the daily command never sends the same one twice */
            $table->timestamp("first_warning_at")->nullable()->after("expired_at");
            $table->timestamp("last_warning_at")->nullable()->after("first_warning_at");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_packages', function (Blueprint $table) {
            $table->dropColumn(["first_warning_at", "last_warning_at"]);
        });
    }
};
