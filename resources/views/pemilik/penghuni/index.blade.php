@extends('layouts.pemilik')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Data Penghuni</h1>
            <p>Kelola informasi penghuni dan pantau masa sewa kamar.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert-danger">{{ session('error') }}</div>
    @endif

    <div class="stats">
        <div class="stat-card">
            <span>Total Penghuni</span>
            <h2>{{ $totalPenghuni }}</h2>
        </div>

        <div class="stat-card">
            <span>Penghuni Aktif</span>
            <h2>{{ $penghuniAktif }}</h2>
        </div>

        <div class="stat-card">
            <span>Akan Berakhir</span>
            <h2>{{ $akanBerakhir }}</h2>
        </div>

        <div class="stat-card">
            <span>Tidak Aktif</span>
            <h2>{{ $tidakAktif }}</h2>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('pemilik.penghuni.index') }}" method="GET" class="filter-form">

            <input type="text" name="q" value="{{ request('q') }}"
                placeholder="Cari nama, email, nomor telepon, atau kamar...">

            <select name="status">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="akan_berakhir" {{ request('status') == 'akan_berakhir' ? 'selected' : '' }}>
                    Akan Berakhir
                </option>
                <option value="tidak_aktif" {{ request('status') == 'tidak_aktif' ? 'selected' : '' }}>
                    Tidak Aktif
                </option>
            </select>

            <button type="submit" class="btn-green">Cari</button>
            <a href="{{ route('pemilik.penghuni.index') }}" class="btn-secondary">
                Reset
            </a>
        </form>
    </div>

    <div class="card">
        <div class="page-actions">
            <h3>Daftar Penghuni</h3>
            <span>{{ $penghunis->total() }} data penghuni</span>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Penghuni</th>
                        <th>Kontak</th>
                        <th>Kamar</th>
                        <th>Masa Sewa</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($penghunis as $index => $penghuni)
                        @php
                            $pengajuan = $penghuni->pengajuanSewas->first();
                            $sewa = $pengajuan?->sewa;
                            $kamar = $pengajuan?->kamar;

                            $tanggalSelesai = $sewa?->tanggal_selesai
                                ? \Carbon\Carbon::parse($sewa->tanggal_selesai)
                                : null;

                            $hariTersisa = $tanggalSelesai
                                ? today()->diffInDays($tanggalSelesai, false)
                                : null;

                            if (!$sewa) {
                                $statusLabel = 'Tidak Aktif';
                                $statusClass = 'status-tidak-aktif';
                            } elseif (
                                $sewa->status_sewa === 'berakhir' ||
                                ($tanggalSelesai && $tanggalSelesai->lt(today()))
                            ) {
                                $statusLabel = 'Tidak Aktif';
                                $statusClass = 'status-tidak-aktif';
                            } elseif ($hariTersisa !== null && $hariTersisa <= 30) {
                                $statusLabel = 'Akan Berakhir';
                                $statusClass = 'status-akan-berakhir';
                            } else {
                                $statusLabel = 'Aktif';
                                $statusClass = 'status-aktif';
                            }
                        @endphp

                        <tr>
                            <td>{{ $penghunis->firstItem() + $index }}</td>

                            <td>
                                <div class="tenant-info">
                                    @if($penghuni->foto_profil)
                                        <img src="{{ asset('storage/' . $penghuni->foto_profil) }}" alt="Foto profil"
                                            class="tenant-photo">
                                    @else
                                        <div class="tenant-photo-placeholder">
                                            {{ strtoupper(substr($penghuni->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <strong>{{ $penghuni->name }}</strong>
                                        <small>ID: {{ $penghuni->id }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div>{{ $penghuni->email }}</div>
                                <small>{{ $penghuni->no_telepon ?? '-' }}</small>
                            </td>

                            <td>
                                {{ $kamar->nomor_kamar ?? '-' }}
                            </td>

                            <td>
                                @if($sewa)
                                    {{ \Carbon\Carbon::parse($sewa->tanggal_mulai)->format('d/m/Y') }}
                                    <br>
                                    <small>
                                        s.d. {{ $tanggalSelesai?->format('d/m/Y') ?? '-' }}
                                    </small>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                <span class="badge {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td>
                                <div class="action-links">
                                    <a href="{{ route('pemilik.penghuni.show', $penghuni->id) }}">
                                        Detail
                                    </a>

                                    <a href="{{ route('pemilik.penghuni.edit', $penghuni->id) }}">
                                        Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data penghuni.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $penghunis->withQueryString()->links() }}
        </div>
    </div>
@endsection