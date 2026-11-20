<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KeluhanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Keluhan::with([
            'user',
            'sewa.pengajuanSewa.kamar',
            'penanggap',
        ]);

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%")
                    ->orWhereHas('user', function ($user) use ($keyword) {
                        $user->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas(
                        'sewa.pengajuanSewa.kamar',
                        function ($kamar) use ($keyword) {
                            $kamar->where(
                                'nomor_kamar',
                                'like',
                                "%{$keyword}%"
                            );
                        }
                    );
            });
        }

        if ($request->filled('status')) {
            $query->where('status_keluhan', $request->status);
        }

        $totalKeluhan = Keluhan::count();

        $keluhanMenunggu = Keluhan::where(
            'status_keluhan',
            'menunggu'
        )->count();

        $keluhanDiproses = Keluhan::where(
            'status_keluhan',
            'diproses'
        )->count();

        $keluhanSelesai = Keluhan::where(
            'status_keluhan',
            'selesai'
        )->count();

        $keluhans = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('pemilik.keluhan.index', compact(
            'keluhans',
            'totalKeluhan',
            'keluhanMenunggu',
            'keluhanDiproses',
            'keluhanSelesai'
        ));
    }

    public function show(Keluhan $keluhan): View
    {
        $keluhan->load([
            'user',
            'sewa.pengajuanSewa.kamar',
            'penanggap',
        ]);

        return view('pemilik.keluhan.show', compact(
            'keluhan'
        ));
    }

    public function update(
        Request $request,
        Keluhan $keluhan
    ): RedirectResponse {
        $validated = $request->validate([
            'status_keluhan' => 'required|in:diproses,selesai',
            'tanggapan' => 'nullable|required_if:status_keluhan,selesai|string|max:2000',
        ], [
            'status_keluhan.required' => 'Status keluhan harus dipilih.',
            'tanggapan.required_if' => 'Tanggapan wajib diisi sebelum keluhan diselesaikan.',
        ]);

        if ($keluhan->status_keluhan === 'selesai') {
            return back()->with(
                'error',
                'Keluhan ini sudah selesai dan tidak dapat diproses kembali.'
            );
        }

        $adaTanggapan = !empty($validated['tanggapan']);

        $keluhan->update([
            'status_keluhan' => $validated['status_keluhan'],
            'tanggapan' => $validated['tanggapan'] ?? null,
            'ditanggapi_oleh' => $adaTanggapan ? auth()->id() : null,
            'ditanggapi_pada' => $adaTanggapan ? now() : null,
        ]);

        return redirect()
            ->route('pemilik.keluhan.show', $keluhan)
            ->with(
                'success',
                $validated['status_keluhan'] === 'selesai'
                ? 'Keluhan berhasil diselesaikan.'
                : 'Status keluhan berhasil diperbarui.'
            );
    }
}