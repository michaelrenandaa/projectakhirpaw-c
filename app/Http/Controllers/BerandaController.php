<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Fasilitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (auth()->check()) {
            $role = auth()->user()->role?->nama_role;

            if ($role === 'pemilik_kos') {
                return redirect()->route('pemilik.dashboard');
            }

            if ($role === 'penghuni') {
                return redirect()->route('penghuni.dashboard');
            }
        }

        return $this->show();
    }

    public function show(): View
    {
        $kamars = Kamar::with([
            'fasilitas' => function ($query) {
                $query->where('status_fasilitas', 'aktif');
            }
        ])
            ->where('status_kamar', 'tersedia')
            ->orderBy('nomor_kamar')
            ->take(6)
            ->get();

        $fasilitas = Fasilitas::where(
            'status_fasilitas',
            'aktif'
        )
            ->take(6)
            ->get();

        return view('beranda', compact(
            'kamars',
            'fasilitas'
        ));
    }
}