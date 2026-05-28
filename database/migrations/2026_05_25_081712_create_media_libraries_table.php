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
        Schema::create('media_libraries', function (Blueprint $table) {
            $table->engine("InnoDB");
            $table->uuid('id')->primary();
            $table->string('title')->nullable()->index();
            $table->string('alt')->nullable();
            $table->string('slug')->nullable()->unique();
            $table->foreignUuid("user_id")->nullable()->constrained("users")->cascadeOnDelete();
            $table->foreignUuid("uploader_id")->nullable()->constrained("users")->cascadeOnDelete();
            $table->unsignedBigInteger("size")->default(0);
            $table->string('extension', 20)->nullable();
            $table->string('mime_type')->nullable();
            $table->text("path")->nullable();
            $table->text('preview_path')->nullable();
            $table->text('description')->nullable();
            $table->text('content')->nullable();
            $table->foreignUuid('thumbnail_id')->nullable()->constrained("media_libraries")->nullOnDelete();
            $table->unsignedInteger("width")->nullable();
            $table->unsignedInteger("height")->nullable();
            $table->ipAddress("ip")->nullable();
            $table->tinyInteger('status')->default(\App\Enum\MediaLibraryStatusEnum::PENDING->value);
            $table->text('error_message')->nullable();
            $table->boolean("in_use")->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_libraries');
    }
};
