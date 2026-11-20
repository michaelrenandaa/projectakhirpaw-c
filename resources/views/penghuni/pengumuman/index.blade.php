@extends('layouts.penghuni')

@section('title', 'Pengumuman')
@section('page-heading', 'Pengumuman')

@section('content')

    <div class="room-page-heading">
        <div>
            <h2>Informasi Kost Harmoni</h2>
            <p>Temukan informasi dan pemberitahuan terbaru dari pemilik kos.</p>
        </div>
    </div>

    <div class="resident-stats">

        <div class="resident-stat-card">
            <div class="resident-stat-icon icon-survey">▧</div>
            <div>
                <span>Total Pengumuman</span>
                <h2>{{ $totalPengumuman }}</h2>
            </div>
        </div>

        <div class="resident-stat-card">
            <div class="resident-stat-icon icon-rental">★</div>
            <div>
                <span>Pengumuman Penting</span>
                <h2>{{ $pengumumanPenting }}</h2>
            </div>
        </div>

    </div>

    <div class="resident-panel">
        <form action="{{ route('penghuni.pengumuman.index') }}" method="GET" class="resident-announcement-filter">

            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau isi pengumuman...">

            <select name="kategori">
                <option value="">Semua Kategori</option>

                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>
                        {{ ucfirst($kategori) }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="resident-filter-button">
                Cari
            </button>

            <a href="{{ route('penghuni.pengumuman.index') }}" class="resident-reset-button">
                Reset
            </a>

        </form>
    </div>

    <div class="resident-section-heading">
        <div>
            <h3>Pengumuman Terbaru</h3>
            <p>Informasi yang telah dipublikasikan oleh pemilik kos.</p>
        </div>
    </div>

    <div class="resident-announcement-grid">

        @forelse($pengumumans as $pengumuman)

            <div class="resident-announcement-card">

                <div class="resident-announcement-card-image">
                    @if($pengumuman->gambar)
                        <img src="{{ asset('storage/' . $pengumuman->gambar) }}" alt="{{ $pengumuman->judul }}">
                    @else
                        <div class="resident-announcement-image-placeholder">
                            <span>INFO</span>
                        </div>
                    @endif

                    @if($pengumuman->is_pinned)
                        <span class="resident-pinned-badge">
                            ★ Penting
                        </span>
                    @endif
                </div>

                <div class="resident-announcement-card-content">

                    <div class="resident-announcement-meta">
                        <span>
                            {{ ucfirst($pengumuman->kategori) }}
                        </span>

                        <small>
                            {{ $pengumuman->tanggal_publish
                ? \Carbon\Carbon::parse($pengumuman->tanggal_publish)->format('d/m/Y')
                : '-' }}
                        </small>
                    </div>

                    <h3>{{ $pengumuman->judul }}</h3>

                    <p>
                        {{ \Illuminate\Support\Str::limit($pengumuman->isi, 130) }}
                    </p>

                    <div class="resident-announcement-card-footer">
                        <small>
                            Oleh {{ $pengumuman->pembuat->name ?? 'Pemilik Kos' }}
                        </small>

                        <a href="{{ route('penghuni.pengumuman.show', $pengumuman->id_pengumuman) }}">
                            Baca Selengkapnya →
                        </a>
                    </div>

                </div>

            </div>

        @empty

            <div class="resident-panel resident-announcement-empty">
                <div class="announcement-default-icon">INFO</div>

                <h3>Belum Ada Pengumuman</h3>

                <p>
                    Saat ini belum ada informasi terbaru dari pemilik kos.
                    Silakan periksa kembali nanti.
                </p>
            </div>

        @endforelse

    </div>

    <div class="pagination-wrapper">
        {{ $pengumumans->links() }}
    </div>

@endsection