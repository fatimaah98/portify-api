<?php

use App\Http\Controllers\API\V1\General\Media\ViewMediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/{media:slug}', ViewMediaController::class)
    ->name('view-media');
