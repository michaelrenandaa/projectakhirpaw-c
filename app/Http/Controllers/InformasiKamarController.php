<?php

namespace App\Http\Controllers;

use App\Models\Sewa;
use Illuminate\View\View;

class InformasiKamarController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $riwayatSewa = Sewa::with([
            'pengajuanSewa.kamar.fasilitas',
        ])
            ->whereHas('pengajuanSewa', function ($query) use ($user) {
                $query->where('id_user', $user->id);
            })
            ->orderByDesc('created_at')
            ->get();

        $sewaTerbaru = $riwayatSewa->first();

        return view('penghuni.informasi-kamar', compact(
            'sewaTerbaru',
            'riwayatSewa'
        ));
    }
}