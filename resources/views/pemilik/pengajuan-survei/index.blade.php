@extends('layouts.pemilik')

@section('title', 'Pengajuan Survei')

@section('content')

    <div class="page-heading">
        <div>
            <h1>Pengajuan Survei</h1>
            <p>Kelola permintaan survei kamar dari calon penghuni.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="stats">

        <div class="stat-card">
            <span>Total Pengajuan</span>
            <h2>{{ $totalSurvei }}</h2>
        </div>

        <div class="stat-card">
            <span>Menunggu Konfirmasi</span>
            <h2>{{ $surveiMenunggu }}</h2>
        </div>

        <div class="stat-card">
            <span>Disetujui</span>
            <h2>{{ $surveiDisetujui }}</h2>
        </div>

        <div class="stat-card">
            <span>Selesai</span>
            <h2>{{ $surveiSelesai }}</h2>
        </div>

    </div>

    <form action="{{ route('pemilik.pengajuan-survei.index') }}" method="GET" class="survey-filter-form">

        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama penghuni, email, atau nomor kamar...">

        <select name="status">

            <option value="">Semua Status</option>

            <option value="menunggu_konfirmasi" {{ request('status') == 'menunggu_konfirmasi' ? 'selected' : '' }}>
                Menunggu Konfirmasi
            </option>

            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>
                Disetujui
            </option>

            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                Ditolak
            </option>

            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>
                Selesai
            </option>

            <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>
                Dibatalkan
            </option>

        </select>

        <button type="submit" class="btn-green">
            Cari
        </button>

        <a href="{{ route('pemilik.pengajuan-survei.index') }}" class="btn-secondary">
            Reset
        </a>

    </form>

    <div class="card">

        <div class="page-actions">
            <h3>Daftar Permintaan Survei</h3>
            <span>{{ $pengajuanSurveis->total() }} pengajuan</span>
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Calon Penghuni</th>
                        <th>Kamar</th>
                        <th>Tanggal Survei</th>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pengajuanSurveis as $index => $survei)

                                @php
                                    $statusLabels = [
                                        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
                                        'disetujui' => 'Disetujui',
                                        'ditolak' => 'Ditolak',
                                        'selesai' => 'Selesai',
                                        'dibatalkan' => 'Dibatalkan',
                                    ];

                                    $statusLabel = $statusLabels[$survei->status_survei]
                                        ?? ucfirst(str_replace('_', ' ', $survei->status_survei));
                                @endphp

                                <tr>

                                    <td>
                                        {{ $pengajuanSurveis->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <div class="survey-tenant">
                                            <strong>
                                                {{ $survei->user->name ?? '-' }}
                                            </strong>

                                            <small>
                                                {{ $survei->user->email ?? '-' }}
                                            </small>
                                        </div>
                                    </td>

                                    <td>
                                        {{ $survei->kamar->nomor_kamar ?? '-' }}
                                    </td>


                                    <td>
                                        {{ $survei->tanggal_survei
                        ? \Carbon\Carbon::parse($survei->tanggal_survei)->format('d/m/Y')
                        : '-' }}
                                    </td>

                                    <td>
                                        {{ $survei->waktu_survei
                        ? substr($survei->waktu_survei, 0, 5)
                        : '-' }}
                                    </td>

                                    <td>
                                        <span class="badge status-{{ $survei->status_survei }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="action-links">

                                            <a href="{{ route('pemilik.pengajuan-survei.show', $survei) }}">
                                                Detail
                                            </a>

                                        </div>
                                    </td>

                                </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada pengajuan survei.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination-wrapper">
            {{ $pengajuanSurveis->withQueryString()->links() }}
        </div>

    </div>

@endsection