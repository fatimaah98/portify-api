<?php

use App\Enum\TemplateEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            /* theme held legacy names (cafeini, cdl) that are not templates, so there is nothing to carry over */
            $table->dropColumn("theme");
            $table->string("template")->default(TemplateEnum::NEON->value)->after("cv_id");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropColumn("template");
            $table->string("theme")->default("cafeini")->after("cv_id");
        });
    }
};
