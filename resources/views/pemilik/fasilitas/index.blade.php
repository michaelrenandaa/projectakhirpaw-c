@extends('layouts.pemilik')

@section('title', 'Manajemen Fasilitas')

@section('content')

    <div class="page-heading">
        <h1>Manajemen Fasilitas</h1>
        <p>
            Kelola daftar fasilitas Kost Harmoni agar informasi
            fasilitas kamar selalu terorganisir.
        </p>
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
            <div class="stat-icon">▦</div>
            <div class="label">Total Fasilitas</div>
            <h2>{{ $totalFasilitas }}</h2>
            <small>Seluruh fasilitas terdaftar</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✓</div>
            <div class="label">Fasilitas Aktif</div>
            <h2>{{ $fasilitasAktif }}</h2>
            <small>Fasilitas tersedia</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon">×</div>
            <div class="label">Tidak Aktif</div>
            <h2>{{ $fasilitasTidakAktif }}</h2>
            <small>Fasilitas tidak digunakan</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⌂</div>
            <div class="label">Terhubung ke Kamar</div>
            <h2>{{ \App\Models\Fasilitas::has('kamars')->count() }}</h2>
            <small>Fasilitas yang digunakan kamar</small>
        </div>

    </div>

    <div class="page-actions">

        <div>
            <h3>Daftar Fasilitas</h3>
            <p style="font-size:12px;color:#888;margin-top:5px;">
                Berikut seluruh fasilitas Kost Harmoni.
            </p>
        </div>

        <a href="{{ route('pemilik.fasilitas.create') }}" class="btn-green">
            + Tambah Fasilitas
        </a>

    </div>

    <form method="GET" action="{{ route('pemilik.fasilitas.index') }}" class="filter-form">

        <input type="text" name="q" placeholder="Cari nama fasilitas..." value="{{ request('q') }}">

        <select name="kategori">
            <option value="">Semua Kategori</option>

            @foreach([
                    'Elektronik',
                    'Perabot',
                    'Sanitasi',
                    'Internet',
                    'Umum',
                    'Keamanan'
                ] as $kategori)

                <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>
                    {{ $kategori }}
                </option>

            @endforeach
        </select>

        <select name="status">
            <option value="">Semua Status</option>

            <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="tidak_aktif" {{ request('status') == 'tidak_aktif' ? 'selected' : '' }}>
                Tidak Aktif
            </option>
        </select>

        <button type="submit" class="btn-green">
            Cari
        </button>

        <a href="{{ route('pemilik.fasilitas.index') }}" class="btn-secondary">
            Reset
        </a>

    </form>

    <div class="card">

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Fasilitas</th>
                        <th>Nama Fasilitas</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Kamar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($fasilitasList as $item)

                        <tr>
                            <td>
                                {{ $loop->iteration + (($fasilitasList->currentPage() - 1) * $fasilitasList->perPage()) }}
                            </td>

                            <td>

                                @if($item->foto_fasilitas)

                                    <img src="{{ asset('storage/' . $item->foto_fasilitas) }}" class="facility-image"
                                        alt="{{ $item->nama_fasilitas }}">

                                @else

                                    <div class="facility-icon">
                                        {{ $item->ikon ?: '◇' }}
                                    </div>

                                @endif

                            </td>

                            <td>
                                <strong>{{ $item->nama_fasilitas }}</strong>
                            </td>

                            <td>{{ $item->kategori }}</td>

                            <td>
                                {{ Str::limit($item->deskripsi ?? '-', 40) }}
                            </td>

                            <td>
                                {{ $item->kamars_count }} Kamar
                            </td>

                            <td>
                                <span class="badge status-{{ $item->status_fasilitas }}">
                                    {{ ucfirst(str_replace('_', ' ', $item->status_fasilitas)) }}
                                </span>
                            </td>

                            <td>

                                <div class="action-links">

                                    <a href="{{ route('pemilik.fasilitas.show', $item->id_fasilitas) }}">
                                        Detail
                                    </a>

                                    <a href="{{ route('pemilik.fasilitas.edit', $item->id_fasilitas) }}">
                                        Edit
                                    </a>

                                    <form action="{{ route('pemilik.fasilitas.destroy', $item->id_fasilitas) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-danger">
                                            Hapus
                                        </button>
                                    </form>

                                </div>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" style="text-align:center;padding:35px;color:#888;">

                                <div style="font-size:30px;margin-bottom:10px;">
                                    ◇
                                </div>

                                Belum ada data fasilitas.

                                <p style="font-size:11px;margin-top:5px;">
                                    Klik Tambah Fasilitas untuk memasukkan fasilitas baru.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <div style="margin-top:20px;">
            {{ $fasilitasList->links() }}
        </div>

    </div>

@endsection