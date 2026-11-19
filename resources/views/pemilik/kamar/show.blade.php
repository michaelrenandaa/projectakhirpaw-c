
@extends('layouts.pemilik')

@section('title', 'Detail Kamar')

@section('content')

<div class="page-heading">
    <h1>Detail Kamar</h1>
    <p>Informasi lengkap kamar Kost Harmoni.</p>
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

<div class="page-actions">
    <div>
        <h3>Kamar {{ $kamar->nomor_kamar }}</h3>
        <p style="font-size:12px;color:#888;margin-top:5px;">
            Informasi dan fasilitas kamar.
        </p>
    </div>

    <div style="display:flex;gap:10px;flex-wrap:wrap;">

        <a href="{{ route('pemilik.kamar.index') }}"
           class="btn-secondary">
            Kembali
        </a>

        <a href="{{ route('pemilik.kamar.edit', $kamar->id_kamar) }}"
           class="btn-green">
            Edit Kamar
        </a>

    </div>
</div>

<div class="detail-grid">

    <div class="form-card">

        <h3 style="margin-bottom:18px;">Foto Kamar</h3>

        @if($kamar->foto_kamar)
            <img
                src="{{ asset('storage/'.$kamar->foto_kamar) }}"
                alt="Foto Kamar {{ $kamar->nomor_kamar }}"
                class="detail-image"
            >
        @else
            <div style="height:250px;background:#EAF0E8;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:60px;">
                🏠
            </div>
        @endif

    </div>

    <div class="form-card">

        <h3 style="margin-bottom:20px;">Informasi Kamar</h3>

        <div style="margin-bottom:20px;">
            <small style="color:#888;">Nomor Kamar</small>
            <h2 style="font-size:25px;margin-top:5px;">
                {{ $kamar->nomor_kamar }}
            </h2>
        </div>

        <div style="margin-bottom:20px;">
            <small style="color:#888;">Harga Sewa per Bulan</small>
            <h2 style="font-size:25px;color:#879B82;margin-top:5px;">
                Rp{{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}
            </h2>
        </div>

        <div style="margin-bottom:20px;">
            <small style="color:#888;">Luas Kamar</small>
            <p style="margin-top:5px;">
                {{ $kamar->luas_kamar ?? 'Belum diisi' }}
                {{ $kamar->luas_kamar ? 'm²' : '' }}
            </p>
        </div>

        <div>
            <small style="color:#888;">Status Kamar</small>
            <p style="margin-top:8px;">
                <span class="badge status-{{ $kamar->status_kamar }}">
                    {{ ucfirst($kamar->status_kamar) }}
                </span>
            </p>
        </div>

    </div>

</div>

<div class="form-card">

    <h3 style="margin-bottom:15px;">Deskripsi Kamar</h3>

    <p style="font-size:13px;color:#777;line-height:1.8;">
        {{ $kamar->deskripsi ?: 'Belum ada deskripsi kamar.' }}
    </p>

</div>

<div class="form-card">

    <h3 style="margin-bottom:18px;">Fasilitas Kamar</h3>

    @if($kamar->fasilitas->isNotEmpty())

        <div class="facility-list">

            @foreach($kamar->fasilitas as $item)

                <div class="badge" style="padding:10px 15px;">
                    {{ $item->nama_fasilitas }}
                </div>

            @endforeach

        </div>

    @else

        <p style="font-size:12px;color:#888;">
            Belum ada fasilitas yang ditambahkan.
        </p>

    @endif

</div>

<div class="form-card">

    <h3 style="margin-bottom:10px;color:#B83232;">
        Hapus Data Kamar
    </h3>

    <p style="font-size:12px;color:#888;margin-bottom:18px;">
        Penghapusan kamar hanya dapat dilakukan jika tidak memiliki
        riwayat pengajuan atau penyewaan.
    </p>

    <form
        action="{{ route('pemilik.kamar.destroy', $kamar->id_kamar) }}"
        method="POST"
        onsubmit="return confirm('Apakah kamu yakin ingin menghapus kamar ini?')"
    >
        @csrf
        @method('DELETE')

        <button type="submit" class="btn-danger">
            Hapus Kamar
        </button>
    </form>

</div>

@endsection
