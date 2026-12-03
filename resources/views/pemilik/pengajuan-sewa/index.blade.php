@extends('layouts.pemilik')

@section('title', 'Pengajuan Sewa')

@section('content')

    <div class="page-heading">
        <div>
            <h1>Pengajuan Sewa</h1>
            <p>Kelola permintaan penyewaan kamar dari calon penghuni.</p>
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
            <h2>{{ $totalPengajuan }}</h2>
        </div>

        <div class="stat-card">
            <span>Menunggu Persetujuan</span>
            <h2>{{ $pengajuanMenunggu }}</h2>
        </div>

        <div class="stat-card">
            <span>Disetujui</span>
            <h2>{{ $pengajuanDisetujui }}</h2>
        </div>

        <div class="stat-card">
            <span>Ditolak</span>
            <h2>{{ $pengajuanDitolak }}</h2>
        </div>

    </div>

    <form action="{{ route('pemilik.pengajuan-sewa.index') }}" method="GET" class="rental-filter-form">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau nomor kamar...">

        <select name="status">
            <option value="">Semua Status</option>

            <option value="menunggu_persetujuan" {{ request('status') == 'menunggu_persetujuan' ? 'selected' : '' }}>
                Menunggu Persetujuan
            </option>

            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>
                Disetujui
            </option>

            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                Ditolak
            </option>

            <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>
                Dibatalkan
            </option>
        </select>

        <button type="submit" class="btn-green">Cari</button>

        <a href="{{ route('pemilik.pengajuan-sewa.index') }}" class="btn-secondary">
            Reset
        </a>
    </form>

    <div class="card">

        <div class="page-actions">
            <h3>Daftar Permintaan Sewa</h3>
            <span>{{ $pengajuanSewas->total() }} pengajuan</span>
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Calon Penghuni</th>
                        <th>Kamar</th>
                        <th>Tanggal Mulai</th>
                        <th>Durasi</th>
                        <th>Estimasi Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pengajuanSewas as $index => $pengajuan)

                                @php
                                    $statusLabels = [
                                        'menunggu_persetujuan' => 'Menunggu Persetujuan',
                                        'disetujui' => 'Disetujui',
                                        'ditolak' => 'Ditolak',
                                        'dibatalkan' => 'Dibatalkan',
                                    ];

                                    $statusLabel = $statusLabels[$pengajuan->status_pengajuan]
                                        ?? ucfirst(str_replace('_', ' ', $pengajuan->status_pengajuan));
                                @endphp

                                <tr>


                                    <td>
                                        {{ $pengajuanSewas->firstItem() + $index }}
                                    </td>


                                    <td>
                                        <div class="rental-tenant">
                                            <strong>
                                                {{ $pengajuan->user->name ?? '-' }}
                                            </strong>

                                            <small>
                                                {{ $pengajuan->user->email ?? '-' }}
                                            </small>
                                        </div>
                                    </td>


                                    <td>
                                        {{ $pengajuan->kamar->nomor_kamar ?? '-' }}
                                    </td>


                                    <td>
                                        {{ $pengajuan->tanggal_mulai
                        ? \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->format('d/m/Y')
                        : '-' }}
                                    </td>


                                    <td>
                                        {{ $pengajuan->durasi_bulan ?? 0 }} bulan
                                    </td>


                                    <td>
                                        Rp{{ number_format((float) ($pengajuan->estimasi_total ?? 0), 0, ',', '.') }}
                                    </td>


                                    <td>
                                        <span class="badge status-{{ $pengajuan->status_pengajuan }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>


                                    <td>
                                        <div class="action-links rental-action-links">

                                            <a href="{{ route('pemilik.pengajuan-sewa.show', $pengajuan) }}" class="rental-btn-detail">
                                                Detail
                                            </a>

                                        </div>
                                    </td>

                                </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada pengajuan sewa.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination-wrapper">
            {{ $pengajuanSewas->withQueryString()->links() }}
        </div>

    </div>

@endsection