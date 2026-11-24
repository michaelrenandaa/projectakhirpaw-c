@extends('layouts.penghuni')

@section('title', 'Tagihan & Pembayaran')
@section('page-heading', 'Tagihan & Pembayaran')

@section('content')

<div class="room-page-heading">
    <div>
        <h2>Tagihan Saya</h2>
        <p>Pantau tagihan dan pembayaran sewa kamar kamu.</p>
    </div>
</div>

{{-- RINGKASAN TAGIHAN --}}
<div class="resident-stats">

    <div class="resident-stat-card">
        <div class="resident-stat-icon icon-survey">▤</div>
        <div>
            <span>Total Tagihan</span>
            <h2>{{ $totalTagihan }}</h2>
        </div>
    </div>

    <div class="resident-stat-card">
        <div class="resident-stat-icon icon-bill">!</div>
        <div>
            <span>Belum Lunas</span>
            <h2>{{ $tagihanBelumLunas }}</h2>
        </div>
    </div>

    <div class="resident-stat-card">
        <div class="resident-stat-icon icon-rental">✓</div>
        <div>
            <span>Lunas</span>
            <h2>{{ $tagihanLunas }}</h2>
        </div>
    </div>

    <div class="resident-stat-card">
        <div class="resident-stat-icon icon-complaint">↻</div>
        <div>
            <span>Menunggu Verifikasi</span>
            <h2>{{ $pembayaranMenunggu }}</h2>
        </div>
    </div>

</div>

{{-- DAFTAR TAGIHAN --}}
<div class="resident-section-heading">
    <div>
        <h3>Riwayat Tagihan</h3>
        <p>Daftar seluruh tagihan penyewaan kamar kamu.</p>
    </div>
</div>

<div class="resident-panel">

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
        @endphp

        <div class="resident-invoice-card">

            <div class="invoice-top">
                <div>
                    <span class="resident-overline">KODE TAGIHAN</span>
                    <h3>{{ $tagihan->kode_tagihan }}</h3>
                </div>

                <span class="resident-status-badge status-{{ $tagihan->status_tagihan }}">
                    {{ ucfirst(str_replace('_', ' ', $tagihan->status_tagihan)) }}
                </span>
            </div>

            <div class="invoice-information">
                <div>
                    <small>Jenis Tagihan</small>
                    <strong>
                        {{ ucfirst(str_replace('_', ' ', $tagihan->jenis_tagihan)) }}
                    </strong>
                </div>

                <div>
                    <small>Nomor Kamar</small>
                    <strong>{{ $kamar->nomor_kamar ?? '-' }}</strong>
                </div>

                <div>
                    <small>Tanggal Jatuh Tempo</small>
                    <strong>
                        {{ $tagihan->tanggal_jatuh_tempo
                            ? \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->format('d/m/Y')
                            : '-' }}
                    </strong>
                </div>
            </div>

            <div class="invoice-payment-summary">
                <div>
                    <small>Total Tagihan</small>
                    <strong>
                        Rp{{ number_format($tagihan->jumlah_tagihan, 0, ',', '.') }}
                    </strong>
                </div>

                <div>
                    <small>Sudah Dibayar</small>
                    <strong>
                        Rp{{ number_format($totalTerbayar, 0, ',', '.') }}
                    </strong>
                </div>

                <div>
                    <small>Sisa Tagihan</small>
                    <strong class="invoice-remaining">
                        Rp{{ number_format($sisaTagihan, 0, ',', '.') }}
                    </strong>
                </div>
            </div>

            @if($totalMenunggu > 0)
                <p class="invoice-pending-note">
                    Rp{{ number_format($totalMenunggu, 0, ',', '.') }}
                    sedang menunggu verifikasi pemilik kos.
                </p>
            @endif

            <div class="invoice-card-footer">
                <small>
                    Diterbitkan:
                    {{ $tagihan->tanggal_terbit
                        ? \Carbon\Carbon::parse($tagihan->tanggal_terbit)->format('d/m/Y')
                        : '-' }}
                </small>

                <a href="{{ route('penghuni.tagihan.show', $tagihan) }}"
                   class="resident-detail-button">
                    Lihat Detail
                </a>
            </div>

        </div>

    @empty

        <div class="resident-empty">
            <div class="no-room-icon">▤</div>
            <strong>Belum Ada Tagihan</strong>
            <p>Tagihan pembayaran akan muncul setelah proses penyewaan kamar dibuat.</p>
        </div>

    @endforelse

    <div class="pagination-wrapper">
        {{ $tagihans->links() }}
    </div>

</div>

@endsection