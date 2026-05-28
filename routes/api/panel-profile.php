<?php
/**
 * profile Routes
 */

use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "profile",
    "as" => "profile."
], function () {
    Route::put('/', \App\Http\Controllers\API\V1\Panel\Profile\UpdateProfileController::class)->name("update-profile");
    Route::get('/' , \App\Http\Controllers\API\V1\Panel\Profile\GetProfileController::class)->name("get-profile");
});
