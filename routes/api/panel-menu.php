<?php
/**
 * menu Routes
 */

use App\Http\Controllers\API\V1\Panel\Menu\ChangeMenuStatusController;
use App\Http\Controllers\API\V1\Panel\Menu\GetMenuController;
use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "menu",
    "as" => "menu."
], function () {
    /**
     * {menuItem} Routes
     */
    Route::group([
        "prefix" => "{menuItem}",
        "as" => "{menuItem}."
    ], function () {
        Route::get('/status', ChangeMenuStatusController::class)->name("status");
    });

    Route::get('/', GetMenuController::class)->name("index");
});
