<?php

use App\Http\Controllers\ExploreController;
use App\Http\Controllers\Front\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing.index');

Route::group(['middleware' => 'auth'], function () {
    Route::get('/explore', [ExploreController::class, 'index'])->name('explore.index');
});

require_once __DIR__.'/auth.php';
require_once __DIR__.'/admin.php';
