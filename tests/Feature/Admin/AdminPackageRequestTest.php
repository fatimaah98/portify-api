<?php

use App\Enum\PackageRequestStatusEnum;
use App\Enum\PackageTypeEnum;
use App\Models\Package;
use App\Models\PackageRequest;
use App\Models\User;
use App\Services\V1\Admin\PackageRequest\ApprovePackageRequestService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

function createAdminPackage(PackageTypeEnum $type = PackageTypeEnum::QUARTERLY): Package
{
    return Package::query()->create([
        "title" => strtolower($type->name),
        "type" => $type,
        "duration" => $type === PackageTypeEnum::YEARLY ? 365 : 90,
        "price_per_day" => 10,
        "yearly_offer" => $type === PackageTypeEnum::YEARLY ? 20 : 0,
    ]);
}

function createAdminPackageRequest(
    User $user,
    Package $package,
    PackageRequestStatusEnum $status = PackageRequestStatusEnum::PENDING
): PackageRequest {
    return $user->packageRequests()->create([
        "package_id" => $package->id,
        "status" => $status,
    ]);
}

it("lists pending requests oldest first with user and package data", function () {
    $admin = User::factory()->admin()->create();
    $firstUser = User::factory()->customer()->create(["first_name" => "First"]);
    $secondUser = User::factory()->customer()->create(["first_name" => "Second"]);
    $package = createAdminPackage();

    $baseTime = now()->startOfMinute();
    Carbon::setTestNow($baseTime->copy()->subHour());
    $first = createAdminPackageRequest($firstUser, $package);
    Carbon::setTestNow($baseTime);
    $second = createAdminPackageRequest($secondUser, $package);
    Carbon::setTestNow($baseTime->copy()->addHour());
    createAdminPackageRequest(User::factory()->create(), $package, PackageRequestStatusEnum::CANCELED);
    Carbon::setTestNow();
    Sanctum::actingAs($admin);

    $this->getJson("/api/v1/admin/package-requests")
        ->assertOk()
        ->assertJsonCount(2, "data")
        ->assertJsonPath("data.0.id", $first->id)
        ->assertJsonPath("data.0.user.fullname", $firstUser->fullname)
        ->assertJsonPath("data.0.package.id", $package->id)
        ->assertJsonPath("data.1.id", $second->id);
});

it("supports filtering the package request history by status", function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->customer()->create();
    $package = createAdminPackage();
    createAdminPackageRequest($user, $package);
    $canceled = createAdminPackageRequest($user, $package, PackageRequestStatusEnum::CANCELED);
    Sanctum::actingAs($admin);

    $this->getJson(
        "/api/v1/admin/package-requests?filter[status]=".PackageRequestStatusEnum::CANCELED->value
    )->assertOk()
        ->assertJsonCount(1, "data")
        ->assertJsonPath("data.0.id", $canceled->id);
});

it("approves exactly the requested package and links the new subscription", function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->customer()->create();
    $package = createAdminPackage(PackageTypeEnum::YEARLY);
    $packageRequest = createAdminPackageRequest($user, $package);
    Sanctum::actingAs($admin);

    Carbon::setTestNow("2026-09-10 12:00:00");
    $response = $this->postJson("/api/v1/admin/package-requests/{$packageRequest->id}/approve");
    Carbon::setTestNow();

    $response->assertOk()
        ->assertJsonPath("data.package_request.id", $packageRequest->id)
        ->assertJsonPath("data.package_request.status", PackageRequestStatusEnum::ACTIVATED->value)
        ->assertJsonPath("data.subscription.package.id", $package->id);

    $subscriptionId = $response->json("data.subscription.id");
    $this->assertDatabaseHas("package_requests", [
        "id" => $packageRequest->id,
        "status" => PackageRequestStatusEnum::ACTIVATED->value,
        "user_package_id" => $subscriptionId,
    ]);
    $this->assertDatabaseHas("user_packages", [
        "id" => $subscriptionId,
        "user_id" => $user->id,
        "package_id" => $package->id,
    ]);
    $this->assertDatabaseCount("user_packages", 1);
});

it("rejects approving a request more than once without another subscription", function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->customer()->create();
    $packageRequest = createAdminPackageRequest($user, createAdminPackage());
    Sanctum::actingAs($admin);

    $this->postJson("/api/v1/admin/package-requests/{$packageRequest->id}/approve")->assertOk();
    $this->postJson("/api/v1/admin/package-requests/{$packageRequest->id}/approve")
        ->assertStatus(409)
        ->assertJsonPath("errors.exception.0", ApprovePackageRequestService::NOT_PENDING_MESSAGE);

    $this->assertDatabaseCount("user_packages", 1);
});

it("rejects canceled package requests", function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->customer()->create();
    $packageRequest = createAdminPackageRequest(
        $user,
        createAdminPackage(),
        PackageRequestStatusEnum::CANCELED
    );
    Sanctum::actingAs($admin);

    $this->postJson("/api/v1/admin/package-requests/{$packageRequest->id}/approve")
        ->assertStatus(409);

    $this->assertDatabaseCount("user_packages", 0);
});
