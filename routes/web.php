<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardPemilikController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PengajuanSurveiController;
use App\Http\Controllers\PengajuanSewaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\InformasiKamarController;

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


Route::middleware(['auth', 'role:pemilik_kos'])
    ->prefix('pemilik')
    ->name('pemilik.')
    ->group(function () {

         Route::resource('kamar', KamarController::class);

         Route::resource('fasilitas', FasilitasController::class)
            ->parameters([
                'fasilitas' => 'fasilitas'
            ]);

        Route::get('/pengajuan-survei', [PengajuanSurveiController::class, 'index'])
            ->name('pengajuan-survei.index');

        Route::get('/pengajuan-survei/{pengajuanSurvei}', [PengajuanSurveiController::class, 'show'])
            ->name('pengajuan-survei.show');

        Route::put('/pengajuan-survei/{pengajuanSurvei}', [PengajuanSurveiController::class, 'update'])
            ->name('pengajuan-survei.update');

        Route::get('/pengajuan-sewa', [PengajuanSewaController::class, 'index'])
            ->name('pengajuan-sewa.index');

        Route::get('/pengajuan-sewa/{pengajuanSewa}', [PengajuanSewaController::class, 'show'])
            ->name('pengajuan-sewa.show');

        Route::put('/pengajuan-sewa/{pengajuanSewa}', [PengajuanSewaController::class, 'update'])
            ->name('pengajuan-sewa.update');

        Route::get('/pembayaran', [PembayaranController::class, 'index'])
            ->name('pembayaran.index');

        Route::get('/pembayaran/{pembayaran}', [PembayaranController::class, 'show'])
            ->name('pembayaran.show');

        Route::put('/pembayaran/{pembayaran}', [PembayaranController::class, 'update'])
            ->name('pembayaran.update');

        Route::resource('pengumuman', PengumumanController::class);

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
