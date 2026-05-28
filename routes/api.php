<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/**
 * v1 Routes
 */
Route::group([
    "prefix" => "v1",
    "as" => "v1."
], function () {
    Route::group([], base_path("routes/api/auth.php"));

    /**
     * panel Routes
     */
    Route::group([
        "prefix" => "panel",
        "as" => "panel.",
        "middleware" => ["auth:sanctum"]
    ], function () {
        Route::group([], base_path("routes/api/panel-profile.php"));
        Route::group([], base_path("routes/api/panel-service.php"));
        Route::group([], base_path("routes/api/panel-project.php"));
    });

    Route::any('test', \App\Http\Controllers\TestController::class)->name('test');
});
