<?php

namespace App\Http\Controllers;

use App\Models\Sewa;
use Illuminate\View\View;

class InformasiKamarController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        Sewa::where('status_sewa', 'menunggu_mulai')
            ->whereDate('tanggal_mulai', '<=', today())
            ->whereHas('pengajuanSewa', function ($query) use ($user) {
                $query->where('id_user', $user->id);
            })
            ->update([
                'status_sewa' => 'aktif'
            ]);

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
