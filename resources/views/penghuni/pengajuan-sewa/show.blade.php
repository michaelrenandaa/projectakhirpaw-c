@extends('layouts.penghuni')

@section('title', 'Detail Pengajuan Sewa')
@section('page-heading', 'Detail Pengajuan Sewa')

@section('content')

    <div class="resident-rental-detail-heading">
        <div>
            <h2>Detail Pengajuan Sewa</h2>
            <p>Informasi lengkap permintaan penyewaan kamar kamu.</p>
        </div>

        <a href="{{ route('penghuni.pengajuan-sewa.index') }}" class="resident-reset-button">
            ← Kembali
        </a>
    </div>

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

    <div class="resident-invoice-status">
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

    <div class="resident-panel">
        <h3 class="rental-detail-title">Informasi Kamar</h3>

        @if($kamar?->foto_kamar)
            <div class="rental-detail-image">
                <img src="{{ asset('storage/' . $kamar->foto_kamar) }}" alt="Foto Kamar {{ $kamar->nomor_kamar }}">
            </div>
        @endif

        <div class="resident-invoice-detail-grid">
            <div>
                <small>Nomor Kamar</small>
                <strong>{{ $kamar->nomor_kamar ?? '-' }}</strong>
            </div>

            <div>
                <small>Harga Per Bulan</small>
                <strong>
                    Rp{{ number_format($pengajuan->harga_per_bulan, 0, ',', '.') }}
                </strong>
            </div>

            <div>
                <small>Luas Kamar</small>
                <strong>{{ $kamar->luas_kamar ?? '-' }} m²</strong>
            </div>

            <div>
                <small>Status Kamar Saat Ini</small>
                <strong>
                    {{ $kamar
        ? ucfirst(str_replace('_', ' ', $kamar->status_kamar))
        : '-' }}
                </strong>
            </div>
        </div>

        @if($kamar?->deskripsi)
            <div class="invoice-description">
                <small>Deskripsi Kamar</small>
                <p>{{ $kamar->deskripsi }}</p>
            </div>
        @endif
    </div>

    <div class="resident-panel">
        <h3 class="rental-detail-title">Fasilitas Kamar</h3>

        <div class="resident-facility-grid">
            @if($kamar)
                @forelse($kamar->fasilitas->where('status_fasilitas', 'aktif') as $fasilitas)
                    <div class="resident-facility-card">

                        @if($fasilitas->ikon)
                            <span class="resident-facility-icon">
                                {{ $fasilitas->ikon }}
                            </span>
                        @elseif($fasilitas->foto_fasilitas)
                            <img src="{{ asset('storage/' . $fasilitas->foto_fasilitas) }}" alt="{{ $fasilitas->nama_fasilitas }}">
                        @else
                            <span class="resident-facility-icon">✓</span>
                        @endif

                        <div>
                            <strong>{{ $fasilitas->nama_fasilitas }}</strong>
                            <small>{{ $fasilitas->kategori ?? 'Fasilitas Kamar' }}</small>
                        </div>
                    </div>
                @empty
                    <div class="resident-empty">
                        Belum ada fasilitas yang terdaftar.
                    </div>
                @endforelse
            @else
                <div class="resident-empty">
                    Informasi fasilitas tidak tersedia.
                </div>
            @endif
        </div>

    <div class="resident-panel">
        <h3 class="rental-detail-title">Rencana Masa Sewa</h3>

        <div class="resident-invoice-detail-grid">
            <div>
                <small>Tanggal Mulai</small>
                <strong>
                    {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->format('d F Y') }}
                </strong>
            </div>

            <div>
                <small>Rencana Tanggal Selesai</small>
                <strong>
                    {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai_rencana)->format('d F Y') }}
                </strong>
            </div>

            <div>
                <small>Durasi Sewa</small>
                <strong>{{ $pengajuan->durasi_bulan }} Bulan</strong>
            </div>

            <div>
                <small>Harga Per Bulan</small>
                <strong>
                    Rp{{ number_format($pengajuan->harga_per_bulan, 0, ',', '.') }}
                </strong>
            </div>
        </div>
    </div>

    <div class="resident-panel">
        <h3 class="rental-detail-title">Estimasi Biaya Sewa</h3>

        <div class="invoice-total-row">
            <span>Harga Per Bulan</span>
            <strong>
                Rp{{ number_format($pengajuan->harga_per_bulan, 0, ',', '.') }}
            </strong>
        </div>

        <div class="invoice-total-row">
            <span>Durasi Sewa</span>
            <strong>{{ $pengajuan->durasi_bulan }} Bulan</strong>
        </div>

        <div class="invoice-total-final">
            <span>Estimasi Total Pembayaran</span>
            <strong>
                Rp{{ number_format($pengajuan->estimasi_total, 0, ',', '.') }}
            </strong>
        </div>
    </div>

    <div class="resident-panel">
        <h3 class="rental-detail-title">Persetujuan Syarat Sewa</h3>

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

    <div class="resident-panel">
        <h3 class="rental-detail-title">Catatan Pengajuan</h3>

        <p class="rental-detail-note">
            {{ $pengajuan->catatan ?: 'Tidak ada catatan tambahan.' }}
        </p>
    </div>

    @if($pengajuan->diproses_oleh)
        <div class="resident-panel">
            <h3 class="rental-detail-title">Informasi Persetujuan</h3>

            <div class="resident-invoice-detail-grid">
                <div>
                    <small>Diproses Oleh</small>
                    <strong>{{ $pengajuan->pemroses->name ?? 'Pemilik Kos' }}</strong>
                </div>

                <div>
                    <small>Waktu Pemrosesan</small>
                    <strong>
                        {{ $pengajuan->diproses_pada
                ? \Carbon\Carbon::parse($pengajuan->diproses_pada)->format('d/m/Y H:i')
                : '-' }}
                    </strong>
                </div>
            </div>
        </div>
    @endif

    @if($status === 'ditolak')
        <div class="resident-rental-rejection-detail">
            <strong>Pengajuan Sewa Ditolak</strong>

            <p>
                {{ $pengajuan->alasan_penolakan
                ?: 'Pemilik kos belum memberikan alasan penolakan.' }}
            </p>
        </div>
    @endif

    @if($sewa)
        <div class="resident-panel">
            <h3 class="rental-detail-title">Informasi Penyewaan</h3>

            <div class="resident-invoice-detail-grid">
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
                        {{ \Carbon\Carbon::parse($sewa->tanggal_mulai)->format('d/m/Y') }}
                    </strong>
                </div>

                <div>
                    <small>Tanggal Selesai</small>
                    <strong>
                        {{ \Carbon\Carbon::parse($sewa->tanggal_selesai)->format('d/m/Y') }}
                    </strong>
                </div>
            </div>
        </div>

        <div class="resident-panel">
            <h3 class="rental-detail-title">Tagihan Pembayaran Awal</h3>

            @forelse($sewa->tagihans as $tagihan)

                <div class="resident-list-item">
                    <div>
                        <strong>{{ $tagihan->kode_tagihan }}</strong>

                        <small>
                            Jatuh tempo:
                            {{ $tagihan->tanggal_jatuh_tempo
                        ? \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->format('d/m/Y')
                        : '-' }}
                        </small>
                    </div>

                    <div class="resident-list-right">
                        <strong>
                            Rp{{ number_format($tagihan->jumlah_tagihan, 0, ',', '.') }}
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
                <div class="resident-empty">
                    Belum ada tagihan pembayaran.
                </div>
            @endforelse
        </div>
    @endif

    <div class="resident-complaint-status-info">

        @if($status === 'menunggu_persetujuan')
            <strong>Pengajuan Sedang Menunggu Persetujuan</strong>
            <p>
                Pengajuan sewa kamu sudah dikirim kepada pemilik kos.
                Silakan menunggu hasil pemeriksaan.
            </p>

        @elseif($status === 'disetujui')
            <strong>Pengajuan Sewa Disetujui!</strong>
            <p>
                Selamat! Pengajuan sewa kamu telah disetujui.
                Silakan periksa tagihan pembayaran awal yang diterbitkan.
            </p>

        @elseif($status === 'ditolak')
            <strong>Pengajuan Sewa Ditolak</strong>
            <p>
                Pengajuan sewa belum dapat disetujui.
                Silakan periksa alasan penolakan yang diberikan pemilik kos.
            </p>

        @else
            <strong>Pengajuan Sewa Dibatalkan</strong>
            <p>
                Pengajuan sewa ini telah dibatalkan.
            </p>
        @endif

    </div>

    <div class="resident-detail-bottom">
        <a href="{{ route('penghuni.pengajuan-sewa.index') }}" class="resident-back-link">
            ← Kembali ke Daftar Pengajuan Sewa
        </a>
    </div>

@endsection