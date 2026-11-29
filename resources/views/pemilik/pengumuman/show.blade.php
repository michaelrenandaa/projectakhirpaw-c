@extends('layouts.pemilik')

@section('content')

    <div class="page-heading">
        <div>
            <h1>Detail Pengumuman</h1>
            <p>Lihat informasi lengkap pengumuman Kost Harmoni.</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('pemilik.pengumuman.index') }}" class="btn-secondary">
                Kembali
            </a>

            <a href="{{ route('pemilik.pengumuman.edit', $pengumuman) }}" class="btn-green">
                Edit Pengumuman
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="announcement-status-heading">
            <div>
                <h3>Status Pengumuman</h3>

                <p>
                    {{ $pengumuman->is_pinned
        ? 'Pengumuman ini ditandai sebagai informasi penting.'
        : 'Pengumuman ini tidak disematkan.' }}
                </p>
            </div>

            <div class="announcement-badges">
                <span class="badge status-{{ $pengumuman->status_pengumuman }}">
                    {{ ucfirst(str_replace('_', ' ', $pengumuman->status_pengumuman)) }}
                </span>

                @if($pengumuman->is_pinned)
                    <span class="pinned-label">
                        Disematkan
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <div class="announcement-detail">

            <div class="announcement-detail-meta">
                <span>
                    {{ ucfirst($pengumuman->kategori) }}
                </span>

                <span>
                    {{ $pengumuman->tanggal_publish
        ? \Carbon\Carbon::parse($pengumuman->tanggal_publish)->format('d F Y')
        : 'Belum dipublikasikan' }}
                </span>
            </div>

            <h2>{{ $pengumuman->judul }}</h2>

            <div class="announcement-author">
                Dibuat oleh

                <strong>
                    {{ $pengumuman->pembuat?->name ?? '-' }}
                </strong>

                <span>•</span>

                {{ $pengumuman->created_at?->format('d/m/Y H:i') ?? '-' }}
            </div>

            @if($pengumuman->gambar)
                <div class="announcement-detail-image">
                    <img src="{{ asset('storage/' . $pengumuman->gambar) }}" alt="Gambar {{ $pengumuman->judul }}">
                </div>
            @endif

            <div class="announcement-detail-content">
                {{ $pengumuman->isi }}
            </div>

        </div>
    </div>

    <div class="card">
        <h3>Informasi Publikasi</h3>

        <div class="announcement-publication-grid">

            <div>
                <small>Status</small>
                <strong>
                    {{ ucfirst(str_replace('_', ' ', $pengumuman->status_pengumuman)) }}
                </strong>
            </div>

            <div>
                <small>Kategori</small>
                <strong>
                    {{ ucfirst($pengumuman->kategori) }}
                </strong>
            </div>

            <div>
                <small>Tanggal Dibuat</small>
                <strong>
                    {{ $pengumuman->created_at?->format('d/m/Y H:i') ?? '-' }}
                </strong>
            </div>

            <div>
                <small>Terakhir Diperbarui</small>
                <strong>
                    {{ $pengumuman->updated_at?->format('d/m/Y H:i') ?? '-' }}
                </strong>
            </div>

            <div>
                <small>Tanggal Publikasi</small>
                <strong>
                    {{ $pengumuman->tanggal_publish
        ? \Carbon\Carbon::parse($pengumuman->tanggal_publish)->format('d/m/Y H:i')
        : '-' }}
                </strong>
            </div>

            <div>
                <small>Pengumuman Disematkan</small>
                <strong>
                    {{ $pengumuman->is_pinned ? 'Ya' : 'Tidak' }}
                </strong>
            </div>

        </div>
    </div>

@endsection