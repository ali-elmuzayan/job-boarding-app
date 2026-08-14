<?php

use App\Http\Controllers\Admin\Auth\AuthenticatedAdminController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

/**
 * Dashboard
 */
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard')
    ->middleware(['auth', 'role:admin']);

/**
 * Authentication
 */
Route::get('/admin/login', [AuthenticatedAdminController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AuthenticatedAdminController::class, 'store'])->name('admin.login.store');
Route::post('/admin/logout', [AuthenticatedAdminController::class, 'destroy'])->name('admin.logout')
    ->middleware(['auth', 'role:admin']);
