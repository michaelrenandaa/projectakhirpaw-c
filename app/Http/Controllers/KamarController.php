<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Fasilitas;
use App\Models\PengajuanSurvei;
use App\Models\PengajuanSewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class KamarController extends Controller
{
    public function index(Request $request): View
    {
        $query = Kamar::withCount('fasilitas')
            ->orderBy('nomor_kamar');

        if ($request->filled('q')) {
            $query->where(
                'nomor_kamar',
                'like',
                '%' . $request->q . '%'
            );
        }

        if (
            in_array($request->status, [
                'tersedia',
                'terisi',
                'perbaikan'
            ], true)
        ) {
            $query->where('status_kamar', $request->status);
        }

        $kamars = $query->paginate(10)->withQueryString();

        return view('pemilik.kamar.index', compact('kamars'));
    }


    public function create(): View
    {
        $fasilitas = Fasilitas::where(
            'status_fasilitas',
            'aktif'
        )
            ->orderBy('nama_fasilitas')
            ->get();

        return view('pemilik.kamar.create', compact('fasilitas'));
    }


    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_kamar' => [
                'required',
                'string',
                'max:20',
                Rule::unique('kamars', 'nomor_kamar'),
            ],

            'harga_per_bulan' => [
                'required',
                'numeric',
                'min:1',
            ],

            'luas_kamar' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'deskripsi' => [
                'nullable',
                'string',
            ],

            'status_kamar' => [
                'required',
                Rule::in(['tersedia', 'perbaikan']),
            ],

            'foto_kamar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'fasilitas' => [
                'nullable',
                'array',
            ],

            'fasilitas.*' => [
                'integer',
                'exists:fasilitas,id_fasilitas',
            ],
        ]);

        $fasilitasIds = $validated['fasilitas'] ?? [];
        $foto = $validated['foto_kamar'] ?? null;

        unset(
            $validated['fasilitas'],
            $validated['foto_kamar']
        );

        $kamar = Kamar::create($validated);

        if ($foto) {
            $kamar->foto_kamar = $foto->store(
                'kamar',
                'public'
            );

            $kamar->save();
        }

        $kamar->fasilitas()->sync($fasilitasIds);

        return redirect()
            ->route('pemilik.kamar.index')
            ->with('success', 'Kamar berhasil ditambahkan.');
    }


    public function show(Kamar $kamar): View
    {
        $kamar->load('fasilitas');

        return view('pemilik.kamar.show', compact('kamar'));
    }


    public function edit(Kamar $kamar): View
    {
        $fasilitas = Fasilitas::where(
            'status_fasilitas',
            'aktif'
        )
            ->orderBy('nama_fasilitas')
            ->get();

        $kamar->load('fasilitas');

        return view(
            'pemilik.kamar.edit',
            compact('kamar', 'fasilitas')
        );
    }


    public function update(
        Request $request,
        Kamar $kamar
    ): RedirectResponse {

        $validated = $request->validate([
            'nomor_kamar' => [
                'required',
                'string',
                'max:20',
                Rule::unique('kamars', 'nomor_kamar')
                    ->ignore($kamar->id_kamar, 'id_kamar'),
            ],

            'harga_per_bulan' => [
                'required',
                'numeric',
                'min:1',
            ],

            'luas_kamar' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'deskripsi' => [
                'nullable',
                'string',
            ],

            'status_kamar' => [
                'nullable',
                Rule::in(['tersedia', 'perbaikan']),
            ],

            'foto_kamar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'fasilitas' => [
                'nullable',
                'array',
            ],

            'fasilitas.*' => [
                'integer',
                'exists:fasilitas,id_fasilitas',
            ],
        ]);

        $fasilitasIds = $validated['fasilitas'] ?? [];
        $foto = $validated['foto_kamar'] ?? null;

        unset(
            $validated['fasilitas'],
            $validated['foto_kamar']
        );

        if ($kamar->status_kamar === 'terisi') {
            $validated['status_kamar'] = 'terisi';
        }

        $kamar->update($validated);

        if ($foto) {

            if ($kamar->foto_kamar) {
                Storage::disk('public')->delete(
                    $kamar->foto_kamar
                );
            }

            $kamar->foto_kamar = $foto->store(
                'kamar',
                'public'
            );

            $kamar->save();
        }

        $kamar->fasilitas()->sync($fasilitasIds);

        return redirect()
            ->route('pemilik.kamar.show', $kamar->id_kamar)
            ->with('success', 'Data kamar berhasil diperbarui.');
    }


    public function destroy(Kamar $kamar): RedirectResponse
    {
        $memilikiSurvei = PengajuanSurvei::where(
            'id_kamar',
            $kamar->id_kamar
        )->exists();

        $memilikiPengajuanSewa = PengajuanSewa::where(
            'id_kamar',
            $kamar->id_kamar
        )->exists();

        if (
            $memilikiSurvei ||
            $memilikiPengajuanSewa ||
            $kamar->status_kamar === 'terisi'
        ) {
            return back()->with(
                'error',
                'Kamar tidak dapat dihapus karena masih memiliki riwayat pengajuan atau penyewaan.'
            );
        }

        $kamar->fasilitas()->detach();

        if ($kamar->foto_kamar) {
            Storage::disk('public')->delete(
                $kamar->foto_kamar
            );
        }

        $kamar->delete();

        return redirect()
            ->route('pemilik.kamar.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }
}
