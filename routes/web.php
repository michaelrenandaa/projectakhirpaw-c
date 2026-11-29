
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardPemilikController;
use App\Http\Controllers\DashboardPenghuniController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\InformasiKamarController;
use App\Models\PengajuanSewa;
use App\Http\Controllers\PengajuanSurveiController;
use App\Http\Controllers\PengajuanSewaController;
use App\Http\Controllers\PenghuniPengajuanSurveiController;
use App\Http\Controllers\PenghuniPengajuanSewaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\KeluhanController;
use App\Http\Controllers\PenghuniKeluhanController;
use App\Http\Controllers\PenghuniPengumumanController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\ProfilPenghuniController;
use App\Http\Controllers\PenghuniTagihanController;
use App\Http\Controllers\RiwayatPembayaranController;
use App\Http\Controllers\PengaturanAkunPemilikController;

Route::get('/', [BerandaController::class, 'index'])
    ->name('beranda');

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

    Route::get('/dashboard/pemilik', [DashboardPemilikController::class, 'index'])
        ->middleware('role:pemilik_kos')
        ->name('pemilik.dashboard');

    Route::get('/dashboard/penghuni', [DashboardPenghuniController::class, 'index'])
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

        Route::resource('keluhan', KeluhanController::class)
            ->only(['index', 'show', 'update']);

        Route::resource('penghuni', PenghuniController::class)
            ->only(['index', 'show', 'edit', 'update']);

        Route::get('/pengaturan-akun', [PengaturanAkunPemilikController::class, 'edit'])
            ->name('pengaturan-akun');

        Route::put('/pengaturan-akun/profil', [PengaturanAkunPemilikController::class, 'updateProfile'])
            ->name('pengaturan-akun.profil.update');

        Route::put('/pengaturan-akun/password', [PengaturanAkunPemilikController::class, 'updatePassword'])
            ->name('pengaturan-akun.password.update');

    });


Route::middleware(['auth', 'role:penghuni'])->group(function () {


    Route::get('/penghuni/pengajuan-survei', [PenghuniPengajuanSurveiController::class, 'index'])
        ->name('penghuni.survei.index');

    Route::get('/penghuni/pengajuan-survei/create', [PenghuniPengajuanSurveiController::class, 'create'])
        ->name('penghuni.survei.create');

    Route::post('/penghuni/pengajuan-survei', [PenghuniPengajuanSurveiController::class, 'store'])
        ->name('penghuni.survei.store');

    Route::get('/penghuni/pengajuan-survei/{pengajuanSurvei}', [PenghuniPengajuanSurveiController::class, 'show'])
        ->name('penghuni.survei.show');

    Route::get('/penghuni/informasi-kamar', [InformasiKamarController::class, 'index'])
        ->name('penghuni.informasi-kamar');

    Route::get('/penghuni/pengajuan-sewa', [PenghuniPengajuanSewaController::class, 'index'])
        ->name('penghuni.pengajuan-sewa.index');

    Route::get('/penghuni/pengajuan-sewa/create', [PenghuniPengajuanSewaController::class, 'create'])
        ->name('penghuni.pengajuan-sewa.create');

    Route::post('/penghuni/pengajuan-sewa', [PenghuniPengajuanSewaController::class, 'store'])
        ->name('penghuni.pengajuan-sewa.store');

    Route::get('/penghuni/pengajuan-sewa/{pengajuan}', [PenghuniPengajuanSewaController::class, 'show'])
        ->name('penghuni.pengajuan-sewa.show');

    Route::get('/penghuni/keluhan', [PenghuniKeluhanController::class, 'index'])
        ->name('penghuni.keluhan.index');

    Route::get('/penghuni/keluhan/create', [PenghuniKeluhanController::class, 'create'])
        ->name('penghuni.keluhan.create');

    Route::post('/penghuni/keluhan', [PenghuniKeluhanController::class, 'store'])
        ->name('penghuni.keluhan.store');

    Route::get('/penghuni/keluhan/{keluhan}', [PenghuniKeluhanController::class, 'show'])
        ->name('penghuni.keluhan.show');

    Route::get('/penghuni/pengumuman', [PenghuniPengumumanController::class, 'index'])
        ->name('penghuni.pengumuman.index');

    Route::get('/penghuni/pengumuman/{pengumuman}', [PenghuniPengumumanController::class, 'show'])
        ->name('penghuni.pengumuman.show');

    Route::get('/penghuni/profil', [ProfilPenghuniController::class, 'edit'])
        ->name('penghuni.profil');

    Route::put('/penghuni/profil', [ProfilPenghuniController::class, 'update'])
        ->name('penghuni.profil.update');

    Route::get('/penghuni/tagihan', [PenghuniTagihanController::class, 'index'])
        ->name('penghuni.tagihan.index');

    Route::get('/penghuni/tagihan/{tagihan}', [PenghuniTagihanController::class, 'show'])
        ->name('penghuni.tagihan.show');

    Route::post('/penghuni/tagihan/{tagihan}/pembayaran', [PenghuniTagihanController::class, 'store'])
        ->name('penghuni.tagihan.pembayaran.store');

    Route::get('/penghuni/riwayat-pembayaran', [RiwayatPembayaranController::class, 'index'])
        ->name('penghuni.riwayat-pembayaran');

});
