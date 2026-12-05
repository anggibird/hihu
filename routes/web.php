<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;

// Redirect halaman utama
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// Login
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    Route::get('/qris', [DashboardController::class, 'qris'])->name('qris');
    Route::get('/transactions', [DashboardController::class, 'transactions'])->name('transactions');
    Route::get('/settlement', [DashboardController::class, 'settlement'])->name('settlement');
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');

});