@extends('layouts.penghuni')

@section('title', 'Keluhan Saya')
@section('page-heading', 'Keluhan Saya')

@section('content')

    <div class="room-page-heading">
        <div>
            <h2>Keluhan Saya</h2>
            <p>Sampaikan kendala atau keluhan terkait Kost Harmoni.</p>
        </div>

        <a href="{{ route('penghuni.keluhan.create') }}" class="resident-save-button resident-create-button">
            + Buat Keluhan
        </a>
    </div>

    @if(session('success'))
        <div class="resident-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="resident-alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="resident-stats">

        <div class="resident-stat-card">
            <div class="resident-stat-icon icon-survey">✉</div>
            <div>
                <span>Total Keluhan</span>
                <h2>{{ $totalKeluhan }}</h2>
            </div>
        </div>

        <div class="resident-stat-card">
            <div class="resident-stat-icon icon-bill">!</div>
            <div>
                <span>Menunggu</span>
                <h2>{{ $keluhanMenunggu }}</h2>
            </div>
        </div>

        <div class="resident-stat-card">
            <div class="resident-stat-icon icon-rental">↻</div>
            <div>
                <span>Diproses</span>
                <h2>{{ $keluhanDiproses }}</h2>
            </div>
        </div>

        <div class="resident-stat-card">
            <div class="resident-stat-icon icon-complaint">✓</div>
            <div>
                <span>Selesai</span>
                <h2>{{ $keluhanSelesai }}</h2>
            </div>
        </div>

    </div>

    <div class="resident-panel">
        <form action="{{ route('penghuni.keluhan.index') }}" method="GET" class="resident-history-filter">

            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau kategori keluhan...">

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

            <button type="submit" class="resident-filter-button">
                Cari
            </button>

            <a href="{{ route('penghuni.keluhan.index') }}" class="resident-reset-button">
                Reset
            </a>

        </form>
    </div>

    <div class="resident-section-heading">
        <div>
            <h3>Riwayat Keluhan</h3>
            <p>Pantau perkembangan setiap keluhan yang kamu kirim.</p>
        </div>
    </div>

    <div class="resident-panel">

        @forelse($keluhans as $keluhan)

            <div class="resident-complaint-item">

                <div class="resident-complaint-icon">
                    ✉
                </div>

                <div class="resident-complaint-content">

                    <div class="resident-complaint-top">
                        <div>
                            <h3>{{ $keluhan->judul }}</h3>

                            <small>
                                {{ ucfirst($keluhan->kategori) }}
                                •
                                {{ $keluhan->created_at->format('d/m/Y H:i') }}
                            </small>
                        </div>

                        <span class="resident-status-badge status-{{ $keluhan->status_keluhan }}">
                            {{ ucfirst($keluhan->status_keluhan) }}
                        </span>
                    </div>

                    <p>
                        {{ \Illuminate\Support\Str::limit($keluhan->deskripsi, 140) }}
                    </p>

                    <div class="resident-complaint-footer">
                        @if($keluhan->lampiran)
                            <small>
                                <icon name="paperclip" /> Ada lampiran
                            </small>
                        @else
                            <small>Tidak ada lampiran</small>
                        @endif

                        <a href="{{ route('penghuni.keluhan.show', $keluhan) }}">
                            Lihat Detail →
                        </a>
                    </div>

                </div>

            </div>

        @empty

            <div class="resident-empty">
                <div class="no-room-icon">✉</div>

                <h3>Belum Ada Keluhan</h3>

                <p>
                    Kamu belum pernah mengirim keluhan.
                    Klik tombol Buat Keluhan untuk menyampaikan kendala.
                </p>
            </div>

        @endforelse

        <div class="pagination-wrapper">
            {{ $keluhans->links() }}
        </div>

    </div>

@endsection