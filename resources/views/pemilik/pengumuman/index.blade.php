@extends('layouts.pemilik')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Manajemen Pengumuman</h1>
            <p>Kelola informasi dan pemberitahuan untuk penghuni Kost Harmoni.</p>
        </div>

        <a href="{{ route('pemilik.pengumuman.create') }}" class="btn-green">
            Buat Pengumuman
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert-danger">{{ session('error') }}</div>
    @endif

    <div class="stats">
        <div class="stat-card">
            <span>Total Pengumuman</span>
            <h2>{{ $totalPengumuman }}</h2>
        </div>

        <div class="stat-card">
            <span>Dipublikasikan</span>
            <h2>{{ $pengumumanDipublikasikan }}</h2>
        </div>

        <div class="stat-card">
            <span>Draft</span>
            <h2>{{ $pengumumanDraft }}</h2>
        </div>

        <div class="stat-card">
            <span>Diarsipkan</span>
            <h2>{{ $pengumumanDiarsipkan }}</h2>
        </div>
    </div>

    <form action="{{ route('pemilik.pengumuman.index') }}" method="GET" class="announcement-filter-form">

        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau isi pengumuman...">

        <select name="status">
            <option value="">Semua Status</option>

            <option value="dipublikasikan" {{ request('status') == 'dipublikasikan' ? 'selected' : '' }}>
                Dipublikasikan
            </option>

            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                Draft
            </option>

            <option value="diarsipkan" {{ request('status') == 'diarsipkan' ? 'selected' : '' }}>
                Diarsipkan
            </option>
        </select>

        <select name="kategori">
            <option value="">Semua Kategori</option>

            @foreach($kategoris as $kategori)
                <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>
                    {{ ucfirst($kategori) }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="announcement-search-button">
            Cari
        </button>

        <a href="{{ route('pemilik.pengumuman.index') }}" class="announcement-reset-button">
            Reset
        </a>
    </form>

    <div class="card">
        <div class="page-actions">
            <h3>Daftar Pengumuman</h3>
            <span>{{ $pengumumans->total() }} pengumuman</span>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengumuman</th>
                        <th>Kategori</th>
                        <th>Dibuat Oleh</th>
                        <th>Tanggal Publikasi</th>
                        <th>Status</th>
                        <th>Sematan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pengumumans as $index => $pengumuman)
                                <tr>
                                    <td>
                                        {{ $pengumumans->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <div class="announcement-info">
                                            @if($pengumuman->gambar)
                                                <img src="{{ asset('storage/' . $pengumuman->gambar) }}" alt="Gambar pengumuman"
                                                    class="announcement-thumbnail">
                                            @else
                                                <div class="announcement-placeholder">
                                                    <span>INFO</span>
                                                </div>
                                            @endif

                                            <div>
                                                <strong>{{ $pengumuman->judul }}</strong>
                                                <small>
                                                    {{ \Illuminate\Support\Str::limit($pengumuman->isi, 65) }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        {{ ucfirst($pengumuman->kategori) }}
                                    </td>

                                    <td>
                                        {{ $pengumuman->pembuat?->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $pengumuman->tanggal_publish
                        ? \Carbon\Carbon::parse($pengumuman->tanggal_publish)->format('d/m/Y')
                        : '-' }}
                                    </td>

                                    <td>
                                        <span class="badge status-{{ $pengumuman->status_pengumuman }}">
                                            {{ ucfirst(str_replace('_', ' ', $pengumuman->status_pengumuman)) }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($pengumuman->is_pinned)
                                            <span class="pinned-label">Disematkan</span>
                                        @else
                                            <span class="unpin-label">-</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="announcement-action-links">
                                            <a href="{{ route('pemilik.pengumuman.show', $pengumuman) }}"
                                                class="announcement-btn-detail">
                                                Detail
                                            </a>

                                            <a href="{{ route('pemilik.pengumuman.edit', $pengumuman) }}" class="announcement-btn-edit">
                                                Edit
                                            </a>

                                            <form action="{{ route('pemilik.pengumuman.destroy', $pengumuman) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="announcement-btn-delete">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada pengumuman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $pengumumans->links() }}
        </div>
    </div>
@endsection