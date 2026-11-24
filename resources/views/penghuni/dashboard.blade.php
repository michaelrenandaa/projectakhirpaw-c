@extends('layouts.penghuni')

@section('title', 'Dashboard Penghuni')

@section('page-heading', 'Dashboard Penghuni')

@section('content')

    <div class="resident-welcome">

        <div>
            <span>Halo, {{ auth()->user()->name }}!</span>

            <h1>Selamat Datang di Kostify</h1>

            <p>
                Senang bisa menjadi bagian dari Kostify.
                Pantau informasi dan kebutuhan kos kamu melalui dashboard ini.
            </p>
        </div>

    </div>

    <div class="resident-stats">

        <div class="resident-stat-card">


            <div>
                <span>Survei Menunggu</span>
                <h2>{{ $jumlahSurveiMenunggu }}</h2>
            </div>

        </div>

        <div class="resident-stat-card">


            <div>
                <span>Pengajuan Sewa Menunggu</span>
                <h2>{{ $jumlahPengajuanSewaMenunggu }}</h2>
            </div>

        </div>

        <div class="resident-stat-card">


            <div>
                <span>Tagihan Belum Lunas</span>
                <h2>{{ $jumlahTagihanBelumLunas }}</h2>
            </div>

        </div>

        <div class="resident-stat-card">

            <div>
                <span>Keluhan Aktif</span>
                <h2>{{ $jumlahKeluhanAktif }}</h2>
            </div>

        </div>

    </div>

    <div class="resident-section-heading">

        <div>
            <h3>Informasi Kamar Saya</h3>
            <p>Informasi kamar dan masa sewa kamu.</p>
        </div>

    </div>


    <div class="resident-room-card">

        @if($sewaAktif)

            @php
                $kamarSaya = $sewaAktif->pengajuanSewa?->kamar;
            @endphp


            <div class="resident-room-info">

                <span class="resident-overline">KAMAR SAYA</span>

                <h2>Kamar {{ $kamarSaya->nomor_kamar ?? '-' }}</h2>

                <div class="resident-room-details">

                    <span>
                        Harga:
                        Rp{{ number_format($sewaAktif->harga_per_bulan, 0, ',', '.') }}/bulan
                    </span>

                    <span>
                        Luas:
                        {{ $kamarSaya->luas_kamar ?? '-' }} m²
                    </span>

                </div>

            </div>

            <div class="resident-room-status">

                <span class="resident-status-badge status-aktif">
                    Sewa Aktif
                </span>

                <small>
                    Sampai
                    {{ \Carbon\Carbon::parse($sewaAktif->tanggal_selesai)->format('d/m/Y') }}
                </small>

            </div>

        @else


            <div class="resident-room-info">

                <span class="resident-overline">INFORMASI KAMAR</span>

                <h2>Belum Memiliki Kamar</h2>

                <p>
                    Kamu belum memiliki sewa aktif.
                    Informasi kamar akan muncul setelah proses penyewaan selesai.
                </p>

            </div>

        @endif

    </div>

    <div class="resident-section-heading">

        <div>
            <h3>Aktivitas Terbaru</h3>
            <p>Pantau perkembangan pengajuan kamu.</p>
        </div>

    </div>


    <div class="resident-dashboard-grid">

        <div class="resident-panel">

            <div class="resident-panel-heading">

                <div>
                    <h3>Pengajuan Survei Terbaru</h3>
                    <p>Status permintaan survei kamar.</p>
                </div>

            </div>

            @if($pengajuanSurveiTerbaru)

                <div class="resident-activity">


                    <div class="activity-content">

                        <strong>
                            Kamar {{ $pengajuanSurveiTerbaru->kamar->nomor_kamar ?? '-' }}
                        </strong>

                        <small>
                            {{ \Carbon\Carbon::parse($pengajuanSurveiTerbaru->tanggal_survei)->format('d/m/Y') }}
                            •
                            {{ substr($pengajuanSurveiTerbaru->waktu_survei, 0, 5) }}
                        </small>

                        <span class="resident-status-badge status-{{ $pengajuanSurveiTerbaru->status_survei }}">
                            {{ ucfirst(str_replace('_', ' ', $pengajuanSurveiTerbaru->status_survei)) }}
                        </span>

                    </div>

                </div>

            @else

                <div class="resident-empty">
                    Belum ada pengajuan survei.
                </div>

            @endif

        </div>

        <div class="resident-panel">

            <div class="resident-panel-heading">

                <div>
                    <h3>Pengajuan Sewa Terbaru</h3>
                    <p>Status permintaan penyewaan kamar.</p>
                </div>

            </div>

            @if($pengajuanSewaTerbaru)

                <div class="resident-activity">

                    <div class="activity-content">

                        <strong>
                            Kamar {{ $pengajuanSewaTerbaru->kamar->nomor_kamar ?? '-' }}
                        </strong>

                        <small>
                            {{ $pengajuanSewaTerbaru->durasi_bulan }} bulan
                            •
                            Rp{{ number_format($pengajuanSewaTerbaru->estimasi_total, 0, ',', '.') }}
                        </small>

                        <span class="resident-status-badge status-{{ $pengajuanSewaTerbaru->status_pengajuan }}">
                            {{ ucfirst(str_replace('_', ' ', $pengajuanSewaTerbaru->status_pengajuan)) }}
                        </span>

                    </div>

                </div>

            @else

                <div class="resident-empty">
                    Belum ada pengajuan sewa.
                </div>

            @endif

        </div>


    </div>

    <div class="resident-section-heading">

        <div>
            <h3>Informasi Lainnya</h3>
            <p>Ringkasan tagihan, pengumuman, dan keluhan kamu.</p>
        </div>

    </div>


    <div class="resident-summary-grid">

        <div class="resident-panel">

            <div class="resident-panel-heading">

                <div>
                    <h3>Tagihan Terbaru</h3>
                    <p>Tagihan penyewaan kamar.</p>
                </div>

            </div>

            @forelse($tagihanTerbaru as $tagihan)

                <div class="resident-list-item">

                    <div>

                        <strong>{{ $tagihan->kode_tagihan }}</strong>

                        <small>
                            {{ ucfirst(str_replace('_', ' ', $tagihan->jenis_tagihan)) }}
                        </small>

                    </div>

                    <div class="resident-list-right">

                        <strong>
                            Rp{{ number_format($tagihan->jumlah_tagihan, 0, ',', '.') }}
                        </strong>

                        <span class="resident-status-badge status-{{ $tagihan->status_tagihan }}">
                            {{ ucfirst(str_replace('_', ' ', $tagihan->status_tagihan)) }}
                        </span>

                    </div>

                </div>

            @empty

                <div class="resident-empty">
                    Belum ada tagihan.
                </div>

            @endforelse

        </div>

        <div class="resident-panel">

            <div class="resident-panel-heading">

                <div>
                    <h3>Pengumuman Terbaru</h3>
                    <p>Informasi dari pemilik kos.</p>
                </div>

            </div>

            @forelse($pengumumanTerbaru as $pengumuman)

                <div class="resident-announcement">

                    @if($pengumuman->gambar)

                        <img src="{{ asset('storage/' . $pengumuman->gambar) }}" alt="Gambar pengumuman">

                    @else

                        <div class="announcement-default-icon">
                            INFO
                        </div>

                    @endif


                    <div>

                        <span class="resident-announcement-category">

                            {{ ucfirst($pengumuman->kategori) }}

                            @if($pengumuman->is_pinned)
                                • Penting
                            @endif

                        </span>

                        <strong>{{ $pengumuman->judul }}</strong>

                        <p>
                            {{ \Illuminate\Support\Str::limit($pengumuman->isi, 120) }}
                        </p>

                        <small>
                            {{ $pengumuman->tanggal_publish
                ? \Carbon\Carbon::parse($pengumuman->tanggal_publish)->format('d/m/Y')
                : '-' }}
                        </small>

                    </div>

                </div>

            @empty

                <div class="resident-empty">
                    Belum ada pengumuman.
                </div>

            @endforelse

        </div>

        <div class="resident-panel">

            <div class="resident-panel-heading">

                <div>
                    <h3>Keluhan Saya</h3>
                    <p>Perkembangan keluhan kamu.</p>
                </div>

            </div>

            @forelse($keluhanTerbaru as $keluhan)

                <div class="resident-list-item">

                    <div>

                        <strong>{{ $keluhan->judul }}</strong>

                        <small>
                            {{ $keluhan->created_at->format('d/m/Y') }}
                            •
                            {{ ucfirst($keluhan->kategori) }}
                        </small>

                    </div>

                    <div class="resident-list-right">

                        <span class="resident-status-badge status-{{ $keluhan->status_keluhan }}">
                            {{ ucfirst($keluhan->status_keluhan) }}
                        </span>

                    </div>

                </div>

            @empty

                <div class="resident-empty">
                    Belum ada keluhan yang dikirim.
                </div>

            @endforelse

        </div>


    </div>

@endsection