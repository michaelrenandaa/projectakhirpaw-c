<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PenghuniTagihanController extends Controller
{
    private function pastikanMilikPenghuni(Tagihan $tagihan): void
    {
        $tagihan->loadMissing('sewa.pengajuanSewa');

        $idPenghuni = $tagihan->sewa?->pengajuanSewa?->id_user;

        abort_unless(
            $idPenghuni && (int) $idPenghuni === (int) auth()->id(),
            404
        );
    }

    public function index(): View
    {
        $userId = auth()->id();

        $query = Tagihan::with([
            'sewa.pengajuanSewa.kamar',
            'pembayarans',
        ])->whereHas('sewa.pengajuanSewa', function ($query) use ($userId) {
            $query->where('id_user', $userId);
        });

        $totalTagihan = (clone $query)->count();

        $tagihanBelumLunas = (clone $query)
            ->whereIn('status_tagihan', [
                'belum_dibayar',
                'menunggu_verifikasi',
                'terlambat',
            ])->count();

        $tagihanLunas = (clone $query)
            ->where('status_tagihan', 'lunas')
            ->count();

        $pembayaranMenunggu = (clone $query)
            ->whereHas('pembayarans', function ($payment) {
                $payment->where('status_pembayaran', 'menunggu_verifikasi');
            })->count();

        $tagihans = $query
            ->orderByDesc('tanggal_terbit')
            ->paginate(10);

        return view('penghuni.tagihan.index', compact(
            'tagihans',
            'totalTagihan',
            'tagihanBelumLunas',
            'tagihanLunas',
            'pembayaranMenunggu'
        ));
    }

    public function show(Tagihan $tagihan): View
    {
        $this->pastikanMilikPenghuni($tagihan);

        $tagihan->load([
            'sewa.pengajuanSewa.kamar',
            'pembayarans.pemverifikasi',
        ]);

        $totalTerbayar = $tagihan->pembayarans
            ->where('status_pembayaran', 'berhasil')
            ->sum('jumlah_bayar');

        $totalMenunggu = $tagihan->pembayarans
            ->where('status_pembayaran', 'menunggu_verifikasi')
            ->sum('jumlah_bayar');

        $sisaTagihan = max(
            0,
            (float) $tagihan->jumlah_tagihan
            - (float) $totalTerbayar
            - (float) $totalMenunggu
        );

        return view('penghuni.tagihan.show', compact(
            'tagihan',
            'totalTerbayar',
            'totalMenunggu',
            'sisaTagihan'
        ));
    }

    public function store(
        Request $request,
        Tagihan $tagihan
    ): RedirectResponse {
        $this->pastikanMilikPenghuni($tagihan);

        $validated = $request->validate([
            'jumlah_bayar' => 'required|numeric|min:1',
            'metode_pembayaran' => 'required|in:transfer_bank,tunai',
            'bukti_pembayaran' => 'nullable|required_if:metode_pembayaran,transfer_bank|image|mimes:jpg,jpeg,png,webp|max:2048',
            'catatan' => 'nullable|string|max:1000',
        ], [
            'jumlah_bayar.required' => 'Jumlah pembayaran wajib diisi.',
            'jumlah_bayar.min' => 'Jumlah pembayaran minimal Rp1.',
            'metode_pembayaran.required' => 'Metode pembayaran harus dipilih.',
            'bukti_pembayaran.required_if' => 'Bukti transfer wajib diunggah.',
            'bukti_pembayaran.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti_pembayaran.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        if (
            !in_array($tagihan->status_tagihan, [
                'belum_dibayar',
                'menunggu_verifikasi',
                'terlambat',
            ])
        ) {
            return back()->with(
                'error',
                'Tagihan ini tidak dapat menerima pembayaran lagi.'
            );
        }

        $pathBukti = $request->file('bukti_pembayaran')
            ? $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public')
            : null;

        try {
            DB::transaction(function () use ($tagihan, $validated, $pathBukti) {
                $tagihanTerkunci = Tagihan::whereKey($tagihan->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->pastikanMilikPenghuni($tagihanTerkunci);

                if (
                    !in_array($tagihanTerkunci->status_tagihan, [
                        'belum_dibayar',
                        'menunggu_verifikasi',
                        'terlambat',
                    ])
                ) {
                    throw new \RuntimeException(
                        'Tagihan ini sudah tidak dapat menerima pembayaran.'
                    );
                }

                $totalTerbayar = $tagihanTerkunci->pembayarans()
                    ->where('status_pembayaran', 'berhasil')
                    ->sum('jumlah_bayar');

                $totalMenunggu = $tagihanTerkunci->pembayarans()
                    ->where('status_pembayaran', 'menunggu_verifikasi')
                    ->sum('jumlah_bayar');

                $sisaTagihan = max(
                    0,
                    (float) $tagihanTerkunci->jumlah_tagihan
                    - (float) $totalTerbayar
                    - (float) $totalMenunggu
                );

                if ((float) $validated['jumlah_bayar'] > $sisaTagihan) {
                    throw new \RuntimeException(
                        'Jumlah pembayaran melebihi sisa tagihan yang tersedia.'
                    );
                }

                do {
                    $kodePembayaran = 'PAY-' . now()->format('YmdHis')
                        . '-' . Str::upper(Str::random(5));
                } while (
                    \App\Models\Pembayaran::where(
                        'kode_pembayaran',
                        $kodePembayaran
                    )->exists()
                );

                $tagihanTerkunci->pembayarans()->create([
                    'kode_pembayaran' => $kodePembayaran,
                    'jumlah_bayar' => $validated['jumlah_bayar'],
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                    'bukti_pembayaran' => $pathBukti,
                    'status_pembayaran' => 'menunggu_verifikasi',
                    'catatan' => $validated['catatan'] ?? null,
                    'dibayar_pada' => now(),
                ]);

                $tagihanTerkunci->update([
                    'status_tagihan' => 'menunggu_verifikasi',
                ]);
            });

        } catch (\Throwable $exception) {
            if ($pathBukti) {
                Storage::disk('public')->delete($pathBukti);
            }

            if ($exception instanceof \RuntimeException) {
                return back()
                    ->withInput()
                    ->with('error', $exception->getMessage());
            }

            throw $exception;
        }

        return redirect()
            ->route('penghuni.tagihan.show', $tagihan)
            ->with(
                'success',
                'Pembayaran berhasil dikirim dan sedang menunggu verifikasi pemilik kos.'
            );
    }
}