@extends('layouts.penghuni')

@section('title', 'Tagihan & Pembayaran')
@section('page-heading', 'Tagihan & Pembayaran')

@section('content')

    <div class="resident-bill-index-page">

        <div class="room-page-heading">
            <div>
                <h2>Tagihan Saya</h2>
                <p>Pantau tagihan dan pembayaran sewa kamar kamu.</p>
            </div>
        </div>

        <div class="bill-stats-grid">

            <div class="bill-stat-card">
                <span>Total Tagihan</span>
                <h2>{{ $totalTagihan }}</h2>
            </div>

            <div class="bill-stat-card">
                <span>Belum Lunas</span>
                <h2>{{ $tagihanBelumLunas }}</h2>
            </div>

            <div class="bill-stat-card">
                <span>Lunas</span>
                <h2>{{ $tagihanLunas }}</h2>
            </div>

            <div class="bill-stat-card">
                <span>Menunggu Verifikasi</span>
                <h2>{{ $pembayaranMenunggu }}</h2>
            </div>

        </div>

        <div class="bill-section-heading">
            <div>
                <h3>Riwayat Tagihan</h3>
                <p>Daftar seluruh tagihan penyewaan kamar kamu.</p>
            </div>

            <span>{{ $tagihans->total() }} Tagihan</span>
        </div>

        <div class="bill-list">

            @forelse($tagihans as $tagihan)

                @php
                    $totalTerbayar = $tagihan->pembayarans
                        ->where('status_pembayaran', 'berhasil')
                        ->sum('jumlah_bayar');

                    $totalMenunggu = $tagihan->pembayarans
                        ->where('status_pembayaran', 'menunggu_verifikasi')
                        ->sum('jumlah_bayar');

                    $sisaTagihan = max(
                        0,
                        (float) $tagihan->jumlah_tagihan
                        - (float) $totalTerbayar
                    );

                    $kamar = $tagihan->sewa?->pengajuanSewa?->kamar;

                    $statusLabel = ucfirst(
                        str_replace('_', ' ', $tagihan->status_tagihan)
                    );
                @endphp


                <div class="bill-card">

                    <div class="bill-card-header">

                        <div class="bill-card-code">
                            <span class="bill-overline">KODE TAGIHAN</span>

                            <h3>{{ $tagihan->kode_tagihan }}</h3>
                        </div>

                        <span class="bill-status-badge status-{{ $tagihan->status_tagihan }}">
                            {{ $statusLabel }}
                        </span>

                    </div>

                    <div class="bill-information-grid">

                        <div class="bill-information-item">
                            <small>Jenis Tagihan</small>
                            <strong>
                                {{ ucfirst(str_replace('_', ' ', $tagihan->jenis_tagihan)) }}
                            </strong>
                        </div>

                        <div class="bill-information-item">
                            <small>Nomor Kamar</small>
                            <strong>
                                {{ $kamar->nomor_kamar ?? '-' }}
                            </strong>
                        </div>

                        <div class="bill-information-item">
                            <small>Tanggal Jatuh Tempo</small>
                            <strong>
                                {{ $tagihan->tanggal_jatuh_tempo
                ? \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->format('d/m/Y')
                : '-'
                                            }}
                            </strong>
                        </div>

                    </div>

                    <div class="bill-payment-summary">

                        <div class="bill-payment-item">
                            <small>Total Tagihan</small>

                            <strong>
                                Rp{{ number_format($tagihan->jumlah_tagihan, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="bill-payment-item">
                            <small>Sudah Dibayar</small>

                            <strong class="bill-paid">
                                Rp{{ number_format($totalTerbayar, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="bill-payment-item">
                            <small>Sisa Tagihan</small>

                            <strong class="bill-remaining">
                                Rp{{ number_format($sisaTagihan, 0, ',', '.') }}
                            </strong>
                        </div>

                    </div>

                    @if($totalMenunggu > 0)

                        <div class="bill-pending-information">
                            <span>
                                Pembayaran Menunggu Verifikasi
                            </span>

                            <strong>
                                Rp{{ number_format($totalMenunggu, 0, ',', '.') }}
                            </strong>
                        </div>

                    @endif

                    <div class="bill-card-footer">

                        <div class="bill-published-date">
                            <small>Diterbitkan pada</small>

                            <strong>
                                {{ $tagihan->tanggal_terbit
                ? \Carbon\Carbon::parse($tagihan->tanggal_terbit)->format('d/m/Y')
                : '-'
                                            }}
                            </strong>
                        </div>

                        <a href="{{ route('penghuni.tagihan.show', $tagihan) }}" class="bill-detail-button">
                            Lihat Detail
                        </a>

                    </div>

                </div>

            @empty

                <div class="bill-empty-state">
                    <div class="bill-empty-icon">—</div>

                    <strong>Belum Ada Tagihan</strong>

                    <p>
                        Belum ada tagihan penyewaan kamar yang diterbitkan.
                    </p>
                </div>

            @endforelse

        </div>

        @if($tagihans->hasPages())
            <div class="bill-pagination">
                {{ $tagihans->links() }}
            </div>
        @endif

    </div>

@endsection