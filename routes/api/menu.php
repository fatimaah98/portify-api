<?php
/**
 * portfolio Routes
 */

use App\Http\Controllers\API\V1\General\Menu\GetMenuController;
use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "menu",
    "as" => "menu."
], function () {
    Route::get("/", GetMenuController::class)->name("index");
});
