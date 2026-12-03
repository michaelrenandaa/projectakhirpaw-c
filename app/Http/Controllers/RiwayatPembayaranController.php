<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatPembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $userId = auth()->id();

        $baseQuery = Pembayaran::with([
            'tagihan.sewa.pengajuanSewa.kamar',
        ])->whereHas('tagihan.sewa.pengajuanSewa', function ($query) use ($userId) {
            $query->where('id_user', $userId);
        });

        $totalTransaksi = (clone $baseQuery)->count();

        $transaksiBerhasil = (clone $baseQuery)
            ->where('status_pembayaran', 'berhasil')
            ->count();

        $transaksiMenunggu = (clone $baseQuery)
            ->where('status_pembayaran', 'menunggu_verifikasi')
            ->count();

        $transaksiDitolak = (clone $baseQuery)
            ->where('status_pembayaran', 'ditolak')
            ->count();

        $totalPembayaranBerhasil = (clone $baseQuery)
            ->where('status_pembayaran', 'berhasil')
            ->sum('jumlah_bayar');

        $query = clone $baseQuery;

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('kode_pembayaran', 'like', "%{$keyword}%")
                    ->orWhereHas('tagihan', function ($tagihan) use ($keyword) {
                        $tagihan->where(
                            'kode_tagihan',
                            'like',
                            "%{$keyword}%"
                        );
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status_pembayaran', $request->status);
        }

        if ($request->filled('metode')) {
            $query->where('metode_pembayaran', $request->metode);
        }

        $riwayatPembayaran = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('penghuni.riwayat-pembayaran', compact(
            'riwayatPembayaran',
            'totalTransaksi',
            'transaksiBerhasil',
            'transaksiMenunggu',
            'transaksiDitolak',
            'totalPembayaranBerhasil'
        ));
    }
}