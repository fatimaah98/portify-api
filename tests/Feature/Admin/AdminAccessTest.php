<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it("requires authentication for admin routes", function () {
    $this->getJson("/api/v1/admin/users")->assertUnauthorized();
});

it("forbids customers from admin routes", function () {
    Sanctum::actingAs(User::factory()->customer()->create());

    $this->getJson("/api/v1/admin/users")
        ->assertForbidden()
        ->assertJsonPath("success", false);
});

it("allows admins to access admin routes", function () {
    Sanctum::actingAs(User::factory()->admin()->create());

    $this->getJson("/api/v1/admin/users")
        ->assertOk()
        ->assertJsonPath("success", true);
});
