<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\Sewa;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pembayaran::with([
            'tagihan.sewa.pengajuanSewa.user',
            'tagihan.sewa.pengajuanSewa.kamar',
            'pemverifikasi',
        ]);

        // Pencarian pembayaran, penghuni, dan kamar
        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('kode_pembayaran', 'like', "%{$keyword}%")
                    ->orWhereHas('tagihan', function ($tagihan) use ($keyword) {
                        $tagihan->where('kode_tagihan', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas(
                        'tagihan.sewa.pengajuanSewa.user',
                        function ($user) use ($keyword) {
                            $user->where('name', 'like', "%{$keyword}%");
                        }
                    )
                    ->orWhereHas(
                        'tagihan.sewa.pengajuanSewa.kamar',
                        function ($kamar) use ($keyword) {
                            $kamar->where('nomor_kamar', 'like', "%{$keyword}%");
                        }
                    );
            });
        }

        // Filter status pembayaran
        if ($request->filled('status')) {
            $query->where('status_pembayaran', $request->status);
        }

        // Filter metode pembayaran
        if ($request->filled('metode')) {
            $query->where('metode_pembayaran', $request->metode);
        }

        $totalPembayaran = Pembayaran::count();

        $pembayaranMenunggu = Pembayaran::where(
            'status_pembayaran',
            'menunggu_verifikasi'
        )->count();

        $pembayaranBerhasil = Pembayaran::where(
            'status_pembayaran',
            'berhasil'
        )->count();

        $pembayaranDitolak = Pembayaran::where(
            'status_pembayaran',
            'ditolak'
        )->count();

        $pembayarans = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('pemilik.pembayaran.index', compact(
            'pembayarans',
            'totalPembayaran',
            'pembayaranMenunggu',
            'pembayaranBerhasil',
            'pembayaranDitolak'
        ));
    }

    public function show(Pembayaran $pembayaran): View
    {
        $pembayaran->load([
            'tagihan.sewa.pengajuanSewa.user',
            'tagihan.sewa.pengajuanSewa.kamar',
            'pemverifikasi',
        ]);

        return view('pemilik.pembayaran.show', compact(
            'pembayaran'
        ));
    }

    public function update(
        Request $request,
        Pembayaran $pembayaran
    ): RedirectResponse {
        $validated = $request->validate([
            'status_pembayaran' => 'required|in:berhasil,ditolak',
            'alasan_penolakan' => 'nullable|required_if:status_pembayaran,ditolak|string|max:1000',
        ], [
            'status_pembayaran.required' => 'Status pembayaran harus dipilih.',
            'alasan_penolakan.required_if' => 'Alasan penolakan wajib diisi.',
        ]);

        if ($pembayaran->status_pembayaran !== 'menunggu_verifikasi') {
            return back()->with(
                'error',
                'Pembayaran ini sudah diverifikasi sebelumnya.'
            );
        }

        try {
            DB::transaction(function () use ($pembayaran, $validated) {

                // Kunci pembayaran agar tidak diproses bersamaan.
                $pembayaran = Pembayaran::whereKey($pembayaran->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($pembayaran->status_pembayaran !== 'menunggu_verifikasi') {
                    throw new \RuntimeException(
                        'Pembayaran sudah diproses sebelumnya.'
                    );
                }

                // Kunci tagihan agar perhitungan pembayaran tetap konsisten.
                $tagihan = Tagihan::whereKey($pembayaran->id_tagihan)
                    ->lockForUpdate()
                    ->firstOrFail();

                $pembayaran->update([
                    'status_pembayaran' => $validated['status_pembayaran'],
                    'alasan_penolakan' => $validated['status_pembayaran'] === 'ditolak'
                        ? $validated['alasan_penolakan']
                        : null,
                    'diverifikasi_oleh' => auth()->id(),
                    'diverifikasi_pada' => now(),
                ]);

                // Jika pembayaran diterima, hitung total pembayaran berhasil.
                $totalTerbayar = $tagihan->pembayarans()
                    ->where('status_pembayaran', 'berhasil')
                    ->sum('jumlah_bayar');

                if ($validated['status_pembayaran'] === 'berhasil') {

                    // Tagihan menjadi lunas jika total pembayaran mencukupi.
                    if ($totalTerbayar >= $tagihan->jumlah_tagihan) {

                        $tagihan->update([
                            'status_tagihan' => 'lunas',
                        ]);

                        $sewa = Sewa::whereKey($tagihan->id_sewa)
                            ->lockForUpdate()
                            ->firstOrFail();

                        if ($sewa->status_sewa === 'menunggu_pembayaran') {

                            $sewa->update([
                                'status_sewa' => 'menunggu_mulai',
                            ]);

                            // Kamar berubah menjadi terisi setelah tagihan lunas.
                            $pengajuanSewa = $sewa->pengajuanSewa()->first();

                            if ($pengajuanSewa) {
                                $kamar = Kamar::whereKey($pengajuanSewa->id_kamar)
                                    ->lockForUpdate()
                                    ->first();

                                if ($kamar && $kamar->status_kamar === 'tersedia') {
                                    $kamar->update([
                                        'status_kamar' => 'terisi',
                                    ]);
                                }
                            }
                        }
                    } else {
                        // Pembayaran diterima tetapi belum mencukupi tagihan.
                        $adaPembayaranMenunggu = $tagihan->pembayarans()
                            ->where('status_pembayaran', 'menunggu_verifikasi')
                            ->exists();

                        $tagihan->update([
                            'status_tagihan' => $adaPembayaranMenunggu
                                ? 'menunggu_verifikasi'
                                : ($tagihan->tanggal_jatuh_tempo < today()
                                    ? 'terlambat'
                                    : 'belum_dibayar'),
                        ]);
                    }

                } else {
                    // Pembayaran ditolak, tagihan tetap harus dibayar.
                    if ($tagihan->status_tagihan !== 'lunas') {
                        $adaPembayaranMenunggu = $tagihan->pembayarans()
                            ->where('status_pembayaran', 'menunggu_verifikasi')
                            ->exists();

                        $tagihan->update([
                            'status_tagihan' => $adaPembayaranMenunggu
                                ? 'menunggu_verifikasi'
                                : ($totalTerbayar >= $tagihan->jumlah_tagihan
                                    ? 'lunas'
                                    : ($tagihan->tanggal_jatuh_tempo < today()
                                        ? 'terlambat'
                                        : 'belum_dibayar')),
                        ]);
                    }
                }
            });

        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('pemilik.pembayaran.show', $pembayaran)
            ->with(
                'success',
                $validated['status_pembayaran'] === 'berhasil'
                ? 'Pembayaran berhasil diverifikasi.'
                : 'Pembayaran berhasil ditolak.'
            );
    }
}