@extends('layouts.pemilik')

@section('title', 'Manajemen Kamar')

@section('content')

    <div class="page-heading">
        <h1>Manajemen Kamar</h1>
        <p>Kelola informasi, fasilitas, harga, dan ketersediaan kamar Kostify.</p>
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
            <strong>Daftar Kamar</strong>
            <p style="font-size:12px;color:#888;margin-top:5px;">
                Berikut seluruh kamar yang terdaftar.
            </p>
        </div>

        <a href="{{ route('pemilik.kamar.create') }}" class="btn-green">
            + Tambah Kamar
        </a>
    </div>

    <form method="GET" action="{{ route('pemilik.kamar.index') }}" class="filter-form">

        <input type="text" name="q" placeholder="Cari nomor kamar..." value="{{ request('q') }}">

        <select name="status">
            <option value="">Semua Status</option>
            <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>
                Tersedia
            </option>
            <option value="terisi" {{ request('status') == 'terisi' ? 'selected' : '' }}>
                Terisi
            </option>
            <option value="perbaikan" {{ request('status') == 'perbaikan' ? 'selected' : '' }}>
                Dalam Perbaikan
            </option>
        </select>

        <button type="submit" class="btn-green">
            Cari
        </button>

        <a href="{{ route('pemilik.kamar.index') }}" class="btn-secondary">
            Reset
        </a>

    </form>

    <div class="card">

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nomor Kamar</th>
                        <th>Harga / Bulan</th>
                        <th>Fasilitas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($kamars as $kamar)

                        <tr>
                            <td>
                                @if($kamar->foto_kamar)
                                    <img src="{{ asset('storage/' . $kamar->foto_kamar) }}" class="room-image"
                                        alt="Foto {{ $kamar->nomor_kamar }}">
                                @else
                                    <div class="room-image"
                                        style="background:#EAF0E8;display:flex;align-items:center;justify-content:center;">
                                        🏠
                                    </div>
                                @endif
                            </td>

                            <td>
                                <strong>{{ $kamar->nomor_kamar }}</strong>
                            </td>

                            <td>
                                Rp{{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $kamar->fasilitas_count }} Fasilitas
                            </td>

                            <td>
                                <span class="badge status-{{ $kamar->status_kamar }}">
                                    {{ ucfirst($kamar->status_kamar) }}
                                </span>
                            </td>

                            <td>
                                <div class="action-links">

                                    <a href="{{ route('pemilik.kamar.show', $kamar->id_kamar) }}" class="btn-detail">
                                        Detail
                                    </a>

                                    <a href="{{ route('pemilik.kamar.edit', $kamar->id_kamar) }}" class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('pemilik.kamar.destroy', $kamar->id_kamar) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" style="text-align:center;padding:35px;color:#888;">
                                Belum ada data kamar.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $kamars->links() }}
        </div>

    </div>

@endsection