<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\PengajuanSurvei;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenghuniPengajuanSurveiController extends Controller
{
    public function index(): View
    {
        $pengajuanSurveis = PengajuanSurvei::with([
            'kamar',
            'pemroses',
        ])
            ->where('id_user', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('penghuni.survei.index', compact(
            'pengajuanSurveis'
        ));
    }

    public function create(): View
    {
        $kamars = Kamar::with('fasilitas')
            ->where('status_kamar', 'tersedia')
            ->orderBy('nomor_kamar')
            ->get();

        return view('penghuni.survei.create', compact('kamars'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_kamar' => 'required|exists:kamars,id_kamar',
            'tanggal_survei' => 'required|date|after_or_equal:today',
            'waktu_survei' => 'required|date_format:H:i',
            'catatan' => 'nullable|string|max:1000',
        ], [
            'id_kamar.required' => 'Silakan pilih kamar yang ingin disurvei.',
            'id_kamar.exists' => 'Kamar yang dipilih tidak ditemukan.',
            'tanggal_survei.required' => 'Tanggal survei wajib diisi.',
            'tanggal_survei.after_or_equal' => 'Tanggal survei tidak boleh sebelum hari ini.',
            'waktu_survei.required' => 'Waktu survei wajib diisi.',
        ]);

        try {
            DB::transaction(function () use ($validated) {

                $kamar = Kamar::whereKey($validated['id_kamar'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($kamar->status_kamar !== 'tersedia') {
                    throw new \RuntimeException(
                        'Kamar tersebut sudah tidak tersedia.'
                    );
                }

                $pengajuanAktif = PengajuanSurvei::where('id_user', auth()->id())
                    ->where('id_kamar', $kamar->id_kamar)
                    ->whereIn('status_survei', [
                        'menunggu_konfirmasi',
                        'disetujui',
                    ])
                    ->exists();

                if ($pengajuanAktif) {
                    throw new \RuntimeException(
                        'Kamu masih memiliki pengajuan survei aktif untuk kamar ini.'
                    );
                }

                PengajuanSurvei::create([
                    'id_user' => auth()->id(),
                    'id_kamar' => $kamar->id_kamar,
                    'tanggal_survei' => $validated['tanggal_survei'],
                    'waktu_survei' => $validated['waktu_survei'],
                    'catatan' => $validated['catatan'] ?? null,
                    'status_survei' => 'menunggu_konfirmasi',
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
            ->route('penghuni.survei.index')
            ->with('success', 'Pengajuan survei berhasil dikirim kepada pemilik kos.');
    }

    public function show(PengajuanSurvei $pengajuanSurvei): View
    {
        abort_unless(
            (int) $pengajuanSurvei->id_user === (int) auth()->id(),
            404
        );

        $pengajuanSurvei->load([
            'kamar.fasilitas',
            'pemroses',
        ]);

        return view('penghuni.survei.show', compact(
            'pengajuanSurvei'
        ));
    }
}