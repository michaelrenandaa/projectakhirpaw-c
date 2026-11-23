<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\PengajuanSurvei;
use App\Models\PengajuanSewa;
use App\Models\Pembayaran;
use App\Models\Keluhan;
use Illuminate\View\View;

class DashboardPemilikController extends Controller
{
    public function index(): View
    {
        $totalKamar = Kamar::count();

        $kamarTerisi = Kamar::where('status_kamar', 'terisi')->count();

        $kamarTersedia = Kamar::where('status_kamar', 'tersedia')->count();

        $pengajuanSurvei = PengajuanSurvei::where(
            'status_survei',
            'menunggu_konfirmasi'
        )->count();

        $pengajuanSewa = PengajuanSewa::where(
            'status_pengajuan',
            'menunggu_persetujuan'
        )->count();

        $pengajuanMenunggu = $pengajuanSurvei + $pengajuanSewa;

        $surveiTerbaru = PengajuanSurvei::with(['user', 'kamar'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'nama' => $item->user?->name ?? '-',
                    'kamar' => $item->kamar?->nomor_kamar ?? '-',
                    'jenis' => 'Survei',
                    'status' => $item->status_survei,
                    'waktu' => $item->created_at,
                    'url' => route('pemilik.pengajuan-survei.show', $item),
                ];
            });

        $sewaTerbaru = PengajuanSewa::with(['user', 'kamar'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'nama' => $item->user?->name ?? '-',
                    'kamar' => $item->kamar?->nomor_kamar ?? '-',
                    'jenis' => 'Sewa',
                    'status' => $item->status_pengajuan,
                    'waktu' => $item->created_at,
                    'url' => route('pemilik.pengajuan-sewa.show', $item),
                ];
            });

        $pengajuanTerbaru = $surveiTerbaru
            ->concat($sewaTerbaru)
            ->sortByDesc('waktu')
            ->take(5)
            ->values();

        $pembayaranTerbaru = Pembayaran::with([
            'tagihan.sewa.pengajuanSewa.user',
            'tagihan.sewa.pengajuanSewa.kamar',
        ])
            ->latest()
            ->take(5)
            ->get();

        $aktivitasSurvei = PengajuanSurvei::with(['user', 'kamar'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'judul' => 'Pengajuan survei baru',
                    'deskripsi' => ($item->user?->name ?? 'Penghuni')
                        . ' mengajukan survei kamar '
                        . ($item->kamar?->nomor_kamar ?? '-'),
                    'waktu' => $item->created_at,
                ];
            });

        $aktivitasSewa = PengajuanSewa::with(['user', 'kamar'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'judul' => 'Pengajuan sewa baru',
                    'deskripsi' => ($item->user?->name ?? 'Penghuni')
                        . ' mengajukan sewa kamar '
                        . ($item->kamar?->nomor_kamar ?? '-'),
                    'waktu' => $item->created_at,
                ];
            });

        $aktivitasPembayaran = $pembayaranTerbaru->map(function ($item) {
            $nama = $item->tagihan?->sewa?->pengajuanSewa?->user?->name
                ?? 'Penghuni';

            return [
                'judul' => 'Pembayaran dikirim',
                'deskripsi' => $nama
                    . ' mengirim pembayaran sebesar Rp'
                    . number_format((float) $item->jumlah_bayar, 0, ',', '.'),
                'waktu' => $item->created_at,
            ];
        });

        $aktivitasKeluhan = Keluhan::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'judul' => 'Keluhan baru',
                    'deskripsi' => ($item->user?->name ?? 'Penghuni')
                        . ' mengirim keluhan: '
                        . $item->judul,
                    'waktu' => $item->created_at,
                ];
            });

        $aktivitasTerbaru = collect()
            ->concat($aktivitasSurvei)
            ->concat($aktivitasSewa)
            ->concat($aktivitasPembayaran)
            ->concat($aktivitasKeluhan)
            ->sortByDesc('waktu')
            ->take(5)
            ->values();

        return view('pemilik.dashboard', compact(
            'totalKamar',
            'kamarTerisi',
            'kamarTersedia',
            'pengajuanMenunggu',
            'pengajuanTerbaru',
            'pembayaranTerbaru',
            'aktivitasTerbaru'
        ));
    }
}
