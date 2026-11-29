@extends('layouts.pemilik')

@section('content')

    <div class="page-heading">
        <div>
            <h1>Manajemen Keluhan</h1>
            <p>Kelola dan tindak lanjuti keluhan dari penghuni Kostify.</p>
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
            <span>Total Keluhan</span>
            <h2>{{ $totalKeluhan }}</h2>
        </div>

        <div class="stat-card">
            <span>Menunggu</span>
            <h2>{{ $keluhanMenunggu }}</h2>
        </div>

        <div class="stat-card">
            <span>Sedang Diproses</span>
            <h2>{{ $keluhanDiproses }}</h2>
        </div>

        <div class="stat-card">
            <span>Selesai</span>
            <h2>{{ $keluhanSelesai }}</h2>
        </div>
    </div>

    <form action="{{ route('pemilik.keluhan.index') }}" method="GET" class="complaint-filter-form">

        <input type="text" name="q" value="{{ request('q') }}"
            placeholder="Cari judul, nama penghuni, kategori, atau kamar...">

        <select name="status">
            <option value="">Semua Status</option>

            <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                Menunggu
            </option>

            <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>
                Diproses
            </option>

            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>
                Selesai
            </option>
        </select>

        <button type="submit" class="complaint-search-button">
            Cari
        </button>

        <a href="{{ route('pemilik.keluhan.index') }}" class="complaint-reset-button">
            Reset
        </a>

    </form>

    <div class="card">

        <div class="page-actions">
            <h3>Daftar Keluhan Penghuni</h3>
            <span>{{ $keluhans->total() }} keluhan</span>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Keluhan</th>
                        <th>Penghuni</th>
                        <th>Kamar</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($keluhans as $index => $keluhan)
                        <tr>
                            <td>
                                {{ $keluhans->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="complaint-info">
                                    <strong>
                                        {{ $keluhan->judul }}
                                    </strong>

                                    <small>
                                        {{ ucfirst($keluhan->kategori) }}
                                    </small>
                                </div>
                            </td>

                            <td>
                                <div class="complaint-tenant">
                                    <strong>
                                        {{ $keluhan->user?->name ?? '-' }}
                                    </strong>

                                    <small>
                                        {{ $keluhan->user?->email ?? '-' }}
                                    </small>
                                </div>
                            </td>

                            <td>
                                {{ $keluhan->sewa?->pengajuanSewa?->kamar?->nomor_kamar ?? '-' }}
                            </td>

                            <td>
                                {{ $keluhan->created_at?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td>
                                <span class="badge status-{{ $keluhan->status_keluhan }}">
                                    {{ ucfirst(str_replace('_', ' ', $keluhan->status_keluhan)) }}
                                </span>
                            </td>

                            <td>
                                <div class="complaint-action-links">
                                    <a href="{{ route('pemilik.keluhan.show', $keluhan) }}" class="complaint-btn-detail">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada keluhan dari penghuni.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $keluhans->links() }}
        </div>

    </div>

@endsection