<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

// Rute Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Rute Dashboard (Hanya bisa diakses jika sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
});
