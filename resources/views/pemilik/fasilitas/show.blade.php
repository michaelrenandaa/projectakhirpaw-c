@extends('layouts.pemilik')

@section('title', 'Detail Fasilitas')

@section('content')


    <div class="page-heading">
        <div>
            <h1>Detail Fasilitas</h1>
            <p>Informasi lengkap fasilitas Kostify.</p>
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

    <div class="page-actions facility-page-actions">

        <div>
            <h3>{{ $fasilitas->nama_fasilitas }}</h3>
            <p>Detail informasi fasilitas.</p>
        </div>

        <div class="facility-header-buttons">

            <a href="{{ route('pemilik.fasilitas.index') }}" class="btn-secondary">
                Kembali
            </a>

            <a href="{{ route('pemilik.fasilitas.edit', $fasilitas->id_fasilitas) }}" class="btn-green">
                Edit Fasilitas
            </a>

        </div>

    </div>


    <div class="facility-detail-page">

        <div class="facility-detail-top">


            <div class="facility-detail-card">

                <h3>Foto Fasilitas</h3>

                @if($fasilitas->foto_fasilitas)

                    <div class="facility-detail-photo-wrapper">

                        <img src="{{ asset('storage/' . $fasilitas->foto_fasilitas) }}" alt="{{ $fasilitas->nama_fasilitas }}"
                            class="facility-detail-photo">

                    </div>

                @else

                    <div class="facility-photo-placeholder">

                        <small>
                            {{ $fasilitas->nama_fasilitas }}
                        </small>
                    </div>

                @endif

            </div>

            <div class="facility-detail-card">

                <h3>Informasi Fasilitas</h3>

                <div class="facility-info-grid">

                    <div class="facility-info-item">
                        <small>Nama Fasilitas</small>
                        <strong class="facility-name">
                            {{ $fasilitas->nama_fasilitas }}
                        </strong>
                    </div>

                    <div class="facility-info-item">
                        <small>Kategori</small>
                        <strong>
                            {{ $fasilitas->kategori }}
                        </strong>
                    </div>

                    <div class="facility-info-item">
                        <small>Ikon</small>
                        <strong>
                            {{ $fasilitas->ikon ?: 'Tidak ada ikon' }}
                        </strong>
                    </div>

                    <div class="facility-info-item">
                        <small>Status Fasilitas</small>

                        <div>
                            <span class="badge status-{{ $fasilitas->status_fasilitas }}">
                                {{ ucfirst(str_replace('_', ' ', $fasilitas->status_fasilitas)) }}
                            </span>
                        </div>
                    </div>

                    <div class="facility-info-item">
                        <small>Jumlah Kamar yang Menggunakan</small>
                        <strong class="facility-room-count">
                            {{ $fasilitas->kamars->count() }} Kamar
                        </strong>
                    </div>

                </div>

            </div>

        </div>


        <div class="facility-detail-card">

            <h3>Deskripsi Fasilitas</h3>

            <p class="facility-description">
                {{ $fasilitas->deskripsi ?: 'Belum ada deskripsi fasilitas.' }}
            </p>

        </div>


        <div class="facility-detail-card">

            <div class="facility-room-heading">
                <div>
                    <h3>Kamar yang Menggunakan Fasilitas Ini</h3>
                    <p>
                        Daftar kamar yang telah menggunakan fasilitas ini.
                    </p>
                </div>

                <span class="facility-room-total">
                    {{ $fasilitas->kamars->count() }} Kamar
                </span>
            </div>

            @if($fasilitas->kamars->isNotEmpty())

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nomor Kamar</th>
                                <th>Harga Sewa</th>
                                <th>Status Kamar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($fasilitas->kamars as $kamar)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $kamar->nomor_kamar }}
                                        </strong>
                                    </td>

                                    <td>
                                        Rp{{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="badge status-{{ $kamar->status_kamar }}">
                                            {{ ucfirst(str_replace('_', ' ', $kamar->status_kamar)) }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ route('pemilik.kamar.show', $kamar->id_kamar) }}"
                                            class="facility-room-detail-btn">
                                            Detail Kamar
                                        </a>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="facility-room-empty">
                    <p>
                        Fasilitas ini belum dihubungkan dengan kamar mana pun.
                    </p>
                </div>

            @endif

        </div>


        <div class="facility-detail-card facility-delete-card">

            <div>
                <h3>Hapus Fasilitas</h3>

                <p>
                    Fasilitas yang masih digunakan oleh kamar tidak dapat dihapus.
                </p>
            </div>

            <form action="{{ route('pemilik.fasilitas.destroy', $fasilitas->id_fasilitas) }}" method="POST"
                onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn-danger">
                    Hapus Fasilitas
                </button>

            </form>

        </div>

    </div>

@endsection