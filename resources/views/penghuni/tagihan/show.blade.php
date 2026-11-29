@extends('layouts.penghuni')

@section('title', 'Detail Tagihan')
@section('page-heading', 'Detail Tagihan')

@section('content')

    <div class="resident-invoice-detail-page">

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

        <div class="invoice-status-card">

            <div class="invoice-status-main">
                <span class="invoice-overline">STATUS TAGIHAN</span>

                <h3>{{ $statusLabel }}</h3>

                <small>{{ $tagihan->kode_tagihan }}</small>
            </div>

            <span class="invoice-status-badge status-{{ $tagihan->status_tagihan }}">
                {{ $statusLabel }}
            </span>

        </div>

        <div class="resident-panel invoice-section-card">

            <div class="invoice-section-heading">
                <div>
                    <h3>Rincian Tagihan</h3>
                    <p>Informasi lengkap tagihan penyewaan kamar.</p>
                </div>
            </div>

            <div class="invoice-detail-info-grid">

                <div class="invoice-detail-info-item">
                    <small>Kode Tagihan</small>
                    <strong>{{ $tagihan->kode_tagihan }}</strong>
                </div>

                <div class="invoice-detail-info-item">
                    <small>Jenis Tagihan</small>
                    <strong>
                        {{ ucfirst(str_replace('_', ' ', $tagihan->jenis_tagihan)) }}
                    </strong>
                </div>

                <div class="invoice-detail-info-item">
                    <small>Nomor Kamar</small>
                    <strong>{{ $kamar->nomor_kamar ?? '-' }}</strong>
                </div>

                <div class="invoice-detail-info-item">
                    <small>Tanggal Terbit</small>
                    <strong>
                        {{ $tagihan->tanggal_terbit
        ? \Carbon\Carbon::parse($tagihan->tanggal_terbit)->format('d/m/Y')
        : '-'
                                }}
                    </strong>
                </div>

                <div class="invoice-detail-info-item">
                    <small>Jatuh Tempo</small>
                    <strong>
                        {{ $tagihan->tanggal_jatuh_tempo
        ? \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->format('d/m/Y')
        : '-'
                                }}
                    </strong>
                </div>

                <div class="invoice-detail-info-item">
                    <small>Periode Tagihan</small>
                    <strong>
                        {{ $tagihan->periode_mulai
        ? \Carbon\Carbon::parse($tagihan->periode_mulai)->format('d/m/Y')
        : '-'
                                }}
                        –
                        {{ $tagihan->periode_selesai
        ? \Carbon\Carbon::parse($tagihan->periode_selesai)->format('d/m/Y')
        : '-'
                                }}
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

        <div class="invoice-summary-history-grid">

            <div class="resident-panel invoice-section-card invoice-summary-card">

                <div class="invoice-section-heading">
                    <div>
                        <h3>Ringkasan Pembayaran</h3>
                        <p>Rincian pembayaran tagihan kamu.</p>
                    </div>
                </div>

                <div class="invoice-summary-list">

                    <div class="invoice-summary-row">
                        <span>Total Tagihan</span>
                        <strong>
                            Rp{{ number_format($tagihan->jumlah_tagihan, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="invoice-summary-row">
                        <span>Total Pembayaran Berhasil</span>
                        <strong class="invoice-summary-paid">
                            Rp{{ number_format($totalTerbayar, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="invoice-summary-row">
                        <span>Menunggu Verifikasi</span>
                        <strong class="invoice-summary-pending">
                            Rp{{ number_format($totalMenunggu, 0, ',', '.') }}
                        </strong>
                    </div>

                </div>

                <div class="invoice-remaining-card">
                    <div>
                        <span>Sisa Tagihan yang Dapat Dibayar</span>
                        <small>Jumlah yang masih harus diselesaikan.</small>
                    </div>

                    <strong>
                        Rp{{ number_format($sisaTagihan, 0, ',', '.') }}
                    </strong>
                </div>

            </div>

            <div class="resident-panel invoice-section-card invoice-history-card">

                <div class="invoice-section-heading invoice-history-title">
                    <div>
                        <h3>Riwayat Pembayaran</h3>
                        <p>Daftar transaksi untuk tagihan ini.</p>
                    </div>

                    <span>{{ $tagihan->pembayarans->count() }} Transaksi</span>
                </div>

                <div class="invoice-history-list">

                    @forelse($tagihan->pembayarans->sortByDesc('created_at') as $pembayaran)

                                <div class="invoice-history-item">

                                    <div class="invoice-history-main">

                                        <div class="invoice-history-icon">Rp</div>

                                        <div class="invoice-history-information">

                                            <strong>
                                                {{ $pembayaran->kode_pembayaran }}
                                            </strong>

                                            <small>
                                                {{ $pembayaran->dibayar_pada
                        ? \Carbon\Carbon::parse($pembayaran->dibayar_pada)->format('d/m/Y H:i')
                        : '-'
                                                                                    }}
                                                •
                                                {{ $pembayaran->metode_pembayaran === 'transfer_bank'
                        ? 'Transfer Bank'
                        : 'Tunai'
                                                                                    }}
                                            </small>

                                            @if($pembayaran->catatan)
                                                <small>
                                                    Catatan: {{ $pembayaran->catatan }}
                                                </small>
                                            @endif

                                            @if($pembayaran->status_pembayaran === 'ditolak')
                                                <small class="payment-rejection-text">
                                                    Alasan penolakan:
                                                    {{ $pembayaran->alasan_penolakan ?? 'Tidak ada keterangan.' }}
                                                </small>
                                            @endif

                                        </div>

                                    </div>

                                    <div class="invoice-history-side">

                                        <strong class="invoice-history-amount">
                                            Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                                        </strong>

                                        <span class="resident-status-badge status-{{ $pembayaran->status_pembayaran }}">
                                            {{ ucfirst(str_replace('_', ' ', $pembayaran->status_pembayaran)) }}
                                        </span>

                                        @if($pembayaran->bukti_pembayaran)
                                            <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank"
                                                rel="noopener noreferrer" class="payment-proof-link">
                                                Lihat Bukti
                                            </a>
                                        @endif

                                    </div>

                                </div>

                    @empty

                        <div class="invoice-history-empty">
                            <div class="invoice-history-empty-icon">—</div>

                            <strong>Belum Ada Transaksi</strong>

                            <p>Belum ada pembayaran yang tercatat untuk tagihan ini.</p>
                        </div>

                    @endforelse

                </div>

            </div>

        </div>

        @if($bisaMembayar)

            <div class="resident-panel invoice-section-card">

                <div class="invoice-section-heading">
                    <div>
                        <h3>Kirim Pembayaran</h3>
                        <p>Lengkapi informasi pembayaran sesuai jumlah tagihan yang tersisa.</p>
                    </div>
                </div>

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

                        <div class="resident-form-group invoice-form-note">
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

        @endif

        <div class="invoice-back-wrapper">
            <a href="{{ route('penghuni.tagihan.index') }}" class="resident-back-link">
                Kembali ke Daftar Tagihan
            </a>
        </div>

    </div>

    <script>
        const metodePembayaran = document.getElementById('metode_pembayaran');
        const buktiGroup = document.getElementById('buktiPembayaranGroup');
        const buktiInput = document.getElementById('bukti_pembayaran');
        const buktiPreview = document.getElementById('buktiPreview');
        const buktiPreviewContainer = document.getElementById('buktiPreviewContainer');

        function toggleBuktiPembayaran() {
            if (!metodePembayaran || !buktiGroup || !buktiInput) return;

            const isTransfer = metodePembayaran.value === 'transfer_bank';

            buktiGroup.style.display = isTransfer ? 'flex' : 'none';
            buktiInput.required = isTransfer;

            if (!isTransfer) {
                buktiInput.value = '';

                if (buktiPreviewContainer) {
                    buktiPreviewContainer.style.display = 'none';
                }

                if (buktiPreview) {
                    buktiPreview.src = '';
                }
            }
        }

        if (metodePembayaran) {
            metodePembayaran.addEventListener('change', toggleBuktiPembayaran);
            toggleBuktiPembayaran();
        }

        if (buktiInput) {
            buktiInput.addEventListener('change', function (event) {
                const file = event.target.files[0];

                if (!file) {
                    buktiPreviewContainer.style.display = 'none';
                    buktiPreview.src = '';
                    return;
                }

                if (file.type.startsWith('image/')) {
                    buktiPreview.src = URL.createObjectURL(file);
                    buktiPreviewContainer.style.display = 'block';
                } else {
                    buktiPreviewContainer.style.display = 'none';
                    buktiPreview.src = '';
                }
            });
        }
    </script>

@endsection