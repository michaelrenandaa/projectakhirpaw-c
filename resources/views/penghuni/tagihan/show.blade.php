@extends('layouts.penghuni')

@section('title', 'Detail Tagihan')
@section('page-heading', 'Detail Tagihan')

@section('content')

    <div class="room-page-heading">
        <div>
            <h2>Detail Tagihan</h2>
            <p>Periksa rincian tagihan dan lakukan pembayaran sewa.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="resident-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="resident-alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="resident-alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $sewa = $tagihan->sewa;
        $pengajuan = $sewa?->pengajuanSewa;
        $kamar = $pengajuan?->kamar;

        $statusLabels = [
            'belum_dibayar' => 'Belum Dibayar',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'lunas' => 'Lunas',
            'terlambat' => 'Terlambat',
            'dibatalkan' => 'Dibatalkan',
        ];

        $statusLabel = $statusLabels[$tagihan->status_tagihan]
            ?? ucfirst(str_replace('_', ' ', $tagihan->status_tagihan));

        $bisaMembayar = in_array($tagihan->status_tagihan, [
            'belum_dibayar',
            'menunggu_verifikasi',
            'terlambat',
        ]) && $sisaTagihan > 0;
    @endphp

    {{-- STATUS TAGIHAN --}}
    <div class="resident-invoice-status">
        <div>
            <span class="resident-overline">STATUS TAGIHAN</span>
            <h3>{{ $statusLabel }}</h3>
            <small>{{ $tagihan->kode_tagihan }}</small>
        </div>

        <span class="resident-status-badge status-{{ $tagihan->status_tagihan }}">
            {{ $statusLabel }}
        </span>
    </div>

    {{-- RINCIAN TAGIHAN --}}
    <div class="resident-panel">
        <h3 class="invoice-detail-heading">Rincian Tagihan</h3>

        <div class="resident-invoice-detail-grid">
            <div>
                <small>Kode Tagihan</small>
                <strong>{{ $tagihan->kode_tagihan }}</strong>
            </div>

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
                <small>Tanggal Terbit</small>
                <strong>
                    {{ $tagihan->tanggal_terbit
        ? \Carbon\Carbon::parse($tagihan->tanggal_terbit)->format('d/m/Y')
        : '-' }}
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
                <small>Periode Tagihan</small>
                <strong>
                    {{ $tagihan->periode_mulai
        ? \Carbon\Carbon::parse($tagihan->periode_mulai)->format('d/m/Y')
        : '-' }}
                    -
                    {{ $tagihan->periode_selesai
        ? \Carbon\Carbon::parse($tagihan->periode_selesai)->format('d/m/Y')
        : '-' }}
                </strong>
            </div>
        </div>

        @if($tagihan->keterangan)
            <div class="invoice-description">
                <small>Keterangan</small>
                <p>{{ $tagihan->keterangan }}</p>
            </div>
        @endif
    </div>

    {{-- RINGKASAN PEMBAYARAN --}}
    <div class="resident-panel">
        <h3 class="invoice-detail-heading">Ringkasan Pembayaran</h3>

        <div class="invoice-total-row">
            <span>Total Tagihan</span>
            <strong>
                Rp{{ number_format($tagihan->jumlah_tagihan, 0, ',', '.') }}
            </strong>
        </div>

        <div class="invoice-total-row">
            <span>Total Pembayaran Berhasil</span>
            <strong class="invoice-paid">
                Rp{{ number_format($totalTerbayar, 0, ',', '.') }}
            </strong>
        </div>

        <div class="invoice-total-row">
            <span>Menunggu Verifikasi</span>
            <strong class="invoice-pending">
                Rp{{ number_format($totalMenunggu, 0, ',', '.') }}
            </strong>
        </div>

        <div class="invoice-total-final">
            <span>Sisa Tagihan yang Dapat Dibayar</span>
            <strong>
                Rp{{ number_format($sisaTagihan, 0, ',', '.') }}
            </strong>
        </div>
    </div>

    {{-- FORM PEMBAYARAN --}}
    @if($bisaMembayar)

        <div class="resident-panel">
            <h3 class="invoice-detail-heading">Kirim Pembayaran</h3>

            <p class="invoice-form-description">
                Isi informasi pembayaran sesuai jumlah tagihan yang tersisa.
            </p>

            <form action="{{ route('penghuni.tagihan.pembayaran.store', $tagihan) }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                <div class="resident-payment-form">

                    <div class="resident-form-group">
                        <label for="jumlah_bayar">Jumlah Pembayaran (Rp)</label>

                        <input type="number" name="jumlah_bayar" id="jumlah_bayar" min="1" max="{{ $sisaTagihan }}" step="1"
                            value="{{ old('jumlah_bayar') }}" placeholder="Masukkan nominal pembayaran" required>

                        <small>
                            Maksimal pembayaran:
                            Rp{{ number_format($sisaTagihan, 0, ',', '.') }}
                        </small>
                    </div>

                    <div class="resident-form-group">
                        <label for="metode_pembayaran">Metode Pembayaran</label>

                        <select name="metode_pembayaran" id="metode_pembayaran" required>
                            <option value="">Pilih metode pembayaran</option>

                            <option value="transfer_bank" {{ old('metode_pembayaran') == 'transfer_bank' ? 'selected' : '' }}>
                                Transfer Bank
                            </option>

                            <option value="tunai" {{ old('metode_pembayaran') == 'tunai' ? 'selected' : '' }}>
                                Tunai
                            </option>
                        </select>
                    </div>

                    <div class="resident-form-group" id="buktiPembayaranGroup"
                        style="{{ old('metode_pembayaran') == 'transfer_bank' ? '' : 'display:none;' }}">

                        <label for="bukti_pembayaran">Bukti Pembayaran</label>

                        <input type="file" name="bukti_pembayaran" id="bukti_pembayaran"
                            accept="image/jpeg,image/png,image/webp">

                        <small>
                            Wajib untuk transfer bank. Format JPG, PNG, atau WEBP,
                            maksimal 2 MB.
                        </small>

                        <div id="buktiPreviewContainer" class="payment-proof-preview" style="display:none;">
                            <img id="buktiPreview" src="" alt="Preview bukti pembayaran">
                        </div>
                    </div>

                    <div class="resident-form-group">
                        <label for="catatan">Catatan (Opsional)</label>

                        <textarea name="catatan" id="catatan" rows="3"
                            placeholder="Tambahkan catatan pembayaran jika diperlukan...">{{ old('catatan') }}</textarea>
                    </div>

                </div>

                <div class="resident-payment-actions">
                    <button type="submit" class="resident-save-button"
                        onclick="return confirm('Apakah kamu yakin ingin mengirim pembayaran ini?')">
                        Kirim Pembayaran
                    </button>
                </div>

            </form>
        </div>

    @elseif($tagihan->status_tagihan === 'lunas')

        <div class="invoice-notice invoice-notice-success">
            <strong>Tagihan Sudah Lunas</strong>
            <p>Terima kasih. Tidak ada pembayaran tambahan yang diperlukan.</p>
        </div>

    @elseif($totalMenunggu > 0)

        <div class="invoice-notice">
            <strong>Pembayaran Sedang Diverifikasi</strong>
            <p>
                Pembayaran kamu sudah dikirim. Tunggu hasil pemeriksaan
                dari pemilik kos sebelum melakukan pembayaran berikutnya.
            </p>
        </div>

    @else

        <div class="invoice-notice">
            <strong>Tagihan Tidak Dapat Dibayar</strong>
            <p>Silakan hubungi pemilik kos untuk informasi lebih lanjut.</p>
        </div>

    @endif

    {{-- RIWAYAT TRANSAKSI --}}
    <div class="resident-section-heading">
        <div>
            <h3>Riwayat Pembayaran</h3>
            <p>Daftar transaksi untuk tagihan ini.</p>
        </div>
    </div>

    <div class="resident-panel">

        @forelse($tagihan->pembayarans->sortByDesc('created_at') as $pembayaran)

            <div class="resident-list-item">
                <div>
                    <strong>{{ $pembayaran->kode_pembayaran }}</strong>

                    <small>
                        {{ $pembayaran->dibayar_pada
                ? \Carbon\Carbon::parse($pembayaran->dibayar_pada)->format('d/m/Y H:i')
                : '-' }}
                        •
                        {{ $pembayaran->metode_pembayaran === 'transfer_bank'
                ? 'Transfer Bank'
                : 'Tunai' }}
                    </small>

                    <small>
                        {{ $pembayaran->catatan ?? '' }}
                    </small>

                    @if($pembayaran->status_pembayaran === 'ditolak')
                        <small class="payment-rejection-text">
                            Alasan penolakan:
                            {{ $pembayaran->alasan_penolakan ?? 'Tidak ada keterangan.' }}
                        </small>
                    @endif
                </div>

                <div class="resident-list-right">
                    <strong>
                        Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                    </strong>

                    <span class="resident-status-badge status-{{ $pembayaran->status_pembayaran }}">
                        {{ ucfirst(str_replace('_', ' ', $pembayaran->status_pembayaran)) }}
                    </span>

                    @if($pembayaran->bukti_pembayaran)
                        <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank" rel="noopener noreferrer"
                            class="payment-proof-link">
                            Lihat Bukti
                        </a>
                    @endif
                </div>
            </div>

        @empty
            <div class="resident-empty">
                Belum ada transaksi pembayaran untuk tagihan ini.
            </div>
        @endforelse

    </div>

    <a href="{{ route('penghuni.tagihan.index') }}" class="resident-back-link">
        ← Kembali ke Daftar Tagihan
    </a>

    <script>
        // Pilihan metode pembayaran
        const metodePembayaran = document.getElementById('metode_pembayaran');
        const buktiGroup = document.getElementById('buktiPembayaranGroup');
        const buktiInput = document.getElementById('bukti_pembayaran');

        function toggleBuktiPembayaran() {
            if (!metodePembayaran || !buktiGroup || !buktiInput) return;

            const isTransfer = metodePembayaran.value === 'transfer_bank';

            buktiGroup.style.display = isTransfer ? 'flex' : 'none';
            buktiInput.required = isTransfer;

            if (!isTransfer) {
                buktiInput.value = '';
                document.getElementById('buktiPreviewContainer').style.display = 'none';
            }
        }

        if (metodePembayaran) {
            metodePembayaran.addEventListener('change', toggleBuktiPembayaran);
            toggleBuktiPembayaran();
        }

        // Preview bukti pembayaran
        if (buktiInput) {
            buktiInput.addEventListener('change', function (event) {
                const file = event.target.files[0];

                if (file) {
                    const preview = document.getElementById('buktiPreview');
                    const container = document.getElementById('buktiPreviewContainer');

                    preview.src = URL.createObjectURL(file);
                    container.style.display = 'block';
                }
            });
        }
    </script>

@endsection