@extends('layouts.pemilik')

@section('title', 'Manajemen Pembayaran')

@section('content')

    <div class="page-heading">
        <div>
            <h1>Manajemen Pembayaran</h1>
            <p>Kelola dan verifikasi pembayaran dari penghuni Kostify.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="stats">

        <div class="stat-card">
            <span>Total Pembayaran</span>
            <h2>{{ $totalPembayaran }}</h2>
        </div>

        <div class="stat-card">
            <span>Menunggu Verifikasi</span>
            <h2>{{ $pembayaranMenunggu }}</h2>
        </div>

        <div class="stat-card">
            <span>Berhasil</span>
            <h2>{{ $pembayaranBerhasil }}</h2>
        </div>

        <div class="stat-card">
            <span>Ditolak</span>
            <h2>{{ $pembayaranDitolak }}</h2>
        </div>

    </div>

    <form action="{{ route('pemilik.pembayaran.index') }}" method="GET" class="payment-filter-form">


        <input type="text" name="q" value="{{ request('q') }}"
            placeholder="Cari kode pembayaran, nama penghuni, atau kamar...">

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

        <button type="submit" class="btn-green">
            Cari
        </button>


        <a href="{{ route('pemilik.pembayaran.index') }}" class="btn-secondary">
            Reset
        </a>

    </form>

    <div class="card">

        <div class="page-actions">
            <h3>Daftar Transaksi</h3>
            <span>{{ $pembayarans->total() }} transaksi</span>
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pembayaran</th>
                        <th>Penghuni</th>
                        <th>Kamar</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>Tanggal Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pembayarans as $index => $pembayaran)

                                @php
                                    $statusLabels = [
                                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                        'berhasil' => 'Berhasil',
                                        'ditolak' => 'Ditolak',
                                    ];

                                    $statusLabel = $statusLabels[$pembayaran->status_pembayaran]
                                        ?? ucfirst(str_replace('_', ' ', $pembayaran->status_pembayaran));

                                    $pengajuan = $pembayaran->tagihan
                                        ?->sewa
                                            ?->pengajuanSewa;

                                    $user = $pengajuan?->user;
                                    $kamar = $pengajuan?->kamar;
                                @endphp

                                <tr>

                                    <td>
                                        {{ $pembayarans->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <div class="payment-code-info">
                                            <strong>
                                                {{ $pembayaran->kode_pembayaran }}
                                            </strong>

                                            <small>
                                                {{ $pembayaran->tagihan?->kode_tagihan ?? '-' }}
                                            </small>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="payment-tenant">
                                            <strong>
                                                {{ $user?->name ?? '-' }}
                                            </strong>

                                            <small>
                                                {{ $user?->email ?? '-' }}
                                            </small>
                                        </div>
                                    </td>

                                    <td>
                                        {{ $kamar?->nomor_kamar ?? '-' }}
                                    </td>


                                    <td>
                                        Rp{{ number_format((float) $pembayaran->jumlah_bayar, 0, ',', '.') }}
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
                                        <span class="badge status-{{ $pembayaran->status_pembayaran }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="action-links payment-action-links">

                                            <a href="{{ route('pemilik.pembayaran.show', $pembayaran) }}" class="payment-btn-detail">
                                                Detail
                                            </a>

                                        </div>
                                    </td>

                                </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center">
                                Belum ada transaksi pembayaran.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination-wrapper">
            {{ $pembayarans->withQueryString()->links() }}
        </div>

    </div>

@endsection