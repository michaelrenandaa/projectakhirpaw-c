<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurvei;
use App\Models\PengajuanSewa;
use App\Models\Tagihan;
use App\Models\Sewa;
use App\Models\Kamar;
use App\Models\Keluhan;
use App\Models\Pengumuman;
use Illuminate\View\View;

class DashboardPenghuniController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $jumlahSurveiMenunggu = PengajuanSurvei::where('id_user', $user->id)
            ->where('status_survei', 'menunggu_konfirmasi')
            ->count();

        $jumlahPengajuanSewaMenunggu = PengajuanSewa::where('id_user', $user->id)
            ->where('status_pengajuan', 'menunggu_persetujuan')
            ->count();

        $jumlahTagihanBelumLunas = Tagihan::whereHas(
            'sewa.pengajuanSewa',
            function ($query) use ($user) {
                $query->where('id_user', $user->id);
            }
        )
            ->whereIn('status_tagihan', [
                'belum_dibayar',
                'menunggu_verifikasi',
                'terlambat',
            ])
            ->count();

        $jumlahKeluhanAktif = Keluhan::where('id_user', $user->id)
            ->whereIn('status_keluhan', ['menunggu', 'diproses'])
            ->count();

        $sewaAktif = Sewa::with([
            'pengajuanSewa.kamar',
        ])
            ->whereHas('pengajuanSewa', function ($query) use ($user) {
                $query->where('id_user', $user->id);
            })
            ->where('status_sewa', 'aktif')
            ->latest('created_at')
            ->first();

        $pengajuanSurveiTerbaru = PengajuanSurvei::with('kamar')
            ->where('id_user', $user->id)
            ->latest('created_at')
            ->first();

        $pengajuanSewaTerbaru = PengajuanSewa::with([
            'kamar',
            'sewa',
        ])
            ->where('id_user', $user->id)
            ->latest('created_at')
            ->first();

        $tagihanTerbaru = Tagihan::with([
            'sewa.pengajuanSewa.kamar',
        ])
            ->whereHas('sewa.pengajuanSewa', function ($query) use ($user) {
                $query->where('id_user', $user->id);
            })
            ->latest('created_at')
            ->take(5)
            ->get();

        $keluhanTerbaru = Keluhan::where('id_user', $user->id)
            ->latest('created_at')
            ->take(5)
            ->get();

        $pengumumanTerbaru = Pengumuman::where(
            'status_pengumuman',
            'dipublikasikan'
        )
            ->where(function ($query) {
                $query->whereNull('tanggal_publish')
                    ->orWhere('tanggal_publish', '<=', now());
            })
            ->orderByDesc('is_pinned')
            ->orderByDesc('tanggal_publish')
            ->take(5)
            ->get();

        $jumlahKamarTersedia = Kamar::where(
            'status_kamar',
            'tersedia'
        )->count();

        return view('penghuni.dashboard', compact(
            'jumlahSurveiMenunggu',
            'jumlahPengajuanSewaMenunggu',
            'jumlahTagihanBelumLunas',
            'jumlahKeluhanAktif',
            'sewaAktif',
            'pengajuanSurveiTerbaru',
            'pengajuanSewaTerbaru',
            'tagihanTerbaru',
            'keluhanTerbaru',
            'pengumumanTerbaru',
            'jumlahKamarTersedia'
        ));
    }
}