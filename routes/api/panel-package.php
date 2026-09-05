<?php
/**
 * packages Routes
 */

use App\Http\Controllers\API\V1\General\Package\PackageListController;
use App\Http\Controllers\API\V1\Panel\Package\SubscribePackageController;
use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "packages",
    "as" => "packages."
], function () {
    /* the same catalog the public route serves, so the panel does not need a second shape */
    Route::get("/", PackageListController::class)->name("list");
    /* one endpoint for all three plans: free starts now, a paid one is sent to telegram */
    Route::post("/{package}/subscribe", SubscribePackageController::class)->name("subscribe");
});
