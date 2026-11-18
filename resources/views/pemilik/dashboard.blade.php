@extends('layouts.pemilik')

@section('title', 'Dashboard Pemilik Kos')

@section('content')

    <div class="page-heading">
        <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>
        <p>Berikut ringkasan aktivitas dan informasi Kost Harmoni hari ini.</p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <div class="label">Total Kamar</div>
            <h2>{{ $totalKamar }}</h2>
            <small>Jumlah seluruh kamar</small>
        </div>

        <div class="stat-card">
            <div class="label">Kamar Terisi</div>
            <h2>{{ $kamarTerisi }}</h2>
            <small>Kamar sedang ditempati</small>
        </div>

        <div class="stat-card">
            <div class="label">Kamar Tersedia</div>
            <h2>{{ $kamarTersedia }}</h2>
            <small>Siap untuk disewakan</small>
        </div>

        <div class="stat-card">
            <div class="label">Pengajuan Menunggu</div>
            <h2>{{ $pengajuanMenunggu }}</h2>
            <small>Perlu diperiksa</small>
        </div>
    </div>

    <div class="content-grid">

        <div class="card">
            <div class="card-title">
                <h3>Pengajuan Terbaru</h3>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kamar</th>
                            <th>Jenis</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengajuanTerbaru as $item)
                            <tr>
                                <td>{{ $item['nama'] }}</td>
                                <td>{{ $item['kamar'] }}</td>
                                <td>{{ $item['jenis'] }}</td>
                                <td>
                                    <span class="badge status-{{ $item['status'] }}">
                                        {{ ucwords(str_replace('_', ' ', $item['status'])) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ $item['url'] }}">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    Belum ada pengajuan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-title">
                <h3>Aktivitas Terbaru</h3>
            </div>

            @forelse($aktivitasTerbaru as $aktivitas)
                <div class="activity">
                    <strong>{{ $aktivitas['judul'] }}</strong>
                    <p>{{ $aktivitas['deskripsi'] }}</p>
                    <small>
                        {{ $aktivitas['waktu']?->format('d/m/Y H:i') ?? '-' }}
                    </small>
                </div>
            @empty
                <p class="activity">
                    Belum ada aktivitas.
                </p>
            @endforelse
        </div>

    </div>

    <div class="card">
        <div class="card-title">
            <h3>Pembayaran Terbaru</h3>
            <a href="{{ route('pemilik.pembayaran.index') }}">Lihat Semua</a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nama Penghuni</th>
                        <th>Kamar</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayaranTerbaru as $pembayaran)
                        <tr>
                            <td>
                                {{ $pembayaran->tagihan?->sewa?->pengajuanSewa?->user?->name ?? '-' }}
                            </td>
                            <td>
                                {{ $pembayaran->tagihan?->sewa?->pengajuanSewa?->kamar?->nomor_kamar ?? '-' }}
                            </td>
                            <td>
                                Rp{{ number_format((float) $pembayaran->jumlah_bayar, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="badge status-{{ $pembayaran->status_pembayaran }}">
                                    {{ ucwords(str_replace('_', ' ', $pembayaran->status_pembayaran)) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('pemilik.pembayaran.show', $pembayaran) }}">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection