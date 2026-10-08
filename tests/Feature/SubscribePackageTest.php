<?php

use App\Enum\PackageRequestStatusEnum;
use App\Enum\PackageTypeEnum;
use App\Models\Package;
use App\Models\User;
use App\Services\V1\Panel\Package\SubscribePackageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

function createSubscribeUser(string $email = 'subscriber@example.com', ?string $phone = null): User
{
    return User::query()->create([
        'first_name' => 'Subscriber',
        'email' => $email,
        'phone' => $phone,
        'password' => 'password',
    ]);
}

function createSubscribePackage(PackageTypeEnum $type): Package
{
    return Package::query()->create([
        'title' => strtolower($type->name),
        'type' => $type,
        'duration' => match ($type) {
            PackageTypeEnum::FREE => 30,
            PackageTypeEnum::QUARTERLY => 90,
            PackageTypeEnum::YEARLY => 365,
        },
        'price_per_day' => $type === PackageTypeEnum::FREE ? 0 : 9.96,
        'yearly_offer' => $type === PackageTypeEnum::YEARLY ? 20 : 0,
    ]);
}

dataset('paid package types', [
    'quarterly' => PackageTypeEnum::QUARTERLY,
    'yearly' => PackageTypeEnum::YEARLY,
]);

test('the free package activates immediately without creating a package request', function () {
    $user = createSubscribeUser();
    $package = createSubscribePackage(PackageTypeEnum::FREE);
    Sanctum::actingAs($user);

    $response = $this->postJson("/api/v1/panel/packages/{$package->id}/subscribe");

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.active_package.title', $package->title)
        ->assertJsonPath('data.active_package.type', PackageTypeEnum::FREE->value)
        ->assertJsonPath('data.active_package.duration', $package->duration)
        ->assertJsonPath('data.active_package.is_expired', false)
        ->assertJsonPath('data.package_request', null);

    $this->assertDatabaseHas('user_packages', [
        'id' => $response->json('data.active_package.id'),
        'user_id' => $user->id,
        'package_id' => $package->id,
    ]);
    $this->assertDatabaseCount('package_requests', 0);
});

test('the profile exposes the free package immediately after activation', function () {
    $user = createSubscribeUser();
    $package = createSubscribePackage(PackageTypeEnum::FREE);
    Sanctum::actingAs($user);

    $subscription = $this->postJson("/api/v1/panel/packages/{$package->id}/subscribe")->assertOk();

    $this->getJson('/api/v1/panel/profile')
        ->assertOk()
        ->assertJsonPath('data.active_package.id', $subscription->json('data.active_package.id'))
        ->assertJsonPath('data.active_package.type', PackageTypeEnum::FREE->value)
        ->assertJsonPath('data.can_activate_free', false)
        ->assertJsonPath('data.pending_package_request', null);
});

test('paid package selections create pending requests without activating a subscription', function (PackageTypeEnum $type) {
    $user = createSubscribeUser($type->name.'@example.com');
    $package = createSubscribePackage($type);
    Sanctum::actingAs($user);

    $response = $this->postJson("/api/v1/panel/packages/{$package->id}/subscribe");

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.active_package', null)
        ->assertJsonPath('data.package_request.package_id', $package->id)
        ->assertJsonPath('data.package_request.title', $package->title)
        ->assertJsonPath('data.package_request.type', $type->value)
        ->assertJsonPath('data.package_request.status', PackageRequestStatusEnum::PENDING->value);

    $this->assertDatabaseHas('package_requests', [
        'id' => $response->json('data.package_request.id'),
        'user_id' => $user->id,
        'package_id' => $package->id,
        'status' => PackageRequestStatusEnum::PENDING->value,
    ]);
    $this->assertDatabaseCount('user_packages', 0);
})->with('paid package types');

test('repeating a paid selection is rejected while its request is pending', function () {
    $user = createSubscribeUser();
    $package = createSubscribePackage(PackageTypeEnum::QUARTERLY);
    Sanctum::actingAs($user);

    $first = $this->postJson("/api/v1/panel/packages/{$package->id}/subscribe")->assertOk();

    $this->postJson("/api/v1/panel/packages/{$package->id}/subscribe")
        ->assertStatus(409)
        ->assertJsonPath('success', false)
        ->assertJsonPath('errors.exception.0', SubscribePackageService::PENDING_REQUEST_MESSAGE);

    $this->assertDatabaseHas('package_requests', [
        'id' => $first->json('data.package_request.id'),
        'status' => PackageRequestStatusEnum::PENDING->value,
    ]);
    $this->assertDatabaseCount('package_requests', 1);
    $this->assertDatabaseCount('user_packages', 0);
});

test('selecting another paid package is rejected while a request is pending', function () {
    $user = createSubscribeUser();
    $quarterly = createSubscribePackage(PackageTypeEnum::QUARTERLY);
    $yearly = createSubscribePackage(PackageTypeEnum::YEARLY);
    Sanctum::actingAs($user);

    $quarterlyResponse = $this->postJson("/api/v1/panel/packages/{$quarterly->id}/subscribe")->assertOk();

    $this->postJson("/api/v1/panel/packages/{$yearly->id}/subscribe")
        ->assertStatus(409)
        ->assertJsonPath('errors.exception.0', SubscribePackageService::PENDING_REQUEST_MESSAGE);

    $this->assertDatabaseHas('package_requests', [
        'id' => $quarterlyResponse->json('data.package_request.id'),
        'status' => PackageRequestStatusEnum::PENDING->value,
    ]);
    $this->assertDatabaseMissing('package_requests', [
        'package_id' => $yearly->id,
    ]);
    $this->assertDatabaseCount('package_requests', 1);
});

test('a paid package can be requested after the previous request is canceled', function () {
    $user = createSubscribeUser();
    $quarterly = createSubscribePackage(PackageTypeEnum::QUARTERLY);
    $yearly = createSubscribePackage(PackageTypeEnum::YEARLY);
    Sanctum::actingAs($user);

    $firstRequest = $this->postJson("/api/v1/panel/packages/{$quarterly->id}/subscribe")
        ->assertOk()
        ->json('data.package_request');

    $user->packageRequests()->whereKey($firstRequest['id'])->update([
        'status' => PackageRequestStatusEnum::CANCELED,
    ]);

    $secondRequest = $this->postJson("/api/v1/panel/packages/{$yearly->id}/subscribe")
        ->assertOk()
        ->json('data.package_request');

    expect($secondRequest['id'])->not->toBe($firstRequest['id']);
    $this->assertDatabaseHas('package_requests', [
        'id' => $secondRequest['id'],
        'package_id' => $yearly->id,
        'status' => PackageRequestStatusEnum::PENDING->value,
    ]);
    $this->assertDatabaseCount('package_requests', 2);
});

test('selecting free is rejected while a paid request is pending', function () {
    $user = createSubscribeUser();
    $quarterly = createSubscribePackage(PackageTypeEnum::QUARTERLY);
    $free = createSubscribePackage(PackageTypeEnum::FREE);
    Sanctum::actingAs($user);

    $paidResponse = $this->postJson("/api/v1/panel/packages/{$quarterly->id}/subscribe")->assertOk();

    $this->postJson("/api/v1/panel/packages/{$free->id}/subscribe")
        ->assertStatus(409)
        ->assertJsonPath('errors.exception.0', SubscribePackageService::PENDING_REQUEST_MESSAGE);

    $this->assertDatabaseHas('package_requests', [
        'id' => $paidResponse->json('data.package_request.id'),
        'status' => PackageRequestStatusEnum::PENDING->value,
    ]);
    $this->assertDatabaseMissing('user_packages', [
        'user_id' => $user->id,
        'package_id' => $free->id,
    ]);
});

test('a used free package is rejected without creating another subscription', function () {
    $user = createSubscribeUser();
    $free = createSubscribePackage(PackageTypeEnum::FREE);
    Sanctum::actingAs($user);

    $this->postJson("/api/v1/panel/packages/{$free->id}/subscribe")->assertOk();

    $this->postJson("/api/v1/panel/packages/{$free->id}/subscribe")
        ->assertUnprocessable()
        ->assertJsonPath('success', false)
        ->assertJsonPath('errors.exception.0', SubscribePackageService::FREE_USED_MESSAGE);

    $this->assertDatabaseCount('package_requests', 0);
    $this->assertDatabaseCount('user_packages', 1);
});

test('a paid package can be requested while the free package remains active', function () {
    $user = createSubscribeUser();
    $free = createSubscribePackage(PackageTypeEnum::FREE);
    $yearly = createSubscribePackage(PackageTypeEnum::YEARLY);
    Sanctum::actingAs($user);

    $freeResponse = $this->postJson("/api/v1/panel/packages/{$free->id}/subscribe")->assertOk();
    $paidResponse = $this->postJson("/api/v1/panel/packages/{$yearly->id}/subscribe")->assertOk();

    $paidResponse
        ->assertJsonPath('data.active_package', null)
        ->assertJsonPath('data.package_request.package_id', $yearly->id)
        ->assertJsonPath('data.package_request.status', PackageRequestStatusEnum::PENDING->value);
    $this->assertDatabaseHas('user_packages', [
        'id' => $freeResponse->json('data.active_package.id'),
        'user_id' => $user->id,
        'package_id' => $free->id,
    ]);
    $this->assertDatabaseHas('package_requests', [
        'id' => $paidResponse->json('data.package_request.id'),
        'status' => PackageRequestStatusEnum::PENDING->value,
    ]);
});

test('the admin activation command activates the requested paid package', function () {
    $phone = '09120000000';
    $user = createSubscribeUser('paid@example.com', $phone);
    $package = createSubscribePackage(PackageTypeEnum::QUARTERLY);
    Sanctum::actingAs($user);

    $request = $this->postJson("/api/v1/panel/packages/{$package->id}/subscribe")
        ->assertOk()
        ->json('data.package_request');

    $this->artisan("packages:activate {$phone} quarterly")
        ->expectsOutputToContain("[{$package->title}] is active until")
        ->assertSuccessful();

    $this->assertDatabaseHas('package_requests', [
        'id' => $request['id'],
        'status' => PackageRequestStatusEnum::ACTIVATED->value,
    ]);
    $this->assertDatabaseHas('user_packages', [
        'user_id' => $user->id,
        'package_id' => $package->id,
    ]);
});

test('an unknown package returns not found without creating records', function () {
    $user = createSubscribeUser();
    Sanctum::actingAs($user);

    $this->postJson('/api/v1/panel/packages/00000000-0000-4000-8000-000000000000/subscribe')
        ->assertNotFound();

    $this->assertDatabaseCount('package_requests', 0);
    $this->assertDatabaseCount('user_packages', 0);
});
