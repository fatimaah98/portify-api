<?php

use App\Enum\RoleEnum;
use App\Enum\TemplateEnum;
use App\Enum\UserStatusEnum;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\User;
use App\Services\UserDomainService;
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
        "title" => "quarterly",
        "type" => 2,
        "duration" => 90,
        "price_per_day" => 10,
        "yearly_offer" => 0,
    ]);
    $subscription = $user->packages()->create([
        "package_id" => $package->id,
        "started_at" => now(),
        "expired_at" => now()->addDays(90),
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

it("allows an admin to assign normalize and replace a users domain", function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->customer()->create();
    Sanctum::actingAs($admin);

    $this->patchJson("/api/v1/admin/users/{$user->id}/domain", [
        "domain" => " HTTPS://Portfolio.Example.COM/projects/one ",
    ])->assertOk()
        ->assertJsonPath("data.domain", "portfolio.example.com");

    $this->patchJson("/api/v1/admin/users/{$user->id}/domain", [
        "domain" => "new-domain.example.com",
    ])->assertOk()
        ->assertJsonPath("data.domain", "new-domain.example.com");

    expect($user->refresh()->domain)->toBe("new-domain.example.com");
});

it("accepts the users current domain but rejects a domain owned by another user", function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->customer()->create(["domain" => "current.example.com"]);
    User::factory()->customer()->create(["domain" => "taken.example.com"]);
    Sanctum::actingAs($admin);

    $this->patchJson("/api/v1/admin/users/{$user->id}/domain", [
        "domain" => "CURRENT.EXAMPLE.COM",
    ])->assertOk()->assertJsonPath("data.domain", "current.example.com");

    $this->patchJson("/api/v1/admin/users/{$user->id}/domain", [
        "domain" => "taken.example.com",
    ])->assertUnprocessable()->assertJsonValidationErrors("domain");

    expect($user->refresh()->domain)->toBe("current.example.com");
});

it("rejects malformed domains and unknown users", function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->customer()->create();
    Sanctum::actingAs($admin);

    foreach (["https://", "bad domain", "example.com:8080", "-bad.example.com"] as $domain) {
        $this->patchJson("/api/v1/admin/users/{$user->id}/domain", [
            "domain" => $domain,
        ])->assertUnprocessable()->assertJsonValidationErrors("domain");
    }

    $this->patchJson(
        "/api/v1/admin/users/00000000-0000-4000-8000-000000000000/domain",
        ["domain" => "valid.example.com"]
    )->assertNotFound();

    expect($user->refresh()->domain)->toBeNull();
});

it("protects domain assignment from guests and customers", function () {
    $user = User::factory()->customer()->create();

    $this->patchJson("/api/v1/admin/users/{$user->id}/domain", [
        "domain" => "valid.example.com",
    ])->assertUnauthorized();

    Sanctum::actingAs(User::factory()->customer()->create());
    $this->patchJson("/api/v1/admin/users/{$user->id}/domain", [
        "domain" => "valid.example.com",
    ])->assertForbidden();

    expect($user->refresh()->domain)->toBeNull();
});

it("keeps the domain assignment command overwrite and uniqueness rules", function () {
    $user = User::factory()->customer()->create([
        "phone" => "09121111111",
        "domain" => "old.example.com",
    ]);
    User::factory()->customer()->create(["domain" => "taken.example.com"]);

    $this->artisan("domains:assign {$user->phone} new.example.com")
        ->expectsOutputToContain(UserDomainService::ALREADY_ASSIGNED_MESSAGE)
        ->assertFailed();

    $this->artisan("domains:assign {$user->phone} HTTPS://NEW.EXAMPLE.COM/path --force")
        ->assertSuccessful();
    expect($user->refresh()->domain)->toBe("new.example.com");

    $this->artisan("domains:assign {$user->phone} taken.example.com --force")
        ->expectsOutputToContain(UserDomainService::TAKEN_MESSAGE)
        ->assertFailed();
    expect($user->refresh()->domain)->toBe("new.example.com");
});
