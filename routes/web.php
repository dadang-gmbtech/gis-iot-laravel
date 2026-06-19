<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;


// Rute Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Letakkan di luar middleware 'auth' agar bisa diakses tanpa login
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->middleware('guest');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->middleware('guest');

// Rute Dashboard (Hanya bisa diakses jika sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index']);

    // Admin Routes
    Route::middleware('role:admin')->group(function () {
        Route::resource('devices', \App\Http\Controllers\DeviceController::class);
    });
});
