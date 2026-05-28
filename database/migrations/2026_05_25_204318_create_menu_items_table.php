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
        Schema::create('menu_items', function (Blueprint $table) {
            $table->engine("InnoDB");
            $table->uuid("id")->primary();
            $table->foreignUuid("menu_id")->constrained("menus")->cascadeOnDelete();
            $table->foreignUuid("parent_id")->nullable()->constrained("menu_items")->cascadeOnDelete();
            $table->string("name");
            $table->string("link")->nullable();
            $table->tinyInteger("target_type")->nullable();
            $table->boolean("active")->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
