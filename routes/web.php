<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;

// Rutas para usuarios no autenticados
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    // Verificación de segundo factor
    Route::get('/verify-otp', [AuthController::class, 'showOtp'])
        ->name('otp.form');

    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])
        ->middleware('throttle:5,1')
        ->name('otp.verify');
});

// Rutas protegidas

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::post('/sales/{sale}/ticket', [TicketController::class, 'generate'])
        ->name('tickets.generate');

    Route::get('/tickets/{ticket}/download', [TicketController::class, 'download'])
        ->name('tickets.download');
});