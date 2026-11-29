@extends('layouts.penghuni')

@section('title', 'Pengajuan Survei')
@section('page-heading', 'Pengajuan Survei')

@section('content')

    <div class="resident-survey-index-page">

        <div class="room-page-heading">
            <div>
                <h2>Pengajuan Survei Saya</h2>
                <p>Ajukan jadwal kunjungan untuk melihat kamar Kostify.</p>
            </div>

            <a href="{{ route('penghuni.survei.create') }}" class="resident-save-button resident-create-button">
                Ajukan Survei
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
                <h3>Riwayat Pengajuan Survei</h3>
                <p>Pantau jadwal dan status pengajuan survei kamu.</p>
            </div>
        </div>

        <div class="resident-survey-list">

            @forelse($pengajuanSurveis as $survei)

                @php
                    $statusLabels = [
                        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ];

                    $statusLabel = $statusLabels[$survei->status_survei]
                        ?? ucfirst(str_replace('_', ' ', $survei->status_survei));
                @endphp

                <div class="resident-survey-item">

                    <div class="resident-survey-content">

                        <div class="resident-survey-heading">

                            <div class="resident-survey-room">
                                <h3>
                                    Kamar {{ $survei->kamar->nomor_kamar ?? '-' }}
                                </h3>

                                <small>
                                    Diajukan pada
                                    {{ $survei->created_at?->format('d/m/Y') ?? '-' }}
                                </small>
                            </div>

                            <span class="resident-status-badge status-{{ $survei->status_survei }}">
                                {{ $statusLabel }}
                            </span>

                        </div>

                        <div class="resident-survey-information">

                            <div>
                                <small>Tanggal Survei</small>

                                <strong>
                                    {{ $survei->tanggal_survei
                ? \Carbon\Carbon::parse($survei->tanggal_survei)->format('d/m/Y')
                : '-'
                                                }}
                                </strong>
                            </div>

                            <div>
                                <small>Waktu Survei</small>

                                <strong>
                                    {{ $survei->waktu_survei
                ? substr($survei->waktu_survei, 0, 5)
                : '-'
                                                }}
                                </strong>
                            </div>

                        </div>

                        @if($survei->status_survei === 'ditolak' && $survei->alasan_penolakan)

                            <div class="resident-survey-rejection">
                                <strong>Alasan Penolakan</strong>
                                <p>{{ $survei->alasan_penolakan }}</p>
                            </div>

                        @endif

                        <div class="resident-survey-footer">

                            <a href="{{ route('penghuni.survei.show', $survei) }}" class="resident-survey-detail-link">
                                Lihat Detail
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="resident-empty survey-index-empty">
                    <h3>Belum Ada Pengajuan Survei</h3>
                    <p>Kamu belum mengajukan jadwal survei kamar.</p>
                </div>

            @endforelse

            @if($pengajuanSurveis->hasPages())
                <div class="pagination-wrapper">
                    {{ $pengajuanSurveis->links() }}
                </div>
            @endif

        </div>

    </div>

@endsection