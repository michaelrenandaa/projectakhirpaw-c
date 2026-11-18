<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardPemilikController;
use App\Http\Controllers\KamarController;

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

    Route::get('/dashboard/pemilik', [
        DashboardPemilikController::class,
        'index'
    ])
        ->middleware('role:pemilik_kos')
        ->name('pemilik.dashboard');

    Route::get('/dashboard/penghuni', function () {
        return 'Dashboard Penghuni';
    })
        ->middleware('role:penghuni')
        ->name('penghuni.dashboard');

});


Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $role = auth()->user()->role?->nama_role;

    if ($role === 'pemilik_kos') {
        return redirect()->route('pemilik.dashboard');
    }

    if ($role === 'penghuni') {
        return redirect()->route('penghuni.dashboard');
    }

    abort(403, 'Role pengguna tidak dikenali.');
});

Route::middleware(['auth', 'role:pemilik_kos'])
    ->prefix('pemilik')
    ->name('pemilik.')
    ->group(function () {

        Route::resource('kamar', KamarController::class);

    });