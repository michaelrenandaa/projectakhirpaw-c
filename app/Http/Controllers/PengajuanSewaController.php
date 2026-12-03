<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSewa;
use App\Models\Sewa;
use App\Models\Tagihan;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PengajuanSewaController extends Controller
{
    public function index(Request $request): View
    {
        $query = PengajuanSewa::with([
            'user',
            'kamar',
            'pemroses',
            'sewa',
        ]);

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->whereHas('user', function ($user) use ($keyword) {
                    $user->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                })->orWhereHas('kamar', function ($kamar) use ($keyword) {
                    $kamar->where('nomor_kamar', 'like', "%{$keyword}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status_pengajuan', $request->status);
        }

        $totalPengajuan = PengajuanSewa::count();

        $pengajuanMenunggu = PengajuanSewa::where(
            'status_pengajuan',
            'menunggu_persetujuan'
        )->count();

        $pengajuanDisetujui = PengajuanSewa::where(
            'status_pengajuan',
            'disetujui'
        )->count();

        $pengajuanDitolak = PengajuanSewa::where(
            'status_pengajuan',
            'ditolak'
        )->count();

        $pengajuanSewas = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('pemilik.pengajuan-sewa.index', compact(
            'pengajuanSewas',
            'totalPengajuan',
            'pengajuanMenunggu',
            'pengajuanDisetujui',
            'pengajuanDitolak'
        ));
    }

    public function show(PengajuanSewa $pengajuanSewa): View
    {
        $pengajuanSewa->load([
            'user',
            'kamar',
            'pemroses',
            'sewa.tagihans.pembayarans',
        ]);

        return view('pemilik.pengajuan-sewa.show', compact(
            'pengajuanSewa'
        ));
    }

    public function update(
        Request $request,
        PengajuanSewa $pengajuanSewa
    ): RedirectResponse {
        $validated = $request->validate([
            'status_pengajuan' => 'required|in:disetujui,ditolak',
            'alasan_penolakan' => 'nullable|required_if:status_pengajuan,ditolak|string|max:1000',
        ], [
            'status_pengajuan.required' => 'Status pengajuan harus dipilih.',
            'alasan_penolakan.required_if' => 'Alasan penolakan wajib diisi.',
        ]);

        if ($pengajuanSewa->status_pengajuan !== 'menunggu_persetujuan') {
            return back()->with(
                'error',
                'Pengajuan sewa ini sudah tidak dapat diproses kembali.'
            );
        }

        try {
            DB::transaction(function () use ($pengajuanSewa, $validated) {

                $pengajuan = PengajuanSewa::whereKey(
                    $pengajuanSewa->getKey()
                )->lockForUpdate()->firstOrFail();

                if ($pengajuan->status_pengajuan !== 'menunggu_persetujuan') {
                    throw new \RuntimeException(
                        'Pengajuan sudah diproses sebelumnya.'
                    );
                }

                if ($validated['status_pengajuan'] === 'ditolak') {
                    $pengajuan->update([
                        'status_pengajuan' => 'ditolak',
                        'alasan_penolakan' => $validated['alasan_penolakan'],
                        'diproses_oleh' => auth()->id(),
                        'diproses_pada' => now(),
                    ]);

                    return;
                }

                $kamar = Kamar::whereKey($pengajuan->id_kamar)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($kamar->status_kamar !== 'tersedia') {
                    throw new \RuntimeException(
                        'Kamar sudah tidak tersedia sehingga pengajuan tidak dapat disetujui.'
                    );
                }

                $kamarSudahDipesan = Sewa::whereIn('status_sewa', [
                    'menunggu_pembayaran',
                    'menunggu_mulai',
                    'aktif',
                ])->whereHas('pengajuanSewa', function ($query) use ($kamar) {
                    $query->where('id_kamar', $kamar->id_kamar);
                })->exists();

                if ($kamarSudahDipesan) {
                    throw new \RuntimeException(
                        'Kamar sudah memiliki pengajuan sewa yang disetujui.'
                    );
                }

                $sewa = Sewa::create([
                    'id_pengajuan_sewa' => $pengajuan->id_pengajuan_sewa,
                    'tanggal_mulai' => $pengajuan->tanggal_mulai,
                    'tanggal_selesai' => $pengajuan->tanggal_selesai_rencana,
                    'durasi_bulan' => $pengajuan->durasi_bulan,
                    'harga_per_bulan' => $pengajuan->harga_per_bulan,
                    'status_sewa' => 'menunggu_pembayaran',
                    'catatan' => null,
                ]);

                do {
                    $kodeTagihan = 'TAG-' . now()->format('YmdHis')
                        . '-' . Str::upper(Str::random(5));
                } while (Tagihan::where('kode_tagihan', $kodeTagihan)->exists());

                Tagihan::create([
                    'id_sewa' => $sewa->id_sewa,
                    'kode_tagihan' => $kodeTagihan,
                    'jenis_tagihan' => 'pembayaran_awal',
                    'periode_mulai' => $pengajuan->tanggal_mulai,
                    'periode_selesai' => $pengajuan->tanggal_selesai_rencana,
                    'tanggal_terbit' => today(),
                    'tanggal_jatuh_tempo' => today()->addDays(3),
                    'jumlah_tagihan' => $pengajuan->estimasi_total,
                    'keterangan' => 'Pembayaran awal sewa kamar '
                        . $kamar->nomor_kamar,
                    'status_tagihan' => 'belum_dibayar',
                ]);

                $pengajuan->update([
                    'status_pengajuan' => 'disetujui',
                    'alasan_penolakan' => null,
                    'diproses_oleh' => auth()->id(),
                    'diproses_pada' => now(),
                ]);
            });

        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('pemilik.pengajuan-sewa.show', $pengajuanSewa)
            ->with('success', $validated['status_pengajuan'] === 'disetujui'
                ? 'Pengajuan sewa berhasil disetujui. Tagihan pembayaran awal telah dibuat.'
                : 'Pengajuan sewa berhasil ditolak.');
    }
}