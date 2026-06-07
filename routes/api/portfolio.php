<?php
/**
 * portfolio Routes
 */

use App\Http\Controllers\API\V1\General\Portfolio\GetPortfolioController;
use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "portfolio",
    "as" => "portfolio."
], function () {
    Route::get('/', GetPortfolioController::class)->name("index");
});
