@extends('layouts.pemilik')

@section('title', 'Detail Kamar')

@section('content')

    <div class="page-heading">
        <div>
            <h1>Detail Kamar</h1>
            <p>Informasi lengkap kamar Kostify.</p>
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

    <div class="page-actions room-page-actions">
        <div>
            <h3>Kamar {{ $kamar->nomor_kamar }}</h3>
            <p>Informasi dan fasilitas kamar.</p>
        </div>

        <div class="room-header-buttons">

            <a href="{{ route('pemilik.kamar.index') }}" class="btn-secondary">
                Kembali
            </a>

            <a href="{{ route('pemilik.kamar.edit', $kamar->id_kamar) }}" class="btn-green">
                Edit Kamar
            </a>

        </div>
    </div>

    <div class="room-detail-page">

        <div class="room-detail-top">

            <div class="room-detail-card">

                <h3>Foto Kamar</h3>

                @if($kamar->foto_kamar)

                    <div class="room-photo-wrapper">
                        <img src="{{ asset('storage/' . $kamar->foto_kamar) }}" alt="Foto Kamar {{ $kamar->nomor_kamar }}"
                            class="room-detail-image">
                    </div>

                @else

                    <div class="room-photo-placeholder">
                        <small>Belum ada foto kamar</small>
                    </div>

                @endif

            </div>

            <div class="room-detail-card">

                <h3>Informasi Kamar</h3>

                <div class="room-info-grid">

                    <div class="room-info-item">
                        <small>Nomor Kamar</small>

                        <strong class="room-number">
                            {{ $kamar->nomor_kamar }}
                        </strong>
                    </div>

                    <div class="room-info-item">
                        <small>Harga Sewa per Bulan</small>

                        <strong class="room-price">
                            Rp{{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="room-info-item">
                        <small>Luas Kamar</small>

                        <strong>
                            {{ $kamar->luas_kamar ?? 'Belum diisi' }}
                            {{ $kamar->luas_kamar ? 'm²' : '' }}
                        </strong>
                    </div>

                    <div class="room-info-item">
                        <small>Status Kamar</small>

                        <div>
                            <span class="badge status-{{ $kamar->status_kamar }}">
                                {{ ucfirst(str_replace('_', ' ', $kamar->status_kamar)) }}
                            </span>
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <div class="room-detail-bottom">

            <div class="room-detail-card">

                <h3>Deskripsi Kamar</h3>

                <p class="room-description">
                    {{ $kamar->deskripsi ?: 'Belum ada deskripsi kamar.' }}
                </p>

            </div>

            <div class="room-detail-card">

                <h3>Fasilitas Kamar</h3>

                @if($kamar->fasilitas->isNotEmpty())

                    <div class="room-facility-list">

                        @foreach($kamar->fasilitas as $item)

                            <span class="room-facility-item">
                                {{ $item->nama_fasilitas }}
                            </span>

                        @endforeach

                    </div>

                @else

                    <p class="room-empty">
                        Belum ada fasilitas yang ditambahkan.
                    </p>

                @endif

            </div>

        </div>

        <div class="room-detail-card room-delete-card">

            <div>
                <h3>Hapus Data Kamar</h3>

                <p>
                    Penghapusan kamar hanya dapat dilakukan jika tidak memiliki
                    riwayat pengajuan atau penyewaan.
                </p>
            </div>

            <form action="{{ route('pemilik.kamar.destroy', $kamar->id_kamar) }}" method="POST"
                onsubmit="return confirm('Apakah kamu yakin ingin menghapus kamar ini?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn-danger">
                    Hapus Kamar
                </button>
            </form>

        </div>

    </div>

@endsection