<?php
/**
 * contacts Routes
 */

use App\Http\Controllers\API\V1\Panel\Contact\ContactListController;
use App\Http\Controllers\API\V1\Panel\Contact\CreateContactController;
use App\Http\Controllers\API\V1\Panel\Contact\DeleteContactController;
use App\Http\Controllers\API\V1\Panel\Contact\UpdateContactController;
use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "contacts",
    "as" => "contacts."
], function () {
    Route::post('/', CreateContactController::class)->name('create');
    Route::get('/', ContactListController::class)->name('list');
    Route::put('/{contact}', UpdateContactController::class)->name('update');
    Route::delete('/{contact}', DeleteContactController::class)->name('delete');
});
