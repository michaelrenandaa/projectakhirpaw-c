@extends('layouts.penghuni')

@section('title', 'Detail Pengumuman')
@section('page-heading', 'Detail Pengumuman')

@section('content')

    <div class="resident-announcement-detail-heading">
        <div>
            <h2>Detail Pengumuman</h2>
            <p>Baca informasi lengkap dari pemilik Kost Harmoni.</p>
        </div>

        <a href="{{ route('penghuni.pengumuman.index') }}" class="resident-reset-button">
            ← Kembali
        </a>
    </div>

    <div class="resident-panel resident-announcement-detail">

        <div class="resident-announcement-detail-meta">
            <span>{{ ucfirst($pengumuman->kategori) }}</span>

            @if($pengumuman->is_pinned)
                <span class="resident-pinned-label">★ Pengumuman Penting</span>
            @endif
        </div>

        <h1>{{ $pengumuman->judul }}</h1>

        <div class="resident-announcement-author">
            <span>
                Oleh
                <strong>{{ $pengumuman->pembuat->name ?? 'Pemilik Kos' }}</strong>
            </span>

            <span>
                {{ $pengumuman->tanggal_publish
        ? \Carbon\Carbon::parse($pengumuman->tanggal_publish)->format('d F Y')
        : '-' }}
            </span>
        </div>

        @if($pengumuman->gambar)
            <div class="resident-announcement-detail-image">
                <img src="{{ asset('storage/' . $pengumuman->gambar) }}" alt="{{ $pengumuman->judul }}">
            </div>
        @endif

        <div class="resident-announcement-detail-content">
            {{ $pengumuman->isi }}
        </div>

        <div class="resident-announcement-detail-footer">
            <span>Informasi Kost Harmoni</span>

            <a href="{{ route('penghuni.pengumuman.index') }}">
                Lihat Pengumuman Lainnya →
            </a>
        </div>

    </div>

@endsection