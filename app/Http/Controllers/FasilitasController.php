<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FasilitasController extends Controller
{
    public function index(Request $request): View
    {
        $query = Fasilitas::withCount('kamars')
            ->orderBy('nama_fasilitas');

        if ($request->filled('q')) {
            $query->where(
                'nama_fasilitas',
                'like',
                '%' . $request->q . '%'
            );
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if (
            in_array($request->status, [
                'aktif',
                'tidak_aktif'
            ], true)
        ) {
            $query->where('status_fasilitas', $request->status);
        }

        $fasilitasList = $query->paginate(10)->withQueryString();

        $totalFasilitas = Fasilitas::count();

        $fasilitasAktif = Fasilitas::where(
            'status_fasilitas',
            'aktif'
        )->count();

        $fasilitasTidakAktif = Fasilitas::where(
            'status_fasilitas',
            'tidak_aktif'
        )->count();

        return view(
            'pemilik.fasilitas.index',
            compact(
                'fasilitasList',
                'totalFasilitas',
                'fasilitasAktif',
                'fasilitasTidakAktif'
            )
        );
    }


    public function create(): View
    {
        return view('pemilik.fasilitas.create');
    }


    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_fasilitas' => [
                'required',
                'string',
                'max:100',
                Rule::unique('fasilitas', 'nama_fasilitas'),
            ],

            'kategori' => [
                'required',
                'string',
                'max:50',
            ],

            'deskripsi' => [
                'nullable',
                'string',
            ],

            'ikon' => [
                'nullable',
                'string',
                'max:100',
            ],

            'foto_fasilitas' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'status_fasilitas' => [
                'required',
                Rule::in(['aktif', 'tidak_aktif']),
            ],
        ]);

        $foto = $validated['foto_fasilitas'] ?? null;
        unset($validated['foto_fasilitas']);

        $fasilitas = Fasilitas::create($validated);

        if ($foto) {
            $fasilitas->foto_fasilitas = $foto->store(
                'fasilitas',
                'public'
            );

            $fasilitas->save();
        }

        return redirect()
            ->route('pemilik.fasilitas.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }


    public function show(Fasilitas $fasilitas): View
    {
        $fasilitas->load('kamars');

        return view(
            'pemilik.fasilitas.show',
            compact('fasilitas')
        );
    }


    public function edit(Fasilitas $fasilitas): View
    {
        return view(
            'pemilik.fasilitas.edit',
            compact('fasilitas')
        );
    }


    public function update(
        Request $request,
        Fasilitas $fasilitas
    ): RedirectResponse {

        $validated = $request->validate([
            'nama_fasilitas' => [
                'required',
                'string',
                'max:100',
                Rule::unique('fasilitas', 'nama_fasilitas')
                    ->ignore($fasilitas->id_fasilitas, 'id_fasilitas'),
            ],

            'kategori' => [
                'required',
                'string',
                'max:50',
            ],

            'deskripsi' => [
                'nullable',
                'string',
            ],

            'ikon' => [
                'nullable',
                'string',
                'max:100',
            ],

            'foto_fasilitas' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'status_fasilitas' => [
                'required',
                Rule::in(['aktif', 'tidak_aktif']),
            ],
        ]);

        $foto = $validated['foto_fasilitas'] ?? null;
        unset($validated['foto_fasilitas']);

        $fasilitas->update($validated);

        if ($foto) {

            if ($fasilitas->foto_fasilitas) {
                Storage::disk('public')->delete(
                    $fasilitas->foto_fasilitas
                );
            }

            $fasilitas->foto_fasilitas = $foto->store(
                'fasilitas',
                'public'
            );

            $fasilitas->save();
        }

        return redirect()
            ->route('pemilik.fasilitas.show', $fasilitas->id_fasilitas)
            ->with('success', 'Data fasilitas berhasil diperbarui.');
    }


    public function destroy(Fasilitas $fasilitas): RedirectResponse
    {
        $masihDigunakan = $fasilitas->kamars()->exists();

        if ($masihDigunakan) {
            return back()->with(
                'error',
                'Fasilitas tidak dapat dihapus karena masih digunakan oleh kamar. Nonaktifkan fasilitas atau lepaskan dari kamar terlebih dahulu.'
            );
        }

        if ($fasilitas->foto_fasilitas) {
            Storage::disk('public')->delete(
                $fasilitas->foto_fasilitas
            );
        }

        $fasilitas->delete();

        return redirect()
            ->route('pemilik.fasilitas.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }
}
