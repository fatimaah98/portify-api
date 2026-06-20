<?php
/**
 * media Routes
 */

use App\Http\Controllers\API\V1\Panel\Media\DeleteMediaController;
use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "media",
    "as" => "media."
], function () {
    Route::delete('/{mediaLibrary}', DeleteMediaController::class)->name("delete");
});
