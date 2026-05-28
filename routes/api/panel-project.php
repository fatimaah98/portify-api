<?php
/**
 * projects Routes
 */

use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "projects",
    "as" => "projects."
], function () {
    Route::post("/", \App\Http\Controllers\API\V1\Panel\Project\CreateProjectController::class)->name("create");
    Route::put("/{project}", \App\Http\Controllers\API\V1\Panel\Project\UpdateProjectController::class)->name("update");
    Route::delete('/{project}' , \App\Http\Controllers\API\V1\Panel\Project\DeleteProjectController::class)->name("delete");
    Route::get('/' , \App\Http\Controllers\API\V1\Panel\Project\ProjectListController::class)->name("list");
});
