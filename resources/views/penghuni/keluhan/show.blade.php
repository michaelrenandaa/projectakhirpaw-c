@extends('layouts.penghuni')

@section('title', 'Detail Keluhan')
@section('page-heading', 'Detail Keluhan')

@section('content')

    <div class="resident-complaint-detail-heading">
        <div>
            <h2>Detail Keluhan</h2>
            <p>Lihat informasi dan perkembangan penanganan keluhanmu.</p>
        </div>

        <a href="{{ route('penghuni.keluhan.index') }}" class="resident-reset-button">
            ← Kembali
        </a>
    </div>

    <div class="resident-invoice-status">
        <div>
            <span class="resident-overline">STATUS KELUHAN</span>

            <h3>
                @if($keluhan->status_keluhan === 'menunggu')
                    Menunggu Penanganan
                @elseif($keluhan->status_keluhan === 'diproses')
                    Sedang Diproses
                @else
                    Keluhan Selesai
                @endif
            </h3>

            <small>
                Dikirim pada
                {{ $keluhan->created_at?->format('d/m/Y H:i') ?? '-' }}
            </small>
        </div>

        <span class="resident-status-badge status-{{ $keluhan->status_keluhan }}">
            {{ ucfirst($keluhan->status_keluhan) }}
        </span>
    </div>

    <div class="resident-panel">
        <h3 class="complaint-detail-title">Informasi Keluhan</h3>

        <div class="resident-invoice-detail-grid">
            <div>
                <small>Judul Keluhan</small>
                <strong>{{ $keluhan->judul }}</strong>
            </div>

            <div>
                <small>Kategori</small>
                <strong>{{ ucfirst($keluhan->kategori) }}</strong>
            </div>

            <div>
                <small>Nama Penghuni</small>
                <strong>{{ $keluhan->user->name ?? '-' }}</strong>
            </div>

            <div>
                <small>Nomor Kamar</small>
                <strong>
                    {{ $keluhan->sewa?->pengajuanSewa?->kamar?->nomor_kamar ?? '-' }}
                </strong>
            </div>
        </div>

        <div class="complaint-detail-description">
            <small>Deskripsi Keluhan</small>
            <p>{{ $keluhan->deskripsi }}</p>
        </div>
    </div>

    <div class="resident-panel">
        <h3 class="complaint-detail-title">Lampiran Keluhan</h3>

        @if($keluhan->lampiran)

            @php
                $extension = strtolower(
                    pathinfo($keluhan->lampiran, PATHINFO_EXTENSION)
                );

                $isImage = in_array($extension, [
                    'jpg',
                    'jpeg',
                    'png',
                    'webp'
                ]);
            @endphp

            <div class="resident-complaint-attachment">

                @if($isImage)
                    <img src="{{ asset('storage/' . $keluhan->lampiran) }}" alt="Lampiran keluhan" class="resident-complaint-image">
                @else
                    <div class="resident-complaint-file">
                        <div class="attachment-icon">PDF</div>

                        <div>
                            <strong>Lampiran Keluhan</strong>
                            <small>Dokumen pendukung berformat PDF</small>
                        </div>
                    </div>
                @endif

                <a href="{{ asset('storage/' . $keluhan->lampiran) }}" target="_blank" rel="noopener noreferrer"
                    class="resident-detail-button">
                    Lihat Lampiran
                </a>
            </div>

        @else
            <div class="resident-empty">
                Tidak ada lampiran pada keluhan ini.
            </div>
        @endif
    </div>

    <div class="resident-panel">
        <h3 class="complaint-detail-title">Tanggapan Pemilik Kos</h3>

        @if($keluhan->tanggapan)

            <div class="resident-owner-response">
                <div class="response-heading">
                    <div class="response-avatar">P</div>

                    <div>
                        <strong>{{ $keluhan->penanggap->name ?? 'Pemilik Kos' }}</strong>
                        <small>
                            {{ $keluhan->ditanggapi_pada
                ? \Carbon\Carbon::parse($keluhan->ditanggapi_pada)->format('d/m/Y H:i')
                : '-' }}
                        </small>
                    </div>
                </div>

                <p>{{ $keluhan->tanggapan }}</p>
            </div>

        @else

            <div class="resident-response-empty">
                <div class="response-empty-icon">✉</div>

                <strong>Belum Ada Tanggapan</strong>

                <p>
                    Pemilik kos belum memberikan tanggapan.
                    Silakan periksa kembali halaman ini nanti.
                </p>
            </div>

        @endif
    </div>

    <div class="resident-complaint-status-info">

        @if($keluhan->status_keluhan === 'menunggu')
            <strong>Keluhan sedang menunggu pemeriksaan.</strong>
            <p>
                Keluhanmu sudah berhasil dikirim dan akan diperiksa
                oleh pemilik kos.
            </p>

        @elseif($keluhan->status_keluhan === 'diproses')
            <strong>Keluhan sedang ditangani.</strong>
            <p>
                Pemilik kos sedang menindaklanjuti kendala yang kamu laporkan.
            </p>

        @else
            <strong>Keluhan berhasil diselesaikan.</strong>
            <p>
                Keluhanmu telah ditangani oleh pemilik kos.
                Terima kasih telah menyampaikan laporan.
            </p>
        @endif

    </div>

    <div class="resident-detail-bottom">
        <a href="{{ route('penghuni.keluhan.index') }}" class="resident-back-link">
            ← Kembali ke Daftar Keluhan
        </a>
    </div>

@endsection