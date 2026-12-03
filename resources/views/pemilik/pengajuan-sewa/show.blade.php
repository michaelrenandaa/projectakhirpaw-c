@extends('layouts.pemilik')

@section('title', 'Detail Pengajuan Sewa')

@section('content')
    
    <div class="page-heading">
        <div>
            <h1>Detail Pengajuan Sewa</h1>
            <p>Periksa informasi dan proses permintaan penyewaan kamar.</p>
        </div>

        <a href="{{ route('pemilik.pengajuan-sewa.index') }}" class="btn-secondary">
            Kembali
        </a>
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

    @if($errors->any())
        <div class="alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $pengajuan = $pengajuanSewa;
        $status = $pengajuan->status_pengajuan;

        $statusLabels = [
            'menunggu_persetujuan' => 'Menunggu Persetujuan',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'dibatalkan' => 'Dibatalkan',
        ];

        $tanggalMulai = $pengajuan->tanggal_mulai
            ? \Carbon\Carbon::parse($pengajuan->tanggal_mulai)
            : null;

        $tanggalSelesai = $pengajuan->tanggal_selesai_rencana
            ? \Carbon\Carbon::parse($pengajuan->tanggal_selesai_rencana)
            : null;
    @endphp
    
    <div class="rental-detail-grid">

        
        <div class="card rental-detail-wide">

            <div class="rental-status-heading">
                <div>
                    <h3>Status Pengajuan</h3>
                    <p>Perkembangan permintaan penyewaan kamar.</p>
                </div>

                <span class="badge status-{{ $status }}">
                    {{ $statusLabels[$status] ?? $status }}
                </span>
            </div>

        </div>

        <div class="card">

            <h3>Informasi Calon Penghuni</h3>

            <div class="detail-grid">

                <div>
                    <small>Nama Lengkap</small>
                    <strong>{{ $pengajuan->user->name ?? '-' }}</strong>
                </div>

                <div>
                    <small>Email</small>
                    <strong>{{ $pengajuan->user->email ?? '-' }}</strong>
                </div>

                <div>
                    <small>Nomor Telepon</small>
                    <strong>{{ $pengajuan->user->no_telepon ?? '-' }}</strong>
                </div>

                <div>
                    <small>Alamat</small>
                    <strong>{{ $pengajuan->user->alamat ?? '-' }}</strong>
                </div>

            </div>

        </div>

        <div class="card">

            <h3>Informasi Kamar</h3>

            <div class="detail-grid">

                <div>
                    <small>Nomor Kamar</small>
                    <strong>{{ $pengajuan->kamar->nomor_kamar ?? '-' }}</strong>
                </div>

                <div>
                    <small>Harga Per Bulan</small>
                    <strong>
                        Rp{{ number_format($pengajuan->harga_per_bulan, 0, ',', '.') }}
                    </strong>
                </div>

                <div>
                    <small>Tanggal Mulai Sewa</small>
                    <strong>{{ $tanggalMulai?->format('d/m/Y') ?? '-' }}</strong>
                </div>

                <div>
                    <small>Rencana Tanggal Selesai</small>
                    <strong>{{ $tanggalSelesai?->format('d/m/Y') ?? '-' }}</strong>
                </div>

                <div>
                    <small>Durasi Sewa</small>
                    <strong>{{ $pengajuan->durasi_bulan }} bulan</strong>
                </div>

                <div>
                    <small>Estimasi Total</small>
                    <strong>
                        Rp{{ number_format($pengajuan->estimasi_total, 0, ',', '.') }}
                    </strong>
                </div>

            </div>

        </div>
        
        <div class="card">

            <h3>Persetujuan Syarat Sewa</h3>

            @if($pengajuan->syarat_disetujui)

                <span class="badge status-disetujui">
                    Syarat telah disetujui calon penghuni
                </span>

                @if($pengajuan->syarat_disetujui_pada)
                    <p class="rental-note">
                        Disetujui pada:
                        {{ \Carbon\Carbon::parse($pengajuan->syarat_disetujui_pada)->format('d/m/Y H:i') }}
                    </p>
                @endif

            @else

                <span class="badge status-menunggu_persetujuan">
                    Syarat belum disetujui
                </span>

            @endif

        </div>
        
        <div class="card">

            <h3>Catatan Pengajuan</h3>

            <p class="rental-note">
                {{ $pengajuan->catatan ?: 'Tidak ada catatan dari calon penghuni.' }}
            </p>

        </div>

        @if($status === 'ditolak')

            <div class="card">

                <h3>Alasan Penolakan</h3>

                <p class="rental-note">
                    {{ $pengajuan->alasan_penolakan ?: 'Tidak ada keterangan.' }}
                </p>

            </div>

        @endif

        @if($pengajuan->diproses_oleh)

            <div class="card">

                <h3>Informasi Pemrosesan</h3>

                <div class="detail-grid">

                    <div>
                        <small>Diproses Oleh</small>
                        <strong>
                            {{ $pengajuan->pemroses->name ?? '-' }}
                        </strong>
                    </div>

                    <div>
                        <small>Waktu Pemrosesan</small>
                        <strong>
                            {{ $pengajuan->diproses_pada
                ? \Carbon\Carbon::parse($pengajuan->diproses_pada)->format('d/m/Y H:i')
                : '-' }}
                        </strong>
                    </div>

                </div>

            </div>

        @endif
        
        @if($status === 'menunggu_persetujuan')

            <div class="card rental-detail-wide">

                <h3>Proses Pengajuan Sewa</h3>

                <p class="rental-note">
                    Periksa kembali ketersediaan kamar dan informasi pengajuan
                    sebelum mengambil keputusan.
                </p>

                <form action="{{ route('pemilik.pengajuan-sewa.update', $pengajuan) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="form-group">

                        <label for="status_pengajuan">Tindakan</label>

                        <select name="status_pengajuan" id="status_pengajuan" required>
                            <option value="">Pilih tindakan</option>

                            <option value="disetujui" {{ old('status_pengajuan') === 'disetujui' ? 'selected' : '' }}>
                                Setujui Pengajuan
                            </option>

                            <option value="ditolak" {{ old('status_pengajuan') === 'ditolak' ? 'selected' : '' }}>
                                Tolak Pengajuan
                            </option>

                        </select>

                    </div>

                    
                    <div class="form-group rental-rejection-field" id="alasanField"
                        style="{{ old('status_pengajuan') === 'ditolak' ? '' : 'display:none;' }}">

                        <label for="alasan_penolakan">
                            Alasan Penolakan
                        </label>

                        <textarea name="alasan_penolakan" id="alasan_penolakan" rows="3"
                            placeholder="Tuliskan alasan penolakan...">{{ old('alasan_penolakan') }}</textarea>

                    </div>

                    
                    <div class="form-actions">

                        <button type="submit" class="btn-green"
                            onclick="return confirm('Apakah kamu yakin ingin memproses pengajuan ini?')">
                            Simpan Keputusan
                        </button>

                    </div>

                </form>

            </div>

        @endif
        
        @if($pengajuan->sewa)

            <div class="card">

                <h3>Informasi Sewa</h3>

                <div class="detail-grid">

                    <div>
                        <small>ID Sewa</small>
                        <strong>{{ $pengajuan->sewa->id_sewa }}</strong>
                    </div>

                    <div>
                        <small>Status Sewa</small>
                        <strong>
                            {{ ucfirst(str_replace('_', ' ', $pengajuan->sewa->status_sewa)) }}
                        </strong>
                    </div>

                    <div>
                        <small>Tanggal Mulai</small>
                        <strong>
                            {{ $pengajuan->sewa->tanggal_mulai
                ? \Carbon\Carbon::parse($pengajuan->sewa->tanggal_mulai)->format('d/m/Y')
                : '-' }}
                        </strong>
                    </div>

                    <div>
                        <small>Tanggal Selesai</small>
                        <strong>
                            {{ $pengajuan->sewa->tanggal_selesai
                ? \Carbon\Carbon::parse($pengajuan->sewa->tanggal_selesai)->format('d/m/Y')
                : '-' }}
                        </strong>
                    </div>

                </div>

            </div>

            <div class="card">

                <h3>Tagihan Pembayaran Awal</h3>

                @forelse($pengajuan->sewa->tagihans as $tagihan)

                    <div class="invoice-detail">

                        <div>
                            <small>Kode Tagihan</small>
                            <strong>{{ $tagihan->kode_tagihan }}</strong>
                        </div>

                        <div>
                            <small>Jumlah Tagihan</small>
                            <strong>
                                Rp{{ number_format($tagihan->jumlah_tagihan, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div>
                            <small>Jatuh Tempo</small>
                            <strong>
                                {{ $tagihan->tanggal_jatuh_tempo
                        ? \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->format('d/m/Y')
                        : '-' }}
                            </strong>
                        </div>

                        <div>
                            <small>Status Tagihan</small>
                            <strong>
                                {{ ucfirst(str_replace('_', ' ', $tagihan->status_tagihan)) }}
                            </strong>
                        </div>

                    </div>

                @empty

                    <p class="rental-note">
                        Belum ada tagihan untuk sewa ini.
                    </p>

                @endforelse

            </div>

        @endif

    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const statusSelect = document.getElementById('status_pengajuan');
            const alasanField = document.getElementById('alasanField');
            const alasanInput = document.getElementById('alasan_penolakan');

            if (statusSelect && alasanField && alasanInput) {

                function toggleAlasan() {

                    const ditolak = statusSelect.value === 'ditolak';

                    alasanField.style.display = ditolak ? 'flex' : 'none';
                    alasanInput.required = ditolak;

                }

                statusSelect.addEventListener('change', toggleAlasan);

                toggleAlasan();

            }

        });
    </script>

@endsection