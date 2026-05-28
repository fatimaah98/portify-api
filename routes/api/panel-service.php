<?php
/**
 * services Routes
 */

use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "services",
    "as" => "services."
], function () {
    Route::post('/', \App\Http\Controllers\API\V1\Panel\Service\CreateServiceController::class)->name("create");
    Route::put('/{service}', \App\Http\Controllers\API\V1\Panel\Service\UpdateServiceController::class)->name("update");
    Route::delete('/{userService}', \App\Http\Controllers\API\V1\Panel\Service\DeleteServiceController::class)->name("delete");
    Route::get('/' , \App\Http\Controllers\API\V1\Panel\Service\ServiceListController::class)->name("list");
});
