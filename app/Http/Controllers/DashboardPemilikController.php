<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\PengajuanSurvei;
use App\Models\PengajuanSewa;
use Illuminate\View\View;

class DashboardPemilikController extends Controller
{
    public function index(): View
    {
        $totalKamar = Kamar::count();

        $kamarTerisi = Kamar::where(
            'status_kamar',
            'terisi'
        )->count();

        $kamarTersedia = Kamar::where(
            'status_kamar',
            'tersedia'
        )->count();

        $pengajuanSurvei = PengajuanSurvei::where(
            'status_survei',
            'menunggu_konfirmasi'
        )->count();

        $pengajuanSewa = PengajuanSewa::where(
            'status_pengajuan',
            'menunggu_persetujuan'
        )->count();

        $pengajuanMenunggu = $pengajuanSurvei + $pengajuanSewa;

        return view('pemilik.dashboard', compact(
            'totalKamar',
            'kamarTerisi',
            'kamarTersedia',
            'pengajuanMenunggu'
        ));
    }
}

