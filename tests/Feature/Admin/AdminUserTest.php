<?php

use App\Enum\RoleEnum;
use App\Enum\TemplateEnum;
use App\Enum\UserStatusEnum;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\User;
use App\Services\V1\Admin\User\UpdateUserRoleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it("lists users with search filters pagination and no sensitive fields", function () {
    $admin = User::factory()->admin()->create();
    User::factory()->customer()->create([
        "first_name" => "Target",
        "last_name" => "Person",
        "email" => "target@example.com",
        "status" => UserStatusEnum::ACTIVE,
    ]);
    User::factory()->customer()->create(["email" => "other@example.com"]);
    Sanctum::actingAs($admin);

    $response = $this->getJson(
        "/api/v1/admin/users?filter[search]=Target&filter[role]=".RoleEnum::CUSTOMER->value
        ."&filter[status]=".UserStatusEnum::ACTIVE->value
    );

    $response->assertOk()
        ->assertJsonCount(1, "data")
        ->assertJsonPath("data.0.fullname", "Target Person")
        ->assertJsonPath("data.0.email", "target@example.com")
        ->assertJsonPath("pagination.total", 1)
        ->assertJsonMissingPath("data.0.password")
        ->assertJsonMissingPath("data.0.remember_token");
});

it("returns complete user details with portfolio subscriptions and package requests", function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->customer()->create(["domain" => "target"]);
    $package = Package::query()->create([
        "title" => "monthly",
        "type" => 2,
        "duration" => 30,
        "price_per_day" => 10,
        "yearly_offer" => 0,
    ]);
    $subscription = $user->packages()->create([
        "package_id" => $package->id,
        "started_at" => now(),
        "expired_at" => now()->addDays(30),
    ]);
    $packageRequest = $user->packageRequests()->create([
        "package_id" => $package->id,
        "status" => 2,
        "activated_at" => now(),
        "user_package_id" => $subscription->id,
    ]);
    Portfolio::query()->create([
        "user_id" => $user->id,
        "template" => TemplateEnum::NEON,
        "is_published" => true,
    ]);
    Sanctum::actingAs($admin);

    $this->getJson("/api/v1/admin/users/{$user->id}")
        ->assertOk()
        ->assertJsonPath("data.id", $user->id)
        ->assertJsonPath("data.domain", "target")
        ->assertJsonPath("data.portfolio.is_published", true)
        ->assertJsonPath("data.subscriptions.0.id", $subscription->id)
        ->assertJsonPath("data.package_requests.0.id", $packageRequest->id)
        ->assertJsonMissingPath("data.password");
});

it("allows changing another users role", function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->customer()->create();
    Sanctum::actingAs($admin);

    $this->patchJson("/api/v1/admin/users/{$user->id}/role", [
        "role" => RoleEnum::ADMIN->value,
    ])->assertOk()->assertJsonPath("data.role", RoleEnum::ADMIN->value);

    expect($user->refresh()->role)->toBe(RoleEnum::ADMIN);
});

it("rejects invalid roles and changing the admins own role", function () {
    $admin = User::factory()->admin()->create();
    Sanctum::actingAs($admin);

    $this->patchJson("/api/v1/admin/users/{$admin->id}/role", ["role" => 99])
        ->assertUnprocessable();

    $this->patchJson("/api/v1/admin/users/{$admin->id}/role", [
        "role" => RoleEnum::CUSTOMER->value,
    ])->assertUnprocessable()
        ->assertJsonPath("errors.exception.0", UpdateUserRoleService::OWN_ROLE_MESSAGE);

    expect($admin->refresh()->role)->toBe(RoleEnum::ADMIN);
});
