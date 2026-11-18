<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\PengajuanSewa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenghuniPengajuanSewaController extends Controller
{
    public function index(): View
    {
        $pengajuanSewas = PengajuanSewa::with([
            'kamar',
            'pemroses',
            'sewa',
        ])
            ->where('id_user', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('penghuni.pengajuan-sewa.index', compact(
            'pengajuanSewas'
        ));
    }

    public function create(): View
    {
        $kamars = Kamar::with('fasilitas')
            ->where('status_kamar', 'tersedia')
            ->orderBy('nomor_kamar')
            ->get();

        return view('penghuni.pengajuan-sewa.create', compact(
            'kamars'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_kamar' => 'required|exists:kamars,id_kamar',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'durasi_bulan' => 'required|integer|min:1|max:24',
            'syarat_disetujui' => 'required|accepted',
            'catatan' => 'nullable|string|max:1000',
        ], [
            'id_kamar.required' => 'Silakan pilih kamar yang ingin disewa.',
            'id_kamar.exists' => 'Kamar yang dipilih tidak ditemukan.',
            'tanggal_mulai.required' => 'Tanggal mulai sewa wajib diisi.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai sewa tidak boleh sebelum hari ini.',
            'durasi_bulan.required' => 'Durasi sewa wajib diisi.',
            'durasi_bulan.min' => 'Durasi sewa minimal 1 bulan.',
            'durasi_bulan.max' => 'Durasi sewa maksimal 24 bulan.',
            'syarat_disetujui.accepted' => 'Kamu harus menyetujui syarat dan ketentuan sewa.',
        ]);

        try {
            DB::transaction(function () use ($validated) {

                $kamar = Kamar::whereKey($validated['id_kamar'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($kamar->status_kamar !== 'tersedia') {
                    throw new \RuntimeException(
                        'Kamar sudah tidak tersedia. Silakan pilih kamar lain.'
                    );
                }

                $pengajuanAktif = PengajuanSewa::where('id_user', auth()->id())
                    ->where('id_kamar', $kamar->id_kamar)
                    ->whereIn('status_pengajuan', [
                        'menunggu_persetujuan',
                        'disetujui',
                    ])
                    ->exists();

                if ($pengajuanAktif) {
                    throw new \RuntimeException(
                        'Kamu sudah memiliki pengajuan sewa aktif untuk kamar ini.'
                    );
                }

                $hargaPerBulan = (float) $kamar->harga_per_bulan;
                $durasiBulan = (int) $validated['durasi_bulan'];

                $estimasiTotal = $hargaPerBulan * $durasiBulan;

                $tanggalSelesai = Carbon::parse($validated['tanggal_mulai'])
                    ->addMonthsNoOverflow($durasiBulan)
                    ->subDay()
                    ->toDateString();

                PengajuanSewa::create([
                    'id_user' => auth()->id(),
                    'id_kamar' => $kamar->id_kamar,
                    'tanggal_mulai' => $validated['tanggal_mulai'],
                    'tanggal_selesai_rencana' => $tanggalSelesai,
                    'durasi_bulan' => $durasiBulan,
                    'harga_per_bulan' => $hargaPerBulan,
                    'estimasi_total' => $estimasiTotal,
                    'syarat_disetujui' => true,
                    'syarat_disetujui_pada' => now(),
                    'catatan' => $validated['catatan'] ?? null,
                    'status_pengajuan' => 'menunggu_persetujuan',
                    'alasan_penolakan' => null,
                    'diproses_oleh' => null,
                    'diproses_pada' => null,
                ]);
            });

        } catch (\RuntimeException $exception) {
            return back()
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('penghuni.pengajuan-sewa.index')
            ->with(
                'success',
                'Pengajuan sewa berhasil dikirim kepada pemilik kos.'
            );
    }

    public function show(PengajuanSewa $pengajuanSewa): View
    {
        
        abort_unless(
            (int) $pengajuanSewa->id_user === (int) auth()->id(),
            404
        );

        $pengajuanSewa->load([
            'kamar.fasilitas',
            'pemroses',
            'sewa.tagihans',
        ]);

        return view('penghuni.pengajuan-sewa.show', compact(
            'pengajuanSewa'
        ));
    }
}