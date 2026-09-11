<?php

use App\Http\Controllers\TestController;
use App\Http\Middleware\CheckPackageExpiresMiddleware;
use App\Http\Middleware\DetectUserDomainMiddleware;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

/**
 * v1 Routes
 */
Route::group([
    "prefix" => "v1",
    "as" => "v1."
], function () {
    Route::group([], base_path("routes/api/auth.php"));
    Route::group([], base_path("routes/api/package.php"));

    /**
     * general Routes
     */
    Route::group([
        "prefix" => "general",
        "as" => "general.",
        "middleware" => [
            DetectUserDomainMiddleware::class,
            CheckPackageExpiresMiddleware::class,
        ]
    ], function () {
        Route::group([], base_path("routes/api/service.php"));
        Route::group([], base_path("routes/api/project.php"));
        Route::group([], base_path("routes/api/contact.php"));
        Route::group([], base_path("routes/api/portfolio.php"));
        Route::group([], base_path("routes/api/menu.php"));
    });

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
        Route::group([], base_path("routes/api/panel-media.php"));
        Route::group([], base_path("routes/api/panel-package.php"));
    });

    /**
     * admin Routes
     */
    Route::group([
        "prefix" => "admin",
        "as" => "admin.",
        "middleware" => ["auth:sanctum", EnsureUserIsAdmin::class]
    ], function () {
        Route::group([], base_path("routes/api/admin.php"));
    });

    Route::any('test', TestController::class)->name('test');
});
