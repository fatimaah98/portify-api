<?php
/**
 * contacts Routes
 */

use App\Http\Controllers\API\V1\General\Contact\UserContactListController;
use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "contacts",
    "as" => "contacts."
], function () {
    Route::get('/', UserContactListController::class)->name("index");
});
