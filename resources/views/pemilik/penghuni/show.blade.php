@extends('layouts.pemilik')

@section('title', 'Detail Penghuni')

@section('content')

    @php
        // Daftar tagihan penghuni
        $tagihans = $daftarTagihan ?? collect();

        // Riwayat sewa yang memiliki data sewa
        $riwayatSewa = ($penghuni->pengajuanSewas ?? collect())
            ->filter(function ($pengajuan) {
                return $pengajuan->sewa !== null;
            })
            ->values();

        // Riwayat keluhan penghuni
        $keluhans = $penghuni->keluhanDikirim ?? collect();

        // Mengambil pembayaran terakhir dari seluruh tagihan
        $pembayaranTerakhir = $tagihans
            ->flatMap(function ($tagihan) {
                return $tagihan->pembayarans ?? collect();
            })
            ->sortByDesc(function ($pembayaran) {
                $tanggal = $pembayaran->dibayar_pada
                    ?? $pembayaran->created_at;

                return $tanggal
                    ? \Carbon\Carbon::parse($tanggal)->timestamp
                    : 0;
            })
            ->first();
    @endphp

    <div class="page-heading">
        <div>
            <h1>Detail Penghuni</h1>
            <p>Informasi lengkap penghuni Kostify.</p>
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


    <div class="tenant-detail-actions">

        <a href="{{ route('pemilik.penghuni.index') }}" class="btn-secondary">
            Kembali
        </a>

        <a href="{{ route('pemilik.penghuni.edit', $penghuni->id) }}" class="btn-green">
            Edit Profil
        </a>

    </div>

    <div class="tenant-detail-page">

        <div class="tenant-profile-card">

            <div class="tenant-profile-main">

                @if($penghuni->foto_profil)

                    <img src="{{ asset('storage/' . $penghuni->foto_profil) }}" alt="Foto {{ $penghuni->name }}"
                        class="tenant-profile-photo">

                @else

                    <div class="tenant-profile-placeholder">
                        {{ strtoupper(substr($penghuni->name, 0, 1)) }}
                    </div>

                @endif

                <div class="tenant-profile-identity">

                    <h2>{{ $penghuni->name }}</h2>

                    <p>ID Penghuni: {{ $penghuni->id }}</p>

                    <span class="badge status-aktif">
                        Penghuni
                    </span>

                </div>

            </div>

            <div class="tenant-contact-grid">

                <div>
                    <small>Email</small>
                    <strong>{{ $penghuni->email }}</strong>
                </div>

                <div>
                    <small>Nomor Telepon</small>
                    <strong>{{ $penghuni->no_telepon ?? '-' }}</strong>
                </div>

                <div>
                    <small>Alamat</small>
                    <strong>{{ $penghuni->alamat ?? '-' }}</strong>
                </div>

                <div>
                    <small>Terdaftar Sejak</small>
                    <strong>
                        {{ $penghuni->created_at?->format('d/m/Y') ?? '-' }}
                    </strong>
                </div>

            </div>

        </div>

        <div class="tenant-finance-stats">

            <div class="tenant-finance-card">
                <span>Total Tagihan</span>

                <h2>
                    Rp{{ number_format((float) $totalTagihan, 0, ',', '.') }}
                </h2>
            </div>

            <div class="tenant-finance-card">
                <span>Total Pembayaran Berhasil</span>

                <h2>
                    Rp{{ number_format((float) $totalDibayar, 0, ',', '.') }}
                </h2>
            </div>

            <div class="tenant-finance-card">
                <span>Sisa Tagihan</span>

                <h2>
                    Rp{{ number_format((float) $sisaTagihan, 0, ',', '.') }}
                </h2>
            </div>

        </div>

        <div class="card tenant-history-card">

            <div class="tenant-section-heading">
                <div>
                    <h3>Riwayat Sewa</h3>
                    <p>Daftar riwayat penyewaan kamar penghuni.</p>
                </div>

                <span class="tenant-total-data">
                    {{ $riwayatSewa->count() }} Data
                </span>
            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kamar</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Durasi</th>
                            <th>Harga/Bulan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($riwayatSewa as $index => $pengajuan)

                                        @php
                                            $sewa = $pengajuan->sewa;
                                        @endphp

                                        <tr>

                                            <td>{{ $index + 1 }}</td>

                                            <td>
                                                <strong>
                                                    {{ $pengajuan->kamar->nomor_kamar ?? '-' }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ $sewa->tanggal_mulai
                            ? \Carbon\Carbon::parse($sewa->tanggal_mulai)->format('d/m/Y')
                            : '-' }}
                                            </td>

                                            <td>
                                                {{ $sewa->tanggal_selesai
                            ? \Carbon\Carbon::parse($sewa->tanggal_selesai)->format('d/m/Y')
                            : '-' }}
                                            </td>

                                            <td>
                                                {{ $sewa->durasi_bulan ?? '-' }} bulan
                                            </td>

                                            <td>
                                                Rp{{ number_format((float) ($sewa->harga_per_bulan ?? 0), 0, ',', '.') }}
                                            </td>

                                            <td>
                                                <span class="badge status-{{ str_replace('_', '-', $sewa->status_sewa) }}">
                                                    {{ ucfirst(str_replace('_', ' ', $sewa->status_sewa)) }}
                                                </span>
                                            </td>

                                        </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada riwayat sewa.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <div class="tenant-history-grid">


            <div class="card tenant-history-card">

                <div class="tenant-section-heading">
                    <div>
                        <h3>Riwayat Tagihan</h3>
                        <p>Daftar tagihan penghuni.</p>
                    </div>

                    <span class="tenant-total-data">
                        {{ $tagihans->count() }} Data
                    </span>
                </div>

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>Kode Tagihan</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($tagihans as $tagihan)

                                <tr>

                                    <td>
                                        {{ $tagihan->kode_tagihan }}
                                    </td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $tagihan->jenis_tagihan)) }}
                                    </td>

                                    <td>
                                        Rp{{ number_format((float) $tagihan->jumlah_tagihan, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="badge status-{{ str_replace('_', '-', $tagihan->status_tagihan) }}">
                                            {{ ucfirst(str_replace('_', ' ', $tagihan->status_tagihan)) }}
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center">
                                        Belum ada tagihan.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            <div class="card tenant-history-card">

                <div class="tenant-section-heading">
                    <div>
                        <h3>Pembayaran Terakhir</h3>
                        <p>Informasi transaksi pembayaran terbaru.</p>
                    </div>
                </div>

                @if($pembayaranTerakhir)

                        <div class="tenant-payment-grid">

                            <div>
                                <small>Kode Pembayaran</small>

                                <strong>
                                    {{ $pembayaranTerakhir->kode_pembayaran ?? '-' }}
                                </strong>
                            </div>

                            <div>
                                <small>Jumlah Pembayaran</small>

                                <strong>
                                    Rp{{ number_format((float) ($pembayaranTerakhir->jumlah_bayar ?? 0), 0, ',', '.') }}
                                </strong>
                            </div>

                            <div>
                                <small>Tanggal Pembayaran</small>

                                <strong>
                                    {{ $pembayaranTerakhir->dibayar_pada
                    ? \Carbon\Carbon::parse($pembayaranTerakhir->dibayar_pada)->format('d/m/Y H:i')
                    : '-' }}
                                </strong>
                            </div>

                            <div>
                                <small>Status</small>

                                <span class="badge status-{{ str_replace('_', '-', $pembayaranTerakhir->status_pembayaran) }}">
                                    {{ ucfirst(str_replace('_', ' ', $pembayaranTerakhir->status_pembayaran)) }}
                                </span>
                            </div>

                        </div>

                @else

                    <div class="tenant-empty-state">
                        Belum ada pembayaran.
                    </div>

                @endif

            </div>

        </div>

        <div class="card tenant-history-card">

            <div class="tenant-section-heading">
                <div>
                    <h3>Riwayat Keluhan</h3>
                    <p>Daftar keluhan yang pernah disampaikan penghuni.</p>
                </div>

                <span class="tenant-total-data">
                    {{ $keluhans->count() }} Data
                </span>
            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Tanggapan</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($keluhans as $keluhan)

                            <tr>

                                <td>
                                    <strong>{{ $keluhan->judul }}</strong>
                                </td>

                                <td>
                                    {{ ucfirst(str_replace('_', ' ', $keluhan->kategori)) }}
                                </td>

                                <td>
                                    {{ $keluhan->created_at?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge status-{{ str_replace('_', '-', $keluhan->status_keluhan) }}">
                                        {{ ucfirst(str_replace('_', ' ', $keluhan->status_keluhan)) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $keluhan->tanggapan ?? 'Belum ada tanggapan' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center">
                                    Belum ada keluhan dari penghuni.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection