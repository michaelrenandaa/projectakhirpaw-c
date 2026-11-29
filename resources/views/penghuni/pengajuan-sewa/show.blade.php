@extends('layouts.penghuni')

@section('title', 'Detail Pengajuan Sewa')
@section('page-heading', 'Detail Pengajuan Sewa')

@section('content')

    @php
        $pengajuan = $pengajuanSewa;
        $status = $pengajuan->status_pengajuan;

        $statusLabels = [
            'menunggu_persetujuan' => 'Menunggu Persetujuan',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'dibatalkan' => 'Dibatalkan',
        ];

        $statusLabel = $statusLabels[$status] ?? $status;
        $kamar = $pengajuan->kamar;
        $sewa = $pengajuan->sewa;
    @endphp

    <div class="resident-rental-detail-page">

        <div class="resident-rental-detail-heading">
            <div>
                <h2>Detail Pengajuan Sewa</h2>
                <p>Informasi lengkap permintaan penyewaan kamar kamu.</p>
            </div>

            <a href="{{ route('penghuni.pengajuan-sewa.index') }}" class="resident-reset-button">
                Kembali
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

        <div class="resident-invoice-status rental-detail-status">

            <div>
                <span class="resident-overline">STATUS PENGAJUAN</span>

                <h3>{{ $statusLabel }}</h3>

                <small>
                    Diajukan pada
                    {{ $pengajuan->created_at?->format('d/m/Y H:i') ?? '-' }}
                </small>
            </div>

            <span class="resident-status-badge status-{{ $status }}">
                {{ $statusLabel }}
            </span>

        </div>

        <div class="rental-detail-grid">

            <div class="resident-panel rental-detail-card">

                <div class="rental-detail-card-heading">
                    <h3>Informasi Kamar</h3>
                </div>

                @if($kamar?->foto_kamar)
                    <div class="rental-detail-image">
                        <img src="{{ asset('storage/' . $kamar->foto_kamar) }}" alt="Foto Kamar {{ $kamar->nomor_kamar }}">
                    </div>
                @endif

                <div class="rental-room-info-grid">

                    <div>
                        <small>Nomor Kamar</small>
                        <strong>{{ $kamar->nomor_kamar ?? '-' }}</strong>
                    </div>

                    <div>
                        <small>Harga Per Bulan</small>
                        <strong>
                            Rp{{ number_format((float) $pengajuan->harga_per_bulan, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div>
                        <small>Luas Kamar</small>
                        <strong>
                            {{ $kamar?->luas_kamar ? $kamar->luas_kamar . ' m²' : '-' }}
                        </strong>
                    </div>

                    <div>
                        <small>Status Kamar Saat Ini</small>
                        <strong>
                            {{ $kamar
        ? ucfirst(str_replace('_', ' ', $kamar->status_kamar))
        : '-'
                            }}
                        </strong>
                    </div>

                </div>

                @if($kamar?->deskripsi)
                    <div class="rental-detail-description">
                        <small>Deskripsi Kamar</small>
                        <p>{{ $kamar->deskripsi }}</p>
                    </div>
                @endif

            </div>

            <div class="resident-panel rental-detail-card">

                <div class="rental-detail-card-heading">
                    <h3>Fasilitas Kamar</h3>
                    <p>Fasilitas yang tersedia pada kamar.</p>
                </div>

                <div class="rental-detail-facilities">

                    @if($kamar)

                        @forelse($kamar->fasilitas->where('status_fasilitas', 'aktif') as $fasilitas)

                            <div class="rental-detail-facility">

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

                            <div class="resident-empty rental-detail-empty">
                                Belum ada fasilitas yang terdaftar.
                            </div>

                        @endforelse

                    @else

                        <div class="resident-empty rental-detail-empty">
                            Informasi fasilitas tidak tersedia.
                        </div>

                    @endif

                </div>

            </div>

            <div class="resident-panel rental-detail-card">

                <div class="rental-detail-card-heading">
                    <h3>Rencana Masa Sewa</h3>
                    <p>Periode penyewaan kamar yang kamu ajukan.</p>
                </div>

                <div class="rental-detail-info-grid">

                    <div>
                        <small>Tanggal Mulai</small>
                        <strong>
                            {{ $pengajuan->tanggal_mulai
        ? \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->format('d F Y')
        : '-'
                            }}
                        </strong>
                    </div>

                    <div>
                        <small>Rencana Tanggal Selesai</small>
                        <strong>
                            {{ $pengajuan->tanggal_selesai_rencana
        ? \Carbon\Carbon::parse($pengajuan->tanggal_selesai_rencana)->format('d F Y')
        : '-'
                            }}
                        </strong>
                    </div>

                    <div>
                        <small>Durasi Sewa</small>
                        <strong>{{ $pengajuan->durasi_bulan }} Bulan</strong>
                    </div>

                    <div>
                        <small>Harga Per Bulan</small>
                        <strong>
                            Rp{{ number_format((float) $pengajuan->harga_per_bulan, 0, ',', '.') }}
                        </strong>
                    </div>

                </div>

            </div>

            <div class="resident-panel rental-detail-card">

                <div class="rental-detail-card-heading">
                    <h3>Estimasi Biaya Sewa</h3>
                    <p>Perkiraan total biaya penyewaan kamar.</p>
                </div>

                <div class="rental-cost-list">

                    <div>
                        <span>Harga Per Bulan</span>
                        <strong>
                            Rp{{ number_format((float) $pengajuan->harga_per_bulan, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div>
                        <span>Durasi Sewa</span>
                        <strong>{{ $pengajuan->durasi_bulan }} Bulan</strong>
                    </div>

                    <div class="rental-cost-total">
                        <span>Estimasi Total Pembayaran</span>
                        <strong>
                            Rp{{ number_format((float) $pengajuan->estimasi_total, 0, ',', '.') }}
                        </strong>
                    </div>

                </div>

            </div>

            <div class="resident-panel rental-detail-card">

                <div class="rental-detail-card-heading">
                    <h3>Persetujuan Syarat Sewa</h3>
                </div>

                @if($pengajuan->syarat_disetujui)

                    <span class="resident-status-badge status-berhasil">
                        ✓ Syarat dan ketentuan telah disetujui
                    </span>

                    @if($pengajuan->syarat_disetujui_pada)
                        <p class="rental-detail-note">
                            Disetujui pada:
                            {{ \Carbon\Carbon::parse($pengajuan->syarat_disetujui_pada)->format('d/m/Y H:i') }}
                        </p>
                    @endif

                @else

                    <span class="resident-status-badge status-menunggu_persetujuan">
                        Belum disetujui
                    </span>

                @endif

            </div>

            <div class="resident-panel rental-detail-card">

                <div class="rental-detail-card-heading">
                    <h3>Catatan Pengajuan</h3>
                </div>

                <p class="rental-detail-note">
                    {{ $pengajuan->catatan ?: 'Tidak ada catatan tambahan.' }}
                </p>

            </div>

            @if($pengajuan->diproses_oleh)

                <div class="resident-panel rental-detail-card">

                    <div class="rental-detail-card-heading">
                        <h3>Informasi Persetujuan</h3>
                    </div>

                    <div class="rental-detail-info-grid">

                        <div>
                            <small>Diproses Oleh</small>
                            <strong>
                                {{ $pengajuan->pemroses->name ?? 'Pemilik Kos' }}
                            </strong>
                        </div>

                        <div>
                            <small>Waktu Pemrosesan</small>
                            <strong>
                                {{ $pengajuan->diproses_pada
                ? \Carbon\Carbon::parse($pengajuan->diproses_pada)->format('d/m/Y H:i')
                : '-'
                                    }}
                            </strong>
                        </div>

                    </div>

                </div>

            @endif

            @if($sewa)

                <div class="resident-panel rental-detail-card">

                    <div class="rental-detail-card-heading">
                        <h3>Informasi Penyewaan</h3>
                    </div>

                    <div class="rental-detail-info-grid">

                        <div>
                            <small>ID Sewa</small>
                            <strong>{{ $sewa->id_sewa }}</strong>
                        </div>

                        <div>
                            <small>Status Sewa</small>
                            <strong>
                                {{ ucfirst(str_replace('_', ' ', $sewa->status_sewa)) }}
                            </strong>
                        </div>

                        <div>
                            <small>Tanggal Mulai</small>
                            <strong>
                                {{ $sewa->tanggal_mulai
                ? \Carbon\Carbon::parse($sewa->tanggal_mulai)->format('d/m/Y')
                : '-'
                                    }}
                            </strong>
                        </div>

                        <div>
                            <small>Tanggal Selesai</small>
                            <strong>
                                {{ $sewa->tanggal_selesai
                ? \Carbon\Carbon::parse($sewa->tanggal_selesai)->format('d/m/Y')
                : '-'
                                    }}
                            </strong>
                        </div>

                    </div>

                </div>

            @endif

        </div>

        @if($status === 'ditolak')

            <div class="resident-rental-rejection-detail">
                <strong>Pengajuan Sewa Ditolak</strong>

                <p>
                    {{ $pengajuan->alasan_penolakan
                ?: 'Pemilik kos belum memberikan alasan penolakan.'
                        }}
                </p>
            </div>

        @endif

        @if($sewa)

            <div class="resident-panel rental-detail-card rental-invoice-section">

                <div class="rental-detail-card-heading">
                    <h3>Tagihan Pembayaran Awal</h3>
                    <p>Daftar tagihan yang diterbitkan untuk penyewaan ini.</p>
                </div>

                <div class="rental-invoice-list">

                    @forelse($sewa->tagihans as $tagihan)

                        <div class="rental-invoice-item">

                            <div class="rental-invoice-info">

                                <strong>{{ $tagihan->kode_tagihan }}</strong>

                                <small>
                                    Jatuh tempo:
                                    {{ $tagihan->tanggal_jatuh_tempo
                        ? \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->format('d/m/Y')
                        : '-'
                                            }}
                                </small>

                            </div>


                            <div class="rental-invoice-action">

                                <strong>
                                    Rp{{ number_format((float) $tagihan->jumlah_tagihan, 0, ',', '.') }}
                                </strong>

                                <span class="resident-status-badge status-{{ $tagihan->status_tagihan }}">
                                    {{ ucfirst(str_replace('_', ' ', $tagihan->status_tagihan)) }}
                                </span>

                                <a href="{{ route('penghuni.tagihan.show', $tagihan) }}" class="resident-detail-button">
                                    Lihat Tagihan
                                </a>

                            </div>

                        </div>

                    @empty

                        <div class="resident-empty rental-detail-empty">
                            Belum ada tagihan pembayaran.
                        </div>

                    @endforelse

                </div>

            </div>

        @endif


    </div>

@endsection