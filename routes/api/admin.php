<?php

use App\Http\Controllers\API\V1\Admin\PackageRequest\ApprovePackageRequestController;
use App\Http\Controllers\API\V1\Admin\PackageRequest\PackageRequestListController;
use App\Http\Controllers\API\V1\Admin\User\GetUserController;
use App\Http\Controllers\API\V1\Admin\User\UpdateUserDomainController;
use App\Http\Controllers\API\V1\Admin\User\UpdateUserRoleController;
use App\Http\Controllers\API\V1\Admin\User\UserListController;
use Illuminate\Support\Facades\Route;

Route::get("users", UserListController::class)->name("users.list");
Route::get("users/{user}", GetUserController::class)->name("users.get");
Route::patch("users/{user}/role", UpdateUserRoleController::class)->name("users.update-role");
Route::patch("users/{user}/domain", UpdateUserDomainController::class)->name("users.update-domain");

Route::get("package-requests", PackageRequestListController::class)->name("package-requests.list");
Route::post("package-requests/{packageRequest}/approve", ApprovePackageRequestController::class)
    ->name("package-requests.approve");
