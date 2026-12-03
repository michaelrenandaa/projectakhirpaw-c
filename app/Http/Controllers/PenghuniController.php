<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Sewa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PenghuniController extends Controller
{
    private function queryPenghuni()
    {
        return User::query()
            ->whereHas('role', function ($query) {
                $query->where('nama_role', 'penghuni');
            })
            ->whereHas('pengajuanSewas.sewa', function ($query) {
                $query->whereIn('status_sewa', [
                    'menunggu_mulai',
                    'aktif',
                    'berakhir',
                ]);
            });
    }

    public function index(Request $request)
    {
        $hariIni = Carbon::today();
        $batas30Hari = Carbon::today()->addDays(30);

        Sewa::where('status_sewa', 'menunggu_mulai')
            ->whereDate('tanggal_mulai', '<=', $hariIni)
            ->update([
                'status_sewa' => 'aktif'
            ]);

        $queryDasar = $this->queryPenghuni();

        $totalPenghuni = (clone $queryDasar)->count();

        $penghuniAktif = (clone $queryDasar)
            ->whereHas('pengajuanSewas.sewa', function ($query) use ($batas30Hari) {
                $query->where('status_sewa', 'aktif')
                    ->whereDate('tanggal_selesai', '>', $batas30Hari);
            })
            ->count();

        $akanBerakhir = (clone $queryDasar)
            ->whereHas('pengajuanSewas.sewa', function ($query) use ($hariIni, $batas30Hari) {
                $query->where('status_sewa', 'aktif')
                    ->whereDate('tanggal_selesai', '>=', $hariIni)
                    ->whereDate('tanggal_selesai', '<=', $batas30Hari);
            })
            ->count();

        $tidakAktif = (clone $queryDasar)
            ->whereHas('pengajuanSewas.sewa', function ($query) use ($hariIni) {
                $query->where(function ($subQuery) use ($hariIni) {
                    $subQuery->where('status_sewa', 'berakhir')
                        ->orWhere(function ($activeQuery) use ($hariIni) {
                            $activeQuery->where('status_sewa', 'aktif')
                                ->whereDate('tanggal_selesai', '<', $hariIni);
                        });
                });
            })
            ->count();

        $query = $this->queryPenghuni();

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('no_telepon', 'like', "%{$keyword}%")
                    ->orWhereHas('pengajuanSewas.kamar', function ($kamarQuery) use ($keyword) {
                        $kamarQuery->where('nomor_kamar', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('status')) {
            switch ($request->status) {
                case 'menunggu_mulai':
                    $query->whereHas('pengajuanSewas.sewa', function ($subQuery) {
                        $subQuery->where('status_sewa', 'menunggu_mulai');
                    });
                    break;

                case 'aktif':
                    $query->whereHas('pengajuanSewas.sewa', function ($subQuery) use ($batas30Hari) {
                        $subQuery->where('status_sewa', 'aktif')
                            ->whereDate('tanggal_selesai', '>', $batas30Hari);
                    });
                    break;

                case 'akan_berakhir':
                    $query->whereHas('pengajuanSewas.sewa', function ($subQuery) use ($hariIni, $batas30Hari) {
                        $subQuery->where('status_sewa', 'aktif')
                            ->whereDate('tanggal_selesai', '>=', $hariIni)
                            ->whereDate('tanggal_selesai', '<=', $batas30Hari);
                    });
                    break;

                case 'tidak_aktif':
                    $query->whereHas('pengajuanSewas.sewa', function ($subQuery) use ($hariIni) {
                        $subQuery->where(function ($statusQuery) use ($hariIni) {
                            $statusQuery->where('status_sewa', 'berakhir')
                                ->orWhere(function ($activeQuery) use ($hariIni) {
                                    $activeQuery->where('status_sewa', 'aktif')
                                        ->whereDate('tanggal_selesai', '<', $hariIni);
                                });
                        });
                    });
                    break;
            }
        }

        $penghunis = $query
            ->with([
                'role',
                'pengajuanSewas' => function ($subQuery) {
                    $subQuery
                        ->whereHas('sewa', function ($sewaQuery) {
                            $sewaQuery->whereIn('status_sewa', [
                                'menunggu_mulai',
                                'aktif',
                                'berakhir',
                            ]);
                        })
                        ->with([
                            'kamar',
                            'sewa',
                        ])
                        ->latest();
                },
            ])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pemilik.penghuni.index', compact(
            'penghunis',
            'totalPenghuni',
            'penghuniAktif',
            'akanBerakhir',
            'tidakAktif'
        ));
    }

    public function show(User $penghuni)
    {
        $penghuni->load('role');

        if (!$penghuni->role || $penghuni->role->nama_role !== 'penghuni') {
            abort(404);
        }

        $penghuni->load([
            'keluhanDikirim',

            'pengajuanSewas' => function ($query) {
                $query
                    ->whereHas('sewa', function ($sewaQuery) {
                        $sewaQuery->whereIn('status_sewa', [
                            'menunggu_mulai',
                            'aktif',
                            'berakhir',
                        ]);
                    })
                    ->with([
                        'kamar',
                        'sewa.tagihans.pembayarans',
                    ])
                    ->latest();
            },
        ]);

        $daftarTagihan = $penghuni->pengajuanSewas
            ->flatMap(function ($pengajuan) {
                return $pengajuan->sewa
                    ? $pengajuan->sewa->tagihans
                    : collect();
            });

        $totalTagihan = $daftarTagihan->sum(function ($tagihan) {
            return $this->ambilNominal($tagihan, [
                'jumlah_tagihan',
                'nominal_tagihan',
                'total_tagihan',
            ]);
        });

        $totalDibayar = $daftarTagihan->sum(function ($tagihan) {
            return $tagihan->pembayarans
                ->where('status_pembayaran', 'berhasil')
                ->sum(function ($pembayaran) {
                    return $this->ambilNominal($pembayaran, [
                        'jumlah_pembayaran',
                        'jumlah_bayar',
                        'nominal_pembayaran',
                    ]);
                });
        });

        $sisaTagihan = max(0, $totalTagihan - $totalDibayar);

        return view('pemilik.penghuni.show', compact(
            'penghuni',
            'daftarTagihan',
            'totalTagihan',
            'totalDibayar',
            'sisaTagihan'
        ));
    }

    private function ambilNominal($model, array $kolom)
    {
        foreach ($kolom as $namaKolom) {
            $nilai = $model->getAttribute($namaKolom);

            if ($nilai !== null) {
                return (float) $nilai;
            }
        }

        return 0;
    }

    public function edit(User $penghuni)
    {
        $penghuni->load('role');

        if (!$penghuni->role || $penghuni->role->nama_role !== 'penghuni') {
            abort(404);
        }

        return view('pemilik.penghuni.edit', compact('penghuni'));
    }

    public function update(Request $request, User $penghuni)
    {
        $penghuni->load('role');

        if (!$penghuni->role || $penghuni->role->nama_role !== 'penghuni') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($penghuni->id),
            ],

            'no_telepon' => [
                'nullable',
                'string',
                'max:20',
            ],

            'alamat' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'foto_profil' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        if ($request->hasFile('foto_profil')) {
            if (
                $penghuni->foto_profil &&
                Storage::disk('public')->exists($penghuni->foto_profil)
            ) {
                Storage::disk('public')->delete($penghuni->foto_profil);
            }

            $validated['foto_profil'] = $request
                ->file('foto_profil')
                ->store('foto-profil', 'public');
        }

        $penghuni->update($validated);

        return redirect()
            ->route('pemilik.penghuni.show', $penghuni->id)
            ->with('success', 'Data penghuni berhasil diperbarui.');
    }
}
