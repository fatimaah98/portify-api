<?php
/**
 * packages Routes
 */

use App\Http\Controllers\API\V1\General\Package\PackageListController;
use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "packages",
    "as" => "packages."
], function () {
    /* the marketing site draws the pricing page from here, so it stays outside auth and outside the domain check */
    Route::get("/", PackageListController::class)->name("list");
});
