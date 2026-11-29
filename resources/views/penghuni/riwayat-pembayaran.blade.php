@extends('layouts.penghuni')

@section('title', 'Riwayat Pembayaran')
@section('page-heading', 'Riwayat Pembayaran')

@section('content')

    <div class="room-page-heading">
        <div>
            <h2>Riwayat Pembayaran Saya</h2>
            <p>Pantau seluruh transaksi pembayaran sewa kamar kamu.</p>
        </div>
    </div>

    <div class="resident-stats">

        <div class="resident-stat-card">
            <div>
                <span>Total Transaksi</span>
                <h2>{{ $totalTransaksi }}</h2>
            </div>
        </div>

        <div class="resident-stat-card">
            <div>
                <span>Berhasil</span>
                <h2>{{ $transaksiBerhasil }}</h2>
            </div>
        </div>

        <div class="resident-stat-card">
            <div>
                <span>Menunggu Verifikasi</span>
                <h2>{{ $transaksiMenunggu }}</h2>
            </div>
        </div>

        <div class="resident-stat-card">
            <div>
                <span>Ditolak</span>
                <h2>{{ $transaksiDitolak }}</h2>
            </div>
        </div>

    </div>

    <form action="{{ route('penghuni.riwayat-pembayaran') }}" method="GET" class="resident-history-filter">

        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode pembayaran atau tagihan...">

        <select name="status">
            <option value="">Semua Status</option>

            <option value="menunggu_verifikasi" {{ request('status') == 'menunggu_verifikasi' ? 'selected' : '' }}>
                Menunggu Verifikasi
            </option>

            <option value="berhasil" {{ request('status') == 'berhasil' ? 'selected' : '' }}>
                Berhasil
            </option>

            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                Ditolak
            </option>
        </select>

        <select name="metode">
            <option value="">Semua Metode</option>

            <option value="transfer_bank" {{ request('metode') == 'transfer_bank' ? 'selected' : '' }}>
                Transfer Bank
            </option>

            <option value="tunai" {{ request('metode') == 'tunai' ? 'selected' : '' }}>
                Tunai
            </option>
        </select>

        <button type="submit" class="resident-filter-button">
            Cari
        </button>

        <a href="{{ route('penghuni.riwayat-pembayaran') }}" class="resident-reset-button">
            Reset
        </a>

    </form>

    <div class="resident-history-table-wrapper">

        <div class="resident-history-heading">
            <h3>Daftar Transaksi</h3>

            <span>
                {{ $riwayatPembayaran->total() }} transaksi
            </span>
        </div>

        <table class="resident-history-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Pembayaran</th>
                    <th>Kode Tagihan</th>
                    <th>Kamar</th>
                    <th>Jumlah Bayar</th>
                    <th>Metode</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($riwayatPembayaran as $index => $pembayaran)

                        @php
                            $tagihan = $pembayaran->tagihan;
                            $kamar = $tagihan?->sewa?->pengajuanSewa?->kamar;
                        @endphp

                        <tr>

                            <td>
                                {{ $riwayatPembayaran->firstItem() + $index }}
                            </td>

                            <td>
                                <strong>
                                    {{ $pembayaran->kode_pembayaran }}
                                </strong>
                            </td>

                            <td>
                                {{ $tagihan->kode_tagihan ?? '-' }}
                            </td>

                            <td>
                                {{ $kamar->nomor_kamar ?? '-' }}
                            </td>

                            <td>
                                <strong>
                                    Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                {{ $pembayaran->metode_pembayaran === 'transfer_bank'
                    ? 'Transfer Bank'
                    : 'Tunai' }}
                            </td>

                            <td>
                                {{ $pembayaran->dibayar_pada
                    ? \Carbon\Carbon::parse($pembayaran->dibayar_pada)->format('d/m/Y H:i')
                    : '-' }}
                            </td>

                            <td>
                                <span class="resident-status-badge status-{{ $pembayaran->status_pembayaran }}">
                                    {{ ucfirst(str_replace('_', ' ', $pembayaran->status_pembayaran)) }}
                                </span>
                            </td>

                            <td>
                                @if($tagihan)
                                    <a href="{{ route('penghuni.tagihan.show', $tagihan) }}" class="resident-detail-button">
                                        Detail
                                    </a>
                                @else
                                    -
                                @endif
                            </td>

                        </tr>

                @empty

                    <tr>
                        <td colspan="9" class="resident-history-empty">
                            Belum ada riwayat pembayaran.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="pagination-wrapper">
            {{ $riwayatPembayaran->links() }}
        </div>

    </div>

@endsection