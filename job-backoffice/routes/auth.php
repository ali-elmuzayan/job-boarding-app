<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


Route::middleware("guest")->group(function () {
   Route::get('login', [AuthController::class,'create'])->name('login');
});



// Route admin: 
Route::middleware('guest')->group(function () {
Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'store'])->name('admin.login.store');
}); 
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class,'dashboard'])->name('admin.dashboard');
});


