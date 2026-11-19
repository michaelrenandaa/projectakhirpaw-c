<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pengumuman::with('pembuat');

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('isi', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status_pengumuman', $request->status);
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $totalPengumuman = Pengumuman::count();

        $pengumumanDipublikasikan = Pengumuman::where(
            'status_pengumuman',
            'dipublikasikan'
        )->count();

        $pengumumanDraft = Pengumuman::where(
            'status_pengumuman',
            'draft'
        )->count();

        $pengumumanDiarsipkan = Pengumuman::where(
            'status_pengumuman',
            'diarsipkan'
        )->count();

        $pengumumans = $query
            ->orderByDesc('is_pinned')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $kategoris = Pengumuman::query()
            ->whereNotNull('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('pemilik.pengumuman.index', compact(
            'pengumumans',
            'totalPengumuman',
            'pengumumanDipublikasikan',
            'pengumumanDraft',
            'pengumumanDiarsipkan',
            'kategoris'
        ));
    }

    public function create(): View
    {
        return view('pemilik.pengumuman.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => 'required|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status_pengumuman' => 'required|in:draft,dipublikasikan,diarsipkan',
            'tanggal_publish' => 'nullable|date',
            'is_pinned' => 'nullable|boolean',
        ]);

        $gambar = $request->file('gambar')
            ? $request->file('gambar')->store('pengumuman', 'public')
            : null;

        Pengumuman::create([
            'dibuat_oleh' => auth()->id(),
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'kategori' => $validated['kategori'],
            'gambar' => $gambar,
            'status_pengumuman' => $validated['status_pengumuman'],
            'is_pinned' => $request->boolean('is_pinned'),
            'tanggal_publish' => $validated['status_pengumuman'] === 'dipublikasikan'
                ? ($validated['tanggal_publish'] ?? now())
                : null,
        ]);

        return redirect()
            ->route('pemilik.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function show(Pengumuman $pengumuman): View
    {
        $pengumuman->load('pembuat');

        return view('pemilik.pengumuman.show', compact(
            'pengumuman'
        ));
    }

    public function edit(Pengumuman $pengumuman): View
    {
        return view('pemilik.pengumuman.edit', compact(
            'pengumuman'
        ));
    }

    public function update(
        Request $request,
        Pengumuman $pengumuman
    ): RedirectResponse {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => 'required|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status_pengumuman' => 'required|in:draft,dipublikasikan,diarsipkan',
            'tanggal_publish' => 'nullable|date',
            'is_pinned' => 'nullable|boolean',
        ]);

        $gambar = $pengumuman->gambar;

        if ($request->hasFile('gambar')) {
            if ($gambar) {
                Storage::disk('public')->delete($gambar);
            }

            $gambar = $request->file('gambar')
                ->store('pengumuman', 'public');
        }

        $tanggalPublish = null;

        if ($validated['status_pengumuman'] === 'dipublikasikan') {
            $tanggalPublish = $validated['tanggal_publish']
                ?? $pengumuman->tanggal_publish
                ?? now();
        }

        $pengumuman->update([
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'kategori' => $validated['kategori'],
            'gambar' => $gambar,
            'status_pengumuman' => $validated['status_pengumuman'],
            'is_pinned' => $request->boolean('is_pinned'),
            'tanggal_publish' => $tanggalPublish,
        ]);

        return redirect()
            ->route('pemilik.pengumuman.show', $pengumuman)
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        if ($pengumuman->gambar) {
            Storage::disk('public')->delete($pengumuman->gambar);
        }

        $pengumuman->delete();

        return redirect()
            ->route('pemilik.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}