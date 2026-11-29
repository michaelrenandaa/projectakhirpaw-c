@extends('layouts.pemilik')

@section('title', 'Detail Pengajuan Survei')

@section('content')

    <div class="page-heading">
        <div>
            <h1>Detail Pengajuan Survei</h1>
            <p>Informasi lengkap permintaan survei kamar.</p>
        </div>

        <a href="{{ route('pemilik.pengajuan-survei.index') }}" class="btn-secondary">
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
        $statusLabels = [
            'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $status = $pengajuanSurvei->status_survei;

        $tanggalSurvei = $pengajuanSurvei->tanggal_survei
            ? \Carbon\Carbon::parse($pengajuanSurvei->tanggal_survei)
            : null;
    @endphp


    <div class="survey-detail-grid">

        <div class="survey-column">

            <div class="card">

                <div class="survey-status-heading">

                    <div>
                        <h3>Status Pengajuan</h3>
                        <p>Periksa status terkini permintaan survei.</p>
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
                        <strong>
                            {{ $pengajuanSurvei->user->name ?? '-' }}
                        </strong>
                    </div>

                    <div>
                        <small>Email</small>
                        <strong>
                            {{ $pengajuanSurvei->user->email ?? '-' }}
                        </strong>
                    </div>

                    <div>
                        <small>Nomor Telepon</small>
                        <strong>
                            {{ $pengajuanSurvei->user->no_telepon ?? '-' }}
                        </strong>
                    </div>

                    <div>
                        <small>Alamat</small>
                        <strong>
                            {{ $pengajuanSurvei->user->alamat ?? '-' }}
                        </strong>
                    </div>

                </div>

            </div>

            @if($pengajuanSurvei->diproses_oleh)

                <div class="card">

                    <h3>Informasi Pemrosesan</h3>

                    <div class="detail-grid">

                        <div>
                            <small>Diproses Oleh</small>
                            <strong>
                                {{ $pengajuanSurvei->pemroses->name ?? '-' }}
                            </strong>
                        </div>

                        <div>
                            <small>Waktu Pemrosesan</small>
                            <strong>
                                {{ $pengajuanSurvei->diproses_pada
                ? \Carbon\Carbon::parse($pengajuanSurvei->diproses_pada)->format('d/m/Y H:i')
                : '-' }}
                            </strong>
                        </div>

                    </div>

                </div>

            @endif

        </div>

        <div class="survey-column">

            <div class="card">

                <h3>Informasi Survei</h3>

                <div class="detail-grid">

                    <div>
                        <small>Nomor Kamar</small>
                        <strong>
                            {{ $pengajuanSurvei->kamar->nomor_kamar ?? '-' }}
                        </strong>
                    </div>

                    <div>
                        <small>Harga Per Bulan</small>
                        <strong>
                            Rp{{ number_format($pengajuanSurvei->kamar->harga_per_bulan ?? 0, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div>
                        <small>Tanggal Survei</small>
                        <strong>
                            {{ $tanggalSurvei?->format('d/m/Y') ?? '-' }}
                        </strong>
                    </div>

                    <div>
                        <small>Waktu Survei</small>
                        <strong>
                            {{ $pengajuanSurvei->waktu_survei
        ? substr($pengajuanSurvei->waktu_survei, 0, 5)
        : '-' }}
                        </strong>
                    </div>

                </div>

                <div class="survey-note">

                    <small>Catatan dari Calon Penghuni</small>

                    <p>
                        {{ $pengajuanSurvei->catatan ?: 'Tidak ada catatan.' }}
                    </p>

                </div>

            </div>

            @if(in_array($status, ['menunggu_konfirmasi', 'disetujui']))

                <div class="card">

                    <h3>Proses Pengajuan Survei</h3>

                    <p class="form-description">
                        Pilih tindakan sesuai kondisi pengajuan survei.
                    </p>

                    <form action="{{ route('pemilik.pengajuan-survei.update', $pengajuanSurvei) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="form-group">

                            <label for="status_survei">
                                Tindakan
                            </label>

                            <select name="status_survei" id="status_survei" required>

                                <option value="">
                                    Pilih tindakan
                                </option>

                                @if($status === 'menunggu_konfirmasi')

                                    <option value="disetujui" {{ old('status_survei') === 'disetujui' ? 'selected' : '' }}>
                                        Setujui Pengajuan
                                    </option>

                                    <option value="ditolak" {{ old('status_survei') === 'ditolak' ? 'selected' : '' }}>
                                        Tolak Pengajuan
                                    </option>

                                @elseif($status === 'disetujui')

                                    <option value="selesai" {{ old('status_survei') === 'selesai' ? 'selected' : '' }}>
                                        Tandai Survei Selesai
                                    </option>

                                @endif

                            </select>

                        </div>

                        @if($status === 'menunggu_konfirmasi')

                            <div class="form-group survey-rejection-field" id="alasanField"
                                style="{{ old('status_survei') === 'ditolak' ? '' : 'display:none;' }}">

                                <label for="alasan_penolakan">
                                    Alasan Penolakan
                                </label>

                                <textarea name="alasan_penolakan" id="alasan_penolakan" rows="3"
                                    placeholder="Masukkan alasan jika pengajuan ditolak...">{{ old('alasan_penolakan') }}</textarea>

                            </div>

                        @endif

                        <div class="form-actions">

                            <button type="submit" class="btn-green"
                                onclick="return confirm('Apakah kamu yakin ingin menyimpan perubahan ini?')">
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>

            @endif

            @if($status === 'ditolak')

                <div class="card">

                    <h3>Alasan Penolakan</h3>

                    <p class="survey-note">
                        {{ $pengajuanSurvei->alasan_penolakan ?: 'Tidak ada keterangan.' }}
                    </p>

                </div>

            @endif

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const statusSelect = document.getElementById('status_survei');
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