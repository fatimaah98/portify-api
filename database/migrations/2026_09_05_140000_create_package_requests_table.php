<?php

use App\Enum\PackageRequestStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('package_requests', function (Blueprint $table) {
            $table->engine("InnoDB");
            $table->uuid("id")->primary();
            $table->foreignUuid("user_id")->constrained("users")->cascadeOnDelete();
            $table->foreignUuid("package_id")->constrained("packages")->cascadeOnDelete();
            /* there is no payment gateway yet, so a paid plan stays pending until the admin activates it by hand */
            $table->unsignedTinyInteger("status")->default(PackageRequestStatusEnum::PENDING->value);
            $table->timestamp("activated_at")->nullable();
            /* the subscription this request produced, so an activated request is traceable to its row */
            $table->foreignUuid("user_package_id")->nullable()->constrained("user_packages")->nullOnDelete();
            $table->timestamps();
            /* the admin list is always "pending ones, oldest first" */
            $table->index(["status", "created_at"]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('package_requests');
    }
};
