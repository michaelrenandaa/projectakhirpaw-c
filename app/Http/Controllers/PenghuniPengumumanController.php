<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenghuniPengumumanController extends Controller
{
    private function pengumumanTerbit()
    {
        return Pengumuman::query()
            ->where('status_pengumuman', 'dipublikasikan')
            ->where(function ($query) {
                $query->whereNull('tanggal_publish')
                    ->orWhere('tanggal_publish', '<=', now());
            });
    }

    public function index(Request $request): View
    {
        $query = $this->pengumumanTerbit()
            ->with('pembuat');

        // Pencarian judul dan isi
        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('isi', 'like', "%{$keyword}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $totalPengumuman = $this->pengumumanTerbit()->count();

        $pengumumanPenting = $this->pengumumanTerbit()
            ->where('is_pinned', true)
            ->count();

        $pengumumans = $query
            ->orderByDesc('is_pinned')
            ->orderByDesc('tanggal_publish')
            ->paginate(9)
            ->withQueryString();

        $kategoris = $this->pengumumanTerbit()
            ->whereNotNull('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('penghuni.pengumuman.index', compact(
            'pengumumans',
            'totalPengumuman',
            'pengumumanPenting',
            'kategoris'
        ));
    }

    public function show(Pengumuman $pengumuman): View
    {
        
        $pengumuman = $this->pengumumanTerbit()
            ->with('pembuat')
            ->where('id_pengumuman', $pengumuman->id_pengumuman)
            ->firstOrFail();

        return view('penghuni.pengumuman.show', compact(
            'pengumuman'
        ));
    }
}