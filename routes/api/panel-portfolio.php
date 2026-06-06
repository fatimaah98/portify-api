<?php
/**
 * portfolios Routes
 */

use App\Http\Controllers\API\V1\Panel\Portfolio\GetPortfolioController;
use App\Http\Controllers\API\V1\Panel\Portfolio\UpdatePortfolioController;
use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "portfolios",
    "as" => "portfolios."
], function () {
    Route::get("/", GetPortfolioController::class)->name("index");
    Route::put("/", UpdatePortfolioController::class)->name("update");
});
