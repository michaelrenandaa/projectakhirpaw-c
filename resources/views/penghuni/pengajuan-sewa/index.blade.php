@extends('layouts.penghuni')

@section('title', 'Pengajuan Sewa')
@section('page-heading', 'Pengajuan Sewa')

@section('content')

    <div class="room-page-heading">
        <div>
            <h2>Pengajuan Sewa Saya</h2>
            <p>Pantau permintaan penyewaan kamar Kost Harmoni.</p>
        </div>

        <a href="{{ route('penghuni.pengajuan-sewa.create') }}" class="resident-save-button resident-create-button">
            + Ajukan Sewa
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

    <div class="resident-section-heading">
        <div>
            <h3>Riwayat Pengajuan Sewa</h3>
            <p>Daftar permintaan penyewaan kamar yang telah kamu kirim.</p>
        </div>
    </div>

    <div class="resident-panel">

        @forelse($pengajuanSewas as $pengajuan)

            @php
                $statusLabels = [
                    'menunggu_persetujuan' => 'Menunggu Persetujuan',
                    'disetujui' => 'Disetujui',
                    'ditolak' => 'Ditolak',
                    'dibatalkan' => 'Dibatalkan',
                ];

                $statusLabel = $statusLabels[$pengajuan->status_pengajuan]
                    ?? ucfirst(str_replace('_', ' ', $pengajuan->status_pengajuan));
            @endphp

            <div class="resident-rental-item">

                <div class="resident-rental-icon">
                    ▤
                </div>

                <div class="resident-rental-content">

                    <div class="resident-rental-heading">
                        <div>
                            <h3>
                                Kamar {{ $pengajuan->kamar->nomor_kamar ?? '-' }}
                            </h3>

                            <small>
                                Diajukan pada
                                {{ $pengajuan->created_at->format('d/m/Y') }}
                            </small>
                        </div>

                        <span class="resident-status-badge status-{{ $pengajuan->status_pengajuan }}">
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <div class="resident-rental-information">
                        <div>
                            <small>Tanggal Mulai</small>
                            <strong>
                                {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->format('d/m/Y') }}
                            </strong>
                        </div>

                        <div>
                            <small>Durasi Sewa</small>
                            <strong>{{ $pengajuan->durasi_bulan }} bulan</strong>
                        </div>

                        <div>
                            <small>Estimasi Total</small>
                            <strong>
                                Rp{{ number_format($pengajuan->estimasi_total, 0, ',', '.') }}
                            </strong>
                        </div>
                    </div>

                    @if($pengajuan->status_pengajuan === 'ditolak' && $pengajuan->alasan_penolakan)
                        <div class="resident-rental-rejection">
                            <strong>Alasan Penolakan</strong>
                            <p>{{ $pengajuan->alasan_penolakan }}</p>
                        </div>
                    @endif

                    <div class="resident-rental-footer">
                        <a href="{{ route('penghuni.pengajuan-sewa.show', $pengajuan) }}">
                            Lihat Detail →
                        </a>
                    </div>

                </div>

            </div>

        @empty

            <div class="resident-empty">
                <div class="no-room-icon">▤</div>

                <h3>Belum Ada Pengajuan Sewa</h3>

                <p>
                    Kamu belum pernah mengajukan penyewaan kamar.
                    Klik tombol Ajukan Sewa untuk memulai.
                </p>
            </div>

        @endforelse

        <div class="pagination-wrapper">
            {{ $pengajuanSewas->links() }}
        </div>

    </div>

@endsection