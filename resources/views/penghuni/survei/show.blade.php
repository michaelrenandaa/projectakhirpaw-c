@extends('layouts.penghuni')

@section('title', 'Detail Pengajuan Survei')
@section('page-heading', 'Detail Pengajuan Survei')

@section('content')

    <div class="resident-survey-detail-heading">
        <div>
            <h2>Detail Pengajuan Survei</h2>
            <p>Informasi lengkap jadwal kunjungan kamar yang kamu ajukan.</p>
        </div>

        <a href="{{ route('penghuni.survei.index') }}" class="resident-reset-button">
            ← Kembali
        </a>
    </div>

    @php
        $statusLabels = [
            'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $status = $pengajuanSurvei->status_survei;
        $kamar = $pengajuanSurvei->kamar;
    @endphp

    <div class="resident-invoice-status">
        <div>
            <span class="resident-overline">STATUS PENGAJUAN</span>

            <h3>{{ $statusLabels[$status] ?? $status }}</h3>

            <small>
                Diajukan pada
                {{ $pengajuanSurvei->created_at?->format('d/m/Y H:i') ?? '-' }}
            </small>
        </div>

        <span class="resident-status-badge status-{{ $status }}">
            {{ $statusLabels[$status] ?? $status }}
        </span>
    </div>

    <div class="resident-panel">
        <h3 class="survey-detail-title">Informasi Kamar</h3>

        @if($kamar?->foto_kamar)
            <div class="survey-detail-image">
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
                    Rp{{ number_format($kamar->harga_per_bulan ?? 0, 0, ',', '.') }}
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
        <h3 class="survey-detail-title">Fasilitas Kamar</h3>

        @if($kamar)
            <div class="resident-facility-grid">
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
            </div>
        @endif
    </div>

    <div class="resident-panel">
        <h3 class="survey-detail-title">Jadwal Survei</h3>

        <div class="resident-invoice-detail-grid">
            <div>
                <small>Tanggal Survei</small>
                <strong>
                    {{ \Carbon\Carbon::parse($pengajuanSurvei->tanggal_survei)->format('d F Y') }}
                </strong>
            </div>

            <div>
                <small>Waktu Survei</small>
                <strong>
                    {{ $pengajuanSurvei->waktu_survei
        ? substr($pengajuanSurvei->waktu_survei, 0, 5)
        : '-' }}
                </strong>
            </div>
        </div>

        <div class="invoice-description">
            <small>Catatan dari Kamu</small>
            <p>{{ $pengajuanSurvei->catatan ?: 'Tidak ada catatan.' }}</p>
        </div>
    </div>

    @if($pengajuanSurvei->diproses_oleh)
        <div class="resident-panel">
            <h3 class="survey-detail-title">Informasi Konfirmasi</h3>

            <div class="resident-invoice-detail-grid">
                <div>
                    <small>Dikonfirmasi Oleh</small>
                    <strong>{{ $pengajuanSurvei->pemroses->name ?? 'Pemilik Kos' }}</strong>
                </div>

                <div>
                    <small>Waktu Konfirmasi</small>
                    <strong>
                        {{ $pengajuanSurvei->diproses_pada
                ? \Carbon\Carbon::parse($pengajuanSurvei->diproses_pada)->format('d/m/Y H:i')
                : '-' }}
                    </strong>
                </div>
            </div>
        </div>
    @endif

    @if($status === 'ditolak')
        <div class="resident-survey-rejection-detail">
            <strong>Pengajuan Survei Ditolak</strong>

            <p>
                {{ $pengajuanSurvei->alasan_penolakan
                ?: 'Pemilik kos belum memberikan alasan penolakan.' }}
            </p>
        </div>
    @endif

    <div class="resident-complaint-status-info">

        @if($status === 'menunggu_konfirmasi')
            <strong>Menunggu Konfirmasi Pemilik Kos</strong>

            <p>
                Pengajuan surveimu sudah berhasil dikirim.
                Silakan menunggu konfirmasi dari pemilik kos.
            </p>

        @elseif($status === 'disetujui')
            <strong>Jadwal Survei Disetujui!</strong>

            <p>
                Pemilik kos telah menyetujui permintaan surveimu.
                Silakan datang sesuai jadwal yang telah ditentukan.
            </p>

        @elseif($status === 'ditolak')
            <strong>Pengajuan Survei Ditolak</strong>

            <p>
                Pengajuan surveimu tidak dapat disetujui.
                Kamu bisa memilih kamar lain dan mengajukan survei kembali.
            </p>

        @elseif($status === 'selesai')
            <strong>Survei Telah Selesai</strong>

            <p>
                Kegiatan survei untuk kamar ini telah selesai dilakukan.
            </p>

        @else
            <strong>Pengajuan Dibatalkan</strong>

            <p>
                Pengajuan survei ini telah dibatalkan.
            </p>
        @endif

    </div>

    <div class="resident-detail-bottom">
        <a href="{{ route('penghuni.survei.index') }}" class="resident-back-link">
            ← Kembali ke Daftar Pengajuan Survei
        </a>
    </div>

@endsection