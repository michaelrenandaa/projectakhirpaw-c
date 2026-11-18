<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurvei;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PengajuanSurveiController extends Controller
{
    public function index(Request $request): View
    {
        $query = PengajuanSurvei::with([
            'user',
            'kamar',
            'pemroses',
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
            $query->where('status_survei', $request->status);
        }

        $totalSurvei = PengajuanSurvei::count();

        $surveiMenunggu = PengajuanSurvei::where(
            'status_survei',
            'menunggu_konfirmasi'
        )->count();

        $surveiDisetujui = PengajuanSurvei::where(
            'status_survei',
            'disetujui'
        )->count();

        $surveiSelesai = PengajuanSurvei::where(
            'status_survei',
            'selesai'
        )->count();

        $pengajuanSurveis = $query
            ->orderByDesc('tanggal_survei')
            ->orderByDesc('waktu_survei')
            ->paginate(10)
            ->withQueryString();

        return view('pemilik.pengajuan-survei.index', compact(
            'pengajuanSurveis',
            'totalSurvei',
            'surveiMenunggu',
            'surveiDisetujui',
            'surveiSelesai'
        ));
    }

    public function show(PengajuanSurvei $pengajuanSurvei): View
    {
        $pengajuanSurvei->load([
            'user',
            'kamar',
            'pemroses',
        ]);

        return view('pemilik.pengajuan-survei.show', compact(
            'pengajuanSurvei'
        ));
    }

    public function update(
        Request $request,
        PengajuanSurvei $pengajuanSurvei
    ): RedirectResponse {
        $request->validate([
            'status_survei' => 'required|in:disetujui,ditolak,selesai',
            'alasan_penolakan' => 'nullable|required_if:status_survei,ditolak|string|max:1000',
        ], [
            'status_survei.required' => 'Status survei harus dipilih.',
            'alasan_penolakan.required_if' => 'Alasan penolakan wajib diisi.',
        ]);

        if (
            in_array($pengajuanSurvei->status_survei, [
                'ditolak',
                'selesai',
                'dibatalkan',
            ])
        ) {
            return back()->with(
                'error',
                'Pengajuan survei ini sudah tidak dapat diproses.'
            );
        }

        if (
            $pengajuanSurvei->status_survei === 'menunggu_konfirmasi' &&
            $request->status_survei === 'selesai'
        ) {
            return back()->with(
                'error',
                'Survei harus disetujui terlebih dahulu.'
            );
        }

        if (
            $pengajuanSurvei->status_survei === 'disetujui' &&
            $request->status_survei !== 'selesai'
        ) {
            return back()->with(
                'error',
                'Pengajuan yang sudah disetujui hanya dapat ditandai selesai.'
            );
        }

        $pengajuanSurvei->update([
            'status_survei' => $request->status_survei,
            'alasan_penolakan' => $request->status_survei === 'ditolak'
                ? $request->alasan_penolakan
                : null,
            'diproses_oleh' => auth()->id(),
            'diproses_pada' => now(),
        ]);

        return redirect()
            ->route('pemilik.pengajuan-survei.show', $pengajuanSurvei)
            ->with('success', 'Status pengajuan survei berhasil diperbarui.');
    }
}
