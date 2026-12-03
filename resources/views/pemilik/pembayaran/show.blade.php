@extends('layouts.pemilik')

@section('title', 'Detail Pembayaran')

@section('content')

    <div class="page-heading">
        <div>
            <h1>Detail Pembayaran</h1>
            <p>Periksa informasi dan verifikasi transaksi pembayaran penghuni.</p>
        </div>

        <a href="{{ route('pemilik.pembayaran.index') }}" class="btn-secondary">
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
        $tagihan = $pembayaran->tagihan;
        $sewa = $tagihan?->sewa;
        $pengajuan = $sewa?->pengajuanSewa;
        $user = $pengajuan?->user;
        $kamar = $pengajuan?->kamar;

        $statusLabels = [
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'berhasil' => 'Berhasil',
            'ditolak' => 'Ditolak',
        ];

        $statusLabel = $statusLabels[$pembayaran->status_pembayaran]
            ?? ucfirst(str_replace('_', ' ', $pembayaran->status_pembayaran));
    @endphp

    <div class="payment-detail-grid">

        <div class="payment-column">

            <div class="card">

                <div class="payment-status-heading">

                    <div>
                        <h3>Status Pembayaran</h3>
                        <p>Kode: {{ $pembayaran->kode_pembayaran }}</p>
                    </div>

                    <span class="badge status-{{ $pembayaran->status_pembayaran }}">
                        {{ $statusLabel }}
                    </span>

                </div>

            </div>

            <div class="card">

                <h3>Informasi Penghuni</h3>

                <div class="detail-grid">

                    <div>
                        <small>Nama Penghuni</small>
                        <strong>{{ $user->name ?? '-' }}</strong>
                    </div>

                    <div>
                        <small>Email</small>
                        <strong>{{ $user->email ?? '-' }}</strong>
                    </div>

                    <div>
                        <small>Nomor Telepon</small>
                        <strong>{{ $user->no_telepon ?? '-' }}</strong>
                    </div>

                    <div>
                        <small>Nomor Kamar</small>
                        <strong>{{ $kamar->nomor_kamar ?? '-' }}</strong>
                    </div>

                </div>

            </div>

            <div class="card">

                <h3>Informasi Tagihan</h3>

                <div class="detail-grid">

                    <div>
                        <small>Kode Tagihan</small>
                        <strong>{{ $tagihan->kode_tagihan ?? '-' }}</strong>
                    </div>

                    <div>
                        <small>Jenis Tagihan</small>
                        <strong>
                            {{ $tagihan
        ? ucfirst(str_replace('_', ' ', $tagihan->jenis_tagihan))
        : '-' }}
                        </strong>
                    </div>

                    <div>
                        <small>Total Tagihan</small>
                        <strong>
                            Rp{{ number_format($tagihan->jumlah_tagihan ?? 0, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div>
                        <small>Status Tagihan</small>
                        <strong>
                            {{ $tagihan
        ? ucfirst(str_replace('_', ' ', $tagihan->status_tagihan))
        : '-' }}
                        </strong>
                    </div>

                    <div>
                        <small>Tanggal Jatuh Tempo</small>
                        <strong>
                            {{ $tagihan?->tanggal_jatuh_tempo
        ? \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->format('d/m/Y')
        : '-' }}
                        </strong>
                    </div>

                </div>

            </div>

        </div>

        <div class="payment-column">

            <div class="card">

                <h3>Rincian Pembayaran</h3>

                <div class="detail-grid">

                    <div>
                        <small>Kode Pembayaran</small>
                        <strong>{{ $pembayaran->kode_pembayaran }}</strong>
                    </div>

                    <div>
                        <small>Jumlah Dibayarkan</small>
                        <strong>
                            Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div>
                        <small>Metode Pembayaran</small>
                        <strong>
                            {{ $pembayaran->metode_pembayaran === 'transfer_bank'
        ? 'Transfer Bank'
        : 'Tunai' }}
                        </strong>
                    </div>

                    <div>
                        <small>Tanggal Pembayaran</small>
                        <strong>
                            {{ $pembayaran->dibayar_pada
        ? \Carbon\Carbon::parse($pembayaran->dibayar_pada)->format('d/m/Y H:i')
        : '-' }}
                        </strong>
                    </div>

                    <div>
                        <small>Catatan</small>
                        <strong>{{ $pembayaran->catatan ?: '-' }}</strong>
                    </div>

                </div>

            </div>

            <div class="card">

                <h3>Bukti Pembayaran</h3>

                @if($pembayaran->bukti_pembayaran)

                    <div class="payment-proof">

                        <img src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" alt="Bukti pembayaran">

                        <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank"
                            rel="noopener noreferrer" class="btn-secondary">
                            Lihat Bukti Ukuran Penuh
                        </a>

                    </div>

                @else

                    <p class="payment-empty">
                        Tidak ada bukti pembayaran yang diunggah.

                        @if($pembayaran->metode_pembayaran === 'tunai')
                            Pembayaran menggunakan metode tunai.
                        @endif
                    </p>

                @endif

            </div>

            @if($pembayaran->status_pembayaran === 'ditolak')

                <div class="card">

                    <h3>Alasan Penolakan</h3>

                    <p class="payment-empty">
                        {{ $pembayaran->alasan_penolakan ?: 'Tidak ada keterangan.' }}
                    </p>

                </div>

            @endif

            @if($pembayaran->diverifikasi_oleh)

                <div class="card">

                    <h3>Informasi Verifikasi</h3>

                    <div class="detail-grid">

                        <div>
                            <small>Diverifikasi Oleh</small>
                            <strong>
                                {{ $pembayaran->pemverifikasi->name ?? '-' }}
                            </strong>
                        </div>

                        <div>
                            <small>Waktu Verifikasi</small>
                            <strong>
                                {{ $pembayaran->diverifikasi_pada
                ? \Carbon\Carbon::parse($pembayaran->diverifikasi_pada)->format('d/m/Y H:i')
                : '-' }}
                            </strong>
                        </div>

                    </div>

                </div>

            @endif

            @if($pembayaran->status_pembayaran === 'menunggu_verifikasi')

                <div class="card">

                    <h3>Verifikasi Pembayaran</h3>

                    <p class="payment-description">
                        Periksa jumlah pembayaran dan bukti yang dikirimkan
                        sebelum menentukan hasil verifikasi.
                    </p>

                    <form action="{{ route('pemilik.pembayaran.update', $pembayaran) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="form-group">

                            <label for="status_pembayaran">
                                Keputusan Verifikasi
                            </label>

                            <select name="status_pembayaran" id="status_pembayaran" required>

                                <option value="">
                                    Pilih keputusan
                                </option>

                                <option value="berhasil" {{ old('status_pembayaran') === 'berhasil' ? 'selected' : '' }}>
                                    Terima Pembayaran
                                </option>

                                <option value="ditolak" {{ old('status_pembayaran') === 'ditolak' ? 'selected' : '' }}>
                                    Tolak Pembayaran
                                </option>

                            </select>

                        </div>

                        <div class="form-group" id="paymentReasonField"
                            style="{{ old('status_pembayaran') === 'ditolak' ? '' : 'display:none;' }}">

                            <label for="alasan_penolakan">
                                Alasan Penolakan
                            </label>

                            <textarea name="alasan_penolakan" id="alasan_penolakan" rows="3"
                                placeholder="Masukkan alasan penolakan pembayaran...">{{ old('alasan_penolakan') }}</textarea>

                        </div>

                        <div class="form-actions">

                            <button type="submit" class="btn-green"
                                onclick="return confirm('Apakah kamu yakin ingin memproses verifikasi pembayaran ini?')">
                                Simpan Verifikasi
                            </button>

                        </div>

                    </form>

                </div>

            @endif

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const paymentStatus = document.getElementById('status_pembayaran');
            const reasonField = document.getElementById('paymentReasonField');
            const reasonInput = document.getElementById('alasan_penolakan');

            if (paymentStatus && reasonField && reasonInput) {

                function togglePaymentReason() {

                    const isRejected = paymentStatus.value === 'ditolak';

                    reasonField.style.display = isRejected ? 'flex' : 'none';
                    reasonInput.required = isRejected;

                }

                paymentStatus.addEventListener('change', togglePaymentReason);

                togglePaymentReason();

            }

        });
    </script>

@endsection