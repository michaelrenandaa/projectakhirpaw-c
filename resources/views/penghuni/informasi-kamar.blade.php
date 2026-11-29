@extends('layouts.penghuni')

@section('title', 'Informasi Kamar')
@section('page-heading', 'Informasi Kamar')

@section('content')

    <div class="resident-room-page">

        <div class="room-page-heading">
            <div>
                <h2>Kamar Saya</h2>
                <p>Lihat informasi kamar dan fasilitas yang tersedia.</p>
            </div>
        </div>


        @if($sewaTerbaru && $sewaTerbaru->pengajuanSewa?->kamar)

            @php
                $pengajuan = $sewaTerbaru->pengajuanSewa;
                $kamar = $pengajuan->kamar;

                $statusLabels = [
                    'menunggu_pembayaran' => 'Menunggu Pembayaran',
                    'menunggu_mulai' => 'Menunggu Mulai',
                    'aktif' => 'Sewa Aktif',
                    'berakhir' => 'Sewa Berakhir',
                    'dibatalkan' => 'Dibatalkan',
                ];

                $statusLabel = $statusLabels[$sewaTerbaru->status_sewa]
                    ?? ucfirst(str_replace('_', ' ', $sewaTerbaru->status_sewa));
            @endphp

            <div class="resident-room-status-card">

                <div>
                    <span class="resident-overline">STATUS PENYEWAAN</span>
                    <h3>{{ $statusLabel }}</h3>
                </div>

                <span class="resident-status-badge status-{{ $sewaTerbaru->status_sewa }}">
                    {{ $statusLabel }}
                </span>

            </div>

            <div class="resident-room-detail-card">

                @if($kamar->foto_kamar)

                    <div class="resident-room-image">
                        <img src="{{ asset('storage/' . $kamar->foto_kamar) }}" alt="Foto Kamar {{ $kamar->nomor_kamar }}">
                    </div>

                @else

                    <div class="resident-room-image resident-room-image-empty">
                        <span>Foto kamar belum tersedia</span>
                    </div>

                @endif

                <div class="resident-room-detail-content">

                    <span class="resident-overline">KAMAR SAYA</span>

                    <h2>Kamar {{ $kamar->nomor_kamar }}</h2>

                    <h3>
                        Rp{{ number_format((float) $sewaTerbaru->harga_per_bulan, 0, ',', '.') }}
                        <small>/ bulan</small>
                    </h3>

                    <p>
                        {{ $kamar->deskripsi ?: 'Tidak ada deskripsi kamar.' }}
                    </p>

                    <div class="resident-room-specs">

                        <div>
                            <small>Luas Kamar</small>
                            <strong>
                                {{ $kamar->luas_kamar ? $kamar->luas_kamar . ' m²' : '-' }}
                            </strong>
                        </div>

                        <div>
                            <small>Status Kamar</small>
                            <strong>
                                {{ ucfirst(str_replace('_', ' ', $kamar->status_kamar)) }}
                            </strong>
                        </div>

                    </div>

                </div>

            </div>

            <div class="resident-room-sections-grid">

                <div class="resident-room-section-card">

                    <div class="resident-room-section-heading">
                        <h3>Detail Masa Sewa</h3>
                        <p>Informasi periode penyewaan kamar kamu.</p>
                    </div>

                    <div class="resident-room-spec-card">

                        <div>
                            <small>Tanggal Mulai</small>
                            <strong>
                                {{ $sewaTerbaru->tanggal_mulai
                ? \Carbon\Carbon::parse($sewaTerbaru->tanggal_mulai)->format('d F Y')
                : '-'
                                            }}
                            </strong>
                        </div>

                        <div>
                            <small>Tanggal Selesai</small>
                            <strong>
                                {{ $sewaTerbaru->tanggal_selesai
                ? \Carbon\Carbon::parse($sewaTerbaru->tanggal_selesai)->format('d F Y')
                : '-'
                                            }}
                            </strong>
                        </div>

                        <div>
                            <small>Durasi Sewa</small>
                            <strong>{{ $sewaTerbaru->durasi_bulan }} Bulan</strong>
                        </div>

                        <div>
                            <small>Harga Per Bulan</small>
                            <strong>
                                Rp{{ number_format((float) $sewaTerbaru->harga_per_bulan, 0, ',', '.') }}
                            </strong>
                        </div>

                    </div>

                </div>

                <div class="resident-room-section-card">

                    <div class="resident-room-section-heading">
                        <h3>Fasilitas Kamar</h3>
                        <p>Fasilitas yang tersedia pada kamar kamu.</p>
                    </div>

                    <div class="resident-facility-grid">

                        @forelse($kamar->fasilitas->where('status_fasilitas', 'aktif') as $fasilitas)

                            <div class="resident-facility-card">

                                @if($fasilitas->ikon)

                                    <span class="resident-facility-icon">
                                        {{ $fasilitas->ikon }}
                                    </span>

                                @elseif($fasilitas->foto_fasilitas)

                                    <img src="{{ asset('storage/' . $fasilitas->foto_fasilitas) }}"
                                        alt="{{ $fasilitas->nama_fasilitas }}">

                                @else

                                    <span class="resident-facility-icon">✓</span>

                                @endif

                                <div>
                                    <strong>{{ $fasilitas->nama_fasilitas }}</strong>
                                    <small>
                                        {{ $fasilitas->kategori ?? 'Fasilitas Kamar' }}
                                    </small>
                                </div>

                            </div>

                        @empty

                            <div class="resident-empty">
                                Belum ada fasilitas yang terdaftar untuk kamar ini.
                            </div>

                        @endforelse

                    </div>

                </div>

            </div>

        @else

            <div class="resident-no-room">
                <h2>Belum Ada Informasi Kamar</h2>
                <p>
                    Informasi kamar akan ditampilkan setelah penyewaan kamar kamu tersedia.
                </p>
            </div>

        @endif

        <div class="resident-room-section-card resident-room-history-section">

            <div class="resident-room-section-heading">
                <h3>Riwayat Penyewaan</h3>
                <p>Daftar penyewaan kamar yang pernah kamu ajukan dan disetujui.</p>
            </div>

            <div class="resident-room-history">

                @forelse($riwayatSewa as $sewa)

                        @php
                            $kamarRiwayat = $sewa->pengajuanSewa?->kamar;
                        @endphp

                        <div class="resident-room-history-item">

                            <div>
                                <strong>
                                    Kamar {{ $kamarRiwayat->nomor_kamar ?? '-' }}
                                </strong>

                                <small>
                                    {{ $sewa->tanggal_mulai
                    ? \Carbon\Carbon::parse($sewa->tanggal_mulai)->format('d/m/Y')
                    : '-'
                                                    }}

                                    -

                                    {{ $sewa->tanggal_selesai
                    ? \Carbon\Carbon::parse($sewa->tanggal_selesai)->format('d/m/Y')
                    : '-'
                                                    }}
                                </small>
                            </div>

                            <span class="resident-status-badge status-{{ $sewa->status_sewa }}">
                                {{ ucfirst(str_replace('_', ' ', $sewa->status_sewa)) }}
                            </span>

                        </div>

                @empty

                    <div class="resident-empty">
                        Belum ada riwayat penyewaan kamar.
                    </div>

                @endforelse

            </div>

        </div>

    </div>

@endsection