<?php
/**
 * projects Routes
 */

use App\Http\Controllers\API\V1\General\Project\GetProjectController;
use App\Http\Controllers\API\V1\General\Project\ProjectListController;
use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "projects",
    "as" => "projects."
], function () {
    Route::get('/', ProjectListController::class)->name("index");
    Route::get('/{project}', GetProjectController::class)->name("show");
});
