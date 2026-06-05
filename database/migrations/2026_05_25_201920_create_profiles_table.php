<?php

use App\Enum\UserStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->engine("InnoDB");
            $table->uuid("id")->primary();
            $table->foreignUuid("user_id")->constrained("users")->cascadeOnDelete();
            $table->foreignUuid("avatar_id")->nullable()->constrained("media_libraries")->nullOnDelete();
            $table->foreignUuid("logo_id")->nullable()->constrained("media_libraries")->nullOnDelete();
            $table->string("job_title")->nullable();
            $table->string("experience")->nullable();
            $table->string("quote")->nullable();
            $table->text("about")->nullable();
            $table->tinyInteger("status")->default(UserStatusEnum::UNKNOWN->value);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
