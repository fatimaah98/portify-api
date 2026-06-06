<?php
/**
 * contacts Routes
 */

use App\Services\V1\General\Contact\UserContactListService;
use Illuminate\Support\Facades\Route;

Route::group([
    "prefix" => "contacts",
    "as" => "contacts."
], function () {
    Route::get('/', UserContactListService::class)->name('index');
});
