<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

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
        Route::group([], base_path("routes/api/panel-contact.php"));
        Route::group([], base_path("routes/api/panel-menu.php"));
        Route::group([], base_path("routes/api/panel-portfolio.php"));
    });

    Route::any('test', TestController::class)->name('test');
});
