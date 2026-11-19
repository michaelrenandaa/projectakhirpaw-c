@extends('layouts.pemilik')

@section('title', 'Detail Fasilitas')

@section('content')

    <div class="page-heading">
        <h1>Detail Fasilitas</h1>
        <p>Informasi lengkap fasilitas Kost Harmoni.</p>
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
            <h3>{{ $fasilitas->nama_fasilitas }}</h3>
            <p style="font-size:12px;color:#888;margin-top:5px;">
                Detail informasi fasilitas.
            </p>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;">

            <a href="{{ route('pemilik.fasilitas.index') }}" class="btn-secondary">
                Kembali
            </a>

            <a href="{{ route('pemilik.fasilitas.edit', $fasilitas->id_fasilitas) }}" class="btn-green">
                Edit Fasilitas
            </a>

        </div>
    </div>

    <div class="detail-grid">

        <div class="form-card">

            <h3 style="margin-bottom:18px;">Foto Fasilitas</h3>

            @if($fasilitas->foto_fasilitas)

                <img src="{{ asset('storage/' . $fasilitas->foto_fasilitas) }}" alt="{{ $fasilitas->nama_fasilitas }}"
                    class="detail-image">

            @else

                <div style="
                        height:250px;
                        background:#EAF0E8;
                        border-radius:12px;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        font-size:60px;
                        color:#879B82;
                    ">
                    {{ $fasilitas->ikon ?: '◇' }}
                </div>

            @endif

        </div>

        <div class="form-card">

            <h3 style="margin-bottom:20px;">Informasi Fasilitas</h3>

            <div style="margin-bottom:20px;">
                <small style="color:#888;">Nama Fasilitas</small>
                <h2 style="font-size:23px;margin-top:5px;">
                    {{ $fasilitas->nama_fasilitas }}
                </h2>
            </div>

            <div style="margin-bottom:20px;">
                <small style="color:#888;">Kategori</small>
                <p style="margin-top:5px;">
                    {{ $fasilitas->kategori }}
                </p>
            </div>

            <div style="margin-bottom:20px;">
                <small style="color:#888;">Ikon</small>
                <p style="margin-top:5px;">
                    {{ $fasilitas->ikon ?: 'Tidak ada ikon' }}
                </p>
            </div>

            <div style="margin-bottom:20px;">
                <small style="color:#888;">Status Fasilitas</small>
                <p style="margin-top:8px;">
                    <span class="badge status-{{ $fasilitas->status_fasilitas }}">
                        {{ ucfirst(str_replace('_', ' ', $fasilitas->status_fasilitas)) }}
                    </span>
                </p>
            </div>

            <div>
                <small style="color:#888;">Jumlah Kamar yang Menggunakan</small>
                <h2 style="font-size:23px;margin-top:5px;color:#879B82;">
                    {{ $fasilitas->kamars->count() }} Kamar
                </h2>
            </div>

        </div>

    </div>

    <div class="form-card">

        <h3 style="margin-bottom:15px;">Deskripsi Fasilitas</h3>

        <p style="font-size:13px;color:#777;line-height:1.8;">
            {{ $fasilitas->deskripsi ?: 'Belum ada deskripsi fasilitas.' }}
        </p>

    </div>

    <div class="form-card">

        <h3 style="margin-bottom:18px;">
            Kamar yang Menggunakan Fasilitas Ini
        </h3>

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
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>{{ $kamar->nomor_kamar }}</strong>
                                </td>

                                <td>
                                    Rp{{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="badge status-{{ $kamar->status_kamar }}">
                                        {{ ucfirst($kamar->status_kamar) }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('pemilik.kamar.show', $kamar->id_kamar) }}"
                                        style="color:#667F63;text-decoration:none;font-size:12px;font-weight:600;">
                                        Detail Kamar
                                    </a>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>
                </table>

            </div>

        @else

            <div style="text-align:center;padding:30px;color:#888;">
                <div style="font-size:35px;margin-bottom:10px;">◇</div>
                <p style="font-size:13px;">
                    Fasilitas ini belum dihubungkan dengan kamar mana pun.
                </p>
            </div>

        @endif

    </div>

    <div class="form-card">

        <h3 style="color:#B83232;margin-bottom:10px;">
            Hapus Fasilitas
        </h3>

        <p style="font-size:12px;color:#888;margin-bottom:18px;">
            Fasilitas yang masih digunakan oleh kamar tidak dapat dihapus.
        </p>

        <form action="{{ route('pemilik.fasilitas.destroy', $fasilitas->id_fasilitas) }}" method="POST"
            onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn-danger">
                Hapus Fasilitas
            </button>
        </form>

    </div>

@endsection