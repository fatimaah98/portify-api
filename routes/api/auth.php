<?php
/**
 * auth Routes
 */

use App\Http\Controllers\API\V1\Auth\LoginViaPasswordController;
use App\Http\Controllers\API\V1\Auth\LogoutController;
use App\Http\Controllers\API\V1\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "auth",
    "as" => "auth."
], function () {
    Route::post('login-via-password', LoginViaPasswordController::class)
        ->middleware("guest")
        ->name('login-via-password');
    Route::any('logout', LogoutController::class)
        ->middleware('auth:sanctum')
        ->name('logout');
    Route::post('/register', RegisterController::class)
        ->name("register")
        ->middleware("guest");
});
