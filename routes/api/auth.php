<?php
/**
 * auth Routes
 */

use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "auth",
    "as" => "auth."
], function () {
    Route::post('login-via-password', \App\Http\Controllers\API\V1\Auth\LoginViaPasswordController::class)->name('login-via-password');
});
