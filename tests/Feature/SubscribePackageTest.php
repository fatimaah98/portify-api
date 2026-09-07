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
            PackageTypeEnum::FREE => 5,
            PackageTypeEnum::MONTHLY => 30,
            PackageTypeEnum::YEARLY => 365,
        },
        'price_per_day' => $type === PackageTypeEnum::FREE ? 0 : 9.96,
        'yearly_offer' => $type === PackageTypeEnum::YEARLY ? 20 : 0,
    ]);
}

dataset('paid package types', [
    'monthly' => PackageTypeEnum::MONTHLY,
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

test('repeating the same paid selection reuses its pending request', function () {
    $user = createSubscribeUser();
    $package = createSubscribePackage(PackageTypeEnum::MONTHLY);
    Sanctum::actingAs($user);

    $first = $this->postJson("/api/v1/panel/packages/{$package->id}/subscribe")->assertOk();
    $second = $this->postJson("/api/v1/panel/packages/{$package->id}/subscribe")->assertOk();

    expect($second->json('data.package_request.id'))
        ->toBe($first->json('data.package_request.id'));
    $this->assertDatabaseCount('package_requests', 1);
    $this->assertDatabaseCount('user_packages', 0);
});

test('selecting another paid package cancels the previous pending request', function () {
    $user = createSubscribeUser();
    $monthly = createSubscribePackage(PackageTypeEnum::MONTHLY);
    $yearly = createSubscribePackage(PackageTypeEnum::YEARLY);
    Sanctum::actingAs($user);

    $monthlyResponse = $this->postJson("/api/v1/panel/packages/{$monthly->id}/subscribe")->assertOk();
    $yearlyResponse = $this->postJson("/api/v1/panel/packages/{$yearly->id}/subscribe")->assertOk();

    $this->assertDatabaseHas('package_requests', [
        'id' => $monthlyResponse->json('data.package_request.id'),
        'status' => PackageRequestStatusEnum::CANCELED->value,
    ]);
    $this->assertDatabaseHas('package_requests', [
        'id' => $yearlyResponse->json('data.package_request.id'),
        'status' => PackageRequestStatusEnum::PENDING->value,
    ]);
    $this->assertDatabaseCount('package_requests', 2);
});

test('switching back to a paid package preserves request history', function () {
    $user = createSubscribeUser();
    $monthly = createSubscribePackage(PackageTypeEnum::MONTHLY);
    $yearly = createSubscribePackage(PackageTypeEnum::YEARLY);
    Sanctum::actingAs($user);

    $firstMonthly = $this->postJson("/api/v1/panel/packages/{$monthly->id}/subscribe")->assertOk();
    $this->postJson("/api/v1/panel/packages/{$yearly->id}/subscribe")->assertOk();
    $secondMonthly = $this->postJson("/api/v1/panel/packages/{$monthly->id}/subscribe")->assertOk();

    expect($secondMonthly->json('data.package_request.id'))
        ->not->toBe($firstMonthly->json('data.package_request.id'));
    $this->assertDatabaseCount('package_requests', 3);
    $this->assertDatabaseHas('package_requests', [
        'id' => $firstMonthly->json('data.package_request.id'),
        'status' => PackageRequestStatusEnum::CANCELED->value,
    ]);
    $this->assertDatabaseHas('package_requests', [
        'id' => $secondMonthly->json('data.package_request.id'),
        'status' => PackageRequestStatusEnum::PENDING->value,
    ]);
});

test('selecting free cancels an existing paid request after activation succeeds', function () {
    $user = createSubscribeUser();
    $monthly = createSubscribePackage(PackageTypeEnum::MONTHLY);
    $free = createSubscribePackage(PackageTypeEnum::FREE);
    Sanctum::actingAs($user);

    $paidResponse = $this->postJson("/api/v1/panel/packages/{$monthly->id}/subscribe")->assertOk();
    $freeResponse = $this->postJson("/api/v1/panel/packages/{$free->id}/subscribe")->assertOk();

    $freeResponse
        ->assertJsonPath('data.active_package.type', PackageTypeEnum::FREE->value)
        ->assertJsonPath('data.package_request', null);
    $this->assertDatabaseHas('package_requests', [
        'id' => $paidResponse->json('data.package_request.id'),
        'status' => PackageRequestStatusEnum::CANCELED->value,
    ]);
    $this->assertDatabaseHas('user_packages', [
        'user_id' => $user->id,
        'package_id' => $free->id,
    ]);
});

test('a failed free selection does not cancel an existing paid request', function () {
    $user = createSubscribeUser();
    $free = createSubscribePackage(PackageTypeEnum::FREE);
    $monthly = createSubscribePackage(PackageTypeEnum::MONTHLY);
    Sanctum::actingAs($user);

    $this->postJson("/api/v1/panel/packages/{$free->id}/subscribe")->assertOk();
    $paidResponse = $this->postJson("/api/v1/panel/packages/{$monthly->id}/subscribe")->assertOk();

    $this->postJson("/api/v1/panel/packages/{$free->id}/subscribe")
        ->assertUnprocessable()
        ->assertJsonPath('success', false)
        ->assertJsonPath('errors.exception.0', SubscribePackageService::FREE_USED_MESSAGE);

    $this->assertDatabaseHas('package_requests', [
        'id' => $paidResponse->json('data.package_request.id'),
        'status' => PackageRequestStatusEnum::PENDING->value,
    ]);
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
    $package = createSubscribePackage(PackageTypeEnum::MONTHLY);
    Sanctum::actingAs($user);

    $request = $this->postJson("/api/v1/panel/packages/{$package->id}/subscribe")
        ->assertOk()
        ->json('data.package_request');

    $this->artisan("packages:activate {$phone} monthly")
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
