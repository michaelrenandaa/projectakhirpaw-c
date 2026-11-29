@extends('layouts.penghuni')

@section('title', 'Detail Keluhan')
@section('page-heading', 'Detail Keluhan')

@section('content')

    <div class="resident-complaint-detail-page">

        <div class="resident-complaint-detail-heading">
            <div>
                <h2>Detail Keluhan</h2>
                <p>Lihat informasi dan perkembangan penanganan keluhanmu.</p>
            </div>

            <a href="{{ route('penghuni.keluhan.index') }}" class="resident-reset-button">
                ← Kembali
            </a>
        </div>

        <div class="complaint-status-card">
            <div class="complaint-status-content">
                <span>STATUS KELUHAN</span>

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

            <span class="complaint-status-badge status-{{ $keluhan->status_keluhan }}">
                {{ ucfirst($keluhan->status_keluhan) }}
            </span>
        </div>

        <div class="resident-panel complaint-detail-card">

            <div class="complaint-card-heading">
                <h3>Informasi Keluhan</h3>
                <p>Informasi mengenai laporan yang telah kamu kirim.</p>
            </div>

            <div class="complaint-info-grid">

                <div class="complaint-info-item">
                    <small>Judul Keluhan</small>
                    <strong>{{ $keluhan->judul }}</strong>
                </div>

                <div class="complaint-info-item">
                    <small>Kategori</small>
                    <strong>{{ ucfirst($keluhan->kategori) }}</strong>
                </div>

                <div class="complaint-info-item">
                    <small>Nama Penghuni</small>
                    <strong>{{ $keluhan->user->name ?? '-' }}</strong>
                </div>

                <div class="complaint-info-item">
                    <small>Nomor Kamar</small>
                    <strong>
                        {{ $keluhan->sewa?->pengajuanSewa?->kamar?->nomor_kamar ?? '-' }}
                    </strong>
                </div>

            </div>

            <div class="complaint-description-box">
                <small>Deskripsi Keluhan</small>
                <p>{{ $keluhan->deskripsi }}</p>
            </div>

        </div>

        <div class="complaint-detail-two-column">

            <div class="resident-panel complaint-detail-card">

                <div class="complaint-card-heading">
                    <h3>Lampiran Keluhan</h3>
                    <p>Foto atau dokumen pendukung laporan.</p>
                </div>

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

                    <div class="complaint-attachment-layout">

                        @if($isImage)

                            <div class="complaint-attachment-preview">
                                <img src="{{ asset('storage/' . $keluhan->lampiran) }}" alt="Lampiran keluhan">
                            </div>

                            <div class="complaint-attachment-info">
                                <div>
                                    <strong>Foto Lampiran</strong>
                                    <small>Gambar pendukung keluhan</small>
                                </div>

                                <a href="{{ asset('storage/' . $keluhan->lampiran) }}" target="_blank" rel="noopener noreferrer"
                                    class="complaint-attachment-button">
                                    Lihat Lampiran
                                </a>
                            </div>

                        @else

                            <div class="complaint-document-preview">
                                <div class="complaint-document-icon">PDF</div>

                                <div class="complaint-document-text">
                                    <strong>Dokumen Lampiran</strong>
                                    <small>Dokumen pendukung berformat PDF</small>
                                </div>

                                <a href="{{ asset('storage/' . $keluhan->lampiran) }}" target="_blank" rel="noopener noreferrer"
                                    class="complaint-attachment-button">
                                    Lihat Lampiran
                                </a>
                            </div>

                        @endif

                    </div>

                @else

                    <div class="complaint-empty-card">
                        <div class="complaint-empty-symbol">—</div>
                        <strong>Tidak Ada Lampiran</strong>
                        <p>Tidak ada foto atau dokumen pendukung.</p>
                    </div>

                @endif

            </div>

            <div class="resident-panel complaint-detail-card">

                <div class="complaint-card-heading">
                    <h3>Tanggapan Pemilik Kos</h3>
                    <p>Balasan pemilik kos terkait keluhanmu.</p>
                </div>

                @if($keluhan->tanggapan)

                        <div class="complaint-response-card">

                            <div class="complaint-response-header">

                                <div class="complaint-response-avatar">P</div>

                                <div class="complaint-response-identity">
                                    <strong>
                                        {{ $keluhan->penanggap->name ?? 'Pemilik Kos' }}
                                    </strong>

                                    <small>
                                        {{ $keluhan->ditanggapi_pada
                    ? \Carbon\Carbon::parse($keluhan->ditanggapi_pada)->format('d/m/Y H:i')
                    : '-'
                                                        }}
                                    </small>
                                </div>

                                <span class="complaint-response-label">
                                    Tanggapan
                                </span>

                            </div>

                            <div class="complaint-response-message">
                                <p>{{ $keluhan->tanggapan }}</p>
                            </div>

                        </div>

                @else

                    <div class="complaint-empty-card">
                        <div class="complaint-empty-symbol">✉</div>
                        <strong>Belum Ada Tanggapan</strong>
                        <p>
                            Pemilik kos belum memberikan tanggapan.
                            Silakan periksa kembali halaman ini nanti.
                        </p>
                    </div>

                @endif

            </div>

        </div>

        <div class="complaint-progress-card">

            <div class="complaint-progress-indicator"></div>

            <div>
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

        </div>

        <div class="resident-detail-bottom">
            <a href="{{ route('penghuni.keluhan.index') }}" class="resident-back-link">
                Kembali ke Daftar Keluhan
            </a>
        </div>

    </div>

@endsection