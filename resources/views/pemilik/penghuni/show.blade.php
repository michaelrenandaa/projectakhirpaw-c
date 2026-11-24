@extends('layouts.pemilik')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Detail Penghuni</h1>
            <p>Informasi lengkap penghuni Kost Harmoni.</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('pemilik.penghuni.index') }}" class="btn-secondary">
                Kembali
            </a>

            <a href="{{ route('pemilik.penghuni.edit', $penghuni->id) }}" class="btn-green">
                Edit Profil
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="tenant-detail">
            @if($penghuni->foto_profil)
                <img src="{{ asset('storage/' . $penghuni->foto_profil) }}" alt="Foto penghuni" class="tenant-detail-photo">
            @else
                <div class="tenant-detail-placeholder">
                    {{ strtoupper(substr($penghuni->name, 0, 1)) }}
                </div>
            @endif

            <div>
                <h2>{{ $penghuni->name }}</h2>
                <p>ID Penghuni: {{ $penghuni->id }}</p>
                <span class="badge status-aktif">Penghuni</span>
            </div>
        </div>

        <div class="detail-grid">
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
                <strong>{{ $penghuni->created_at?->format('d/m/Y') ?? '-' }}</strong>
            </div>
        </div>
    </div>

    <div class="stats">
        <div class="stat-card">
            <span>Total Tagihan</span>
            <h2>Rp{{ number_format($totalTagihan, 0, ',', '.') }}</h2>
        </div>

        <div class="stat-card">
            <span>Total Pembayaran Berhasil</span>
            <h2>Rp{{ number_format($totalPembayaran, 0, ',', '.') }}</h2>
        </div>

        <div class="stat-card">
            <span>Sisa Tagihan</span>
            <h2>Rp{{ number_format($sisaTagihan, 0, ',', '.') }}</h2>
        </div>
    </div>

    <div class="card">
        <h3>Riwayat Sewa</h3>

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
                    @forelse($penghuni->pengajuanSewas as $index => $pengajuan)
                        @php
                            $sewa = $pengajuan->sewa;
                        @endphp

                        @if($sewa)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $pengajuan->kamar->nomor_kamar ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($sewa->tanggal_mulai)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($sewa->tanggal_selesai)->format('d/m/Y') }}</td>
                                <td>{{ $sewa->durasi_bulan }} bulan</td>
                                <td>Rp{{ number_format($sewa->harga_per_bulan, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge status-{{ $sewa->status_sewa }}">
                                        {{ ucfirst(str_replace('_', ' ', $sewa->status_sewa)) }}
                                    </span>
                                </td>
                            </tr>
                        @endif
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

    <div class="card">
        <h3>Riwayat Tagihan</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Kode Tagihan</th>
                        <th>Jenis</th>
                        <th>Jatuh Tempo</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tagihans as $tagihan)
                                <tr>
                                    <td>{{ $tagihan->kode_tagihan }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $tagihan->jenis_tagihan)) }}</td>
                                    <td>
                                        {{ $tagihan->tanggal_jatuh_tempo
                        ? \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->format('d/m/Y')
                        : '-' }}
                                    </td>
                                    <td>Rp{{ number_format($tagihan->jumlah_tagihan, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge status-{{ $tagihan->status_tagihan }}">
                                            {{ ucfirst(str_replace('_', ' ', $tagihan->status_tagihan)) }}
                                        </span>
                                    </td>
                                </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada tagihan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h3>Pembayaran Terakhir</h3>

        @if($pembayaranTerakhir)
            <div class="detail-grid">
                <div>
                    <small>Kode Pembayaran</small>
                    <strong>{{ $pembayaranTerakhir->kode_pembayaran }}</strong>
                </div>

                <div>
                    <small>Jumlah Pembayaran</small>
                    <strong>
                        Rp{{ number_format($pembayaranTerakhir->jumlah_bayar, 0, ',', '.') }}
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
                    <strong>
                        {{ ucfirst(str_replace('_', ' ', $pembayaranTerakhir->status_pembayaran)) }}
                    </strong>
                </div>
            </div>
        @else
            <p>Belum ada pembayaran.</p>
        @endif
    </div>

    <div class="card">
        <h3>Riwayat Keluhan</h3>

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
                    @forelse($penghuni->keluhanDikirim as $keluhan)
                        <tr>
                            <td>{{ $keluhan->judul }}</td>
                            <td>{{ ucfirst($keluhan->kategori) }}</td>
                            <td>{{ $keluhan->created_at->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge status-{{ $keluhan->status_keluhan }}">
                                    {{ ucfirst($keluhan->status_keluhan) }}
                                </span>
                            </td>
                            <td>{{ $keluhan->tanggapan ?? 'Belum ada tanggapan' }}</td>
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
@endsection