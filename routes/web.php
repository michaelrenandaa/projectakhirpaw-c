<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard/pemilik', function () {
        return 'Dashboard Pemilik Kos';
    })
        ->middleware('role:pemilik_kos')
        ->name('pemilik.dashboard');

    Route::get('/dashboard/penghuni', function () {
        return 'Dashboard Penghuni';
    })
        ->middleware('role:penghuni')
        ->name('penghuni.dashboard');

});

Route::get('/', function () {
    return redirect()->route('login');
});
