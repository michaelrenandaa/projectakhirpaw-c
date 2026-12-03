<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use App\Models\Sewa;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PenghuniKeluhanController extends Controller
{
    public function index(Request $request): View
    {
        $userId = auth()->id();

        $query = Keluhan::with([
            'sewa.pengajuanSewa.kamar',
            'penanggap',
        ])->where('id_user', $userId);

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status_keluhan', $request->status);
        }

        $totalKeluhan = Keluhan::where('id_user', $userId)->count();

        $keluhanMenunggu = Keluhan::where('id_user', $userId)
            ->where('status_keluhan', 'menunggu')
            ->count();

        $keluhanDiproses = Keluhan::where('id_user', $userId)
            ->where('status_keluhan', 'diproses')
            ->count();

        $keluhanSelesai = Keluhan::where('id_user', $userId)
            ->where('status_keluhan', 'selesai')
            ->count();

        $keluhans = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('penghuni.keluhan.index', compact(
            'keluhans',
            'totalKeluhan',
            'keluhanMenunggu',
            'keluhanDiproses',
            'keluhanSelesai'
        ));
    }

    public function create(): View
    {
        return view('penghuni.keluhan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string|max:3000',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:2048',
        ], [
            'judul.required' => 'Judul keluhan wajib diisi.',
            'kategori.required' => 'Kategori keluhan wajib dipilih.',
            'deskripsi.required' => 'Deskripsi keluhan wajib diisi.',
            'lampiran.file' => 'Lampiran harus berupa file yang valid.',
            'lampiran.mimes' => 'Lampiran harus berupa JPG, PNG, WEBP, atau PDF.',
            'lampiran.max' => 'Ukuran lampiran maksimal 2 MB.',
        ]);

        $sewaAktif = Sewa::where('status_sewa', 'aktif')
            ->whereHas('pengajuanSewa', function ($query) {
                $query->where('id_user', auth()->id());
            })
            ->latest('created_at')
            ->first();

        $lampiran = null;

        if ($request->hasFile('lampiran')) {
            $lampiran = $request->file('lampiran')
                ->store('keluhan', 'public');
        }

        Keluhan::create([
            'id_user' => auth()->id(),
            'id_sewa' => $sewaAktif?->id_sewa,
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'deskripsi' => $validated['deskripsi'],
            'lampiran' => $lampiran,
            'status_keluhan' => 'menunggu',
            'tanggapan' => null,
            'ditanggapi_oleh' => null,
            'ditanggapi_pada' => null,
        ]);

        return redirect()
            ->route('penghuni.keluhan.index')
            ->with('success', 'Keluhan berhasil dikirim kepada pemilik kos.');
    }

    public function show(Keluhan $keluhan): View
    {
        abort_unless(
            (int) $keluhan->id_user === (int) auth()->id(),
            404
        );

        $keluhan->load([
            'sewa.pengajuanSewa.kamar',
            'penanggap',
        ]);

        return view('penghuni.keluhan.show', compact(
            'keluhan'
        ));
    }
}