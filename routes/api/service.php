<?php
/**
 * services Routes
 */

use App\Http\Controllers\API\V1\General\UserService\GetUserServiceController;
use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "services",
    "as" => "services."
], function () {
    Route::get('/', GetUserServiceController::class)->name("index");
});
