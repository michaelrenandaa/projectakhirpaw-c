@extends('layouts.penghuni')

@section('title', 'Ajukan Sewa')
@section('page-heading', 'Pengajuan Sewa')

@section('content')

<div class="resident-rental-create-page">

    <div class="room-page-heading">
        <div>
            <h2>Ajukan Penyewaan Kamar</h2>
            <p>Pilih kamar dan tentukan rencana masa sewa yang kamu inginkan.</p>
        </div>

        <a href="{{ route('penghuni.pengajuan-sewa.index') }}"
           class="resident-reset-button">
            Kembali
        </a>
    </div>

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


    @if($kamars->isNotEmpty())

        <div class="resident-panel resident-rental-form-card">

            <form action="{{ route('penghuni.pengajuan-sewa.store') }}"
                  method="POST">

                @csrf

                <div class="rental-form-grid">

                    <div class="resident-rental-form-section rental-section-room">

                        <div class="rental-section-heading">
                            <h3>Pilih Kamar</h3>
                            <p>Pilih kamar yang ingin kamu sewa.</p>
                        </div>

                        <div class="resident-form-group">
                            <label for="id_kamar">Kamar yang Dipilih</label>

                            <select name="id_kamar" id="id_kamar" required>
                                <option value="">Pilih kamar</option>

                                @foreach($kamars as $kamar)
                                    <option
                                        value="{{ $kamar->id_kamar }}"
                                        data-harga="{{ $kamar->harga_per_bulan }}"
                                        data-luas="{{ $kamar->luas_kamar ?? '-' }}"
                                        data-deskripsi="{{ $kamar->deskripsi ?? '-' }}"
                                        data-fasilitas="{{ $kamar->fasilitas->where('status_fasilitas', 'aktif')->pluck('nama_fasilitas')->implode(', ') }}"
                                        {{ old('id_kamar') == $kamar->id_kamar ? 'selected' : '' }}
                                    >
                                        Kamar {{ $kamar->nomor_kamar }} -
                                        Rp{{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}/bulan
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="rentalRoomPreview"
                             class="rental-room-preview"
                             style="display:none;">

                            <span class="resident-overline">INFORMASI KAMAR</span>

                            <div class="survey-preview-grid">
                                <div>
                                    <small>Harga Per Bulan</small>
                                    <strong id="rentalPreviewHarga">-</strong>
                                </div>

                                <div>
                                    <small>Luas Kamar</small>
                                    <strong id="rentalPreviewLuas">-</strong>
                                </div>
                            </div>

                            <div class="rental-preview-description-grid">

                                <div class="survey-preview-description">
                                    <small>Deskripsi Kamar</small>
                                    <p id="rentalPreviewDeskripsi">-</p>
                                </div>

                                <div class="survey-preview-description">
                                    <small>Fasilitas Kamar</small>
                                    <p id="rentalPreviewFasilitas">-</p>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="resident-rental-form-section rental-section-schedule">

                        <div class="rental-section-heading">
                            <h3>Rencana Masa Sewa</h3>
                            <p>Tentukan tanggal mulai dan durasi sewa.</p>
                        </div>

                        <div class="rental-schedule-fields">

                            <div class="resident-form-group">
                                <label for="tanggal_mulai">Tanggal Mulai Sewa</label>

                                <input
                                    type="date"
                                    name="tanggal_mulai"
                                    id="tanggal_mulai"
                                    min="{{ now()->format('Y-m-d') }}"
                                    value="{{ old('tanggal_mulai') }}"
                                    required
                                >
                            </div>

                            <div class="resident-form-group">
                                <label for="durasi_bulan">Durasi Sewa</label>

                                <select name="durasi_bulan" id="durasi_bulan" required>
                                    <option value="">Pilih durasi sewa</option>

                                    @for($bulan = 1; $bulan <= 24; $bulan++)
                                        <option
                                            value="{{ $bulan }}"
                                            {{ old('durasi_bulan') == $bulan ? 'selected' : '' }}
                                        >
                                            {{ $bulan }} Bulan
                                        </option>
                                    @endfor
                                </select>
                            </div>

                        </div>

                    </div>

                    <div class="resident-rental-form-section rental-section-estimation">

                        <div class="rental-section-heading">
                            <h3>Estimasi Biaya Sewa</h3>
                            <p>Perkiraan biaya berdasarkan kamar dan durasi.</p>
                        </div>

                        <div class="rental-estimation-card">

                            <div class="rental-estimation-row">
                                <span>Harga Per Bulan</span>
                                <strong id="rentalHargaBulanan">Rp0</strong>
                            </div>

                            <div class="rental-estimation-row">
                                <span>Durasi Sewa</span>
                                <strong id="rentalDurasi">-</strong>
                            </div>

                            <div class="rental-estimation-row">
                                <span>Estimasi Tanggal Selesai</span>
                                <strong id="rentalTanggalSelesai">-</strong>
                            </div>

                            <div class="rental-estimation-total">
                                <span>Estimasi Total Pembayaran</span>
                                <strong id="rentalEstimasiTotal">Rp0</strong>
                            </div>

                        </div>

                        <small class="rental-estimation-note">
                            Estimasi dihitung dari harga kamar dikalikan durasi sewa.
                            Nominal final mengikuti data kamar yang tersimpan di sistem.
                        </small>

                    </div>

                    <div class="resident-rental-form-section rental-section-note">

                        <div class="rental-section-heading">
                            <h3>Catatan Tambahan</h3>
                            <p>Tambahkan informasi jika diperlukan.</p>
                        </div>

                        <div class="resident-form-group">
                            <label for="catatan">Catatan (Opsional)</label>

                            <textarea
                                name="catatan"
                                id="catatan"
                                rows="4"
                                maxlength="1000"
                                placeholder="Tuliskan informasi tambahan kepada pemilik kos..."
                            >{{ old('catatan') }}</textarea>
                        </div>

                    </div>

                    <div class="resident-rental-form-section rental-section-terms">

                        <div class="rental-section-heading">
                            <h3>Syarat dan Ketentuan Sewa</h3>
                            <p>Baca dan setujui ketentuan sebelum mengirim pengajuan.</p>
                        </div>

                        <div class="rental-terms-card">

                            <strong>Ketentuan Penyewaan Kostify</strong>

                            <ol>
                                <li>
                                    Penghuni wajib menjaga kebersihan dan fasilitas kamar.
                                </li>

                                <li>
                                    Penghuni wajib mematuhi peraturan yang berlaku di lingkungan kos.
                                </li>

                                <li>
                                    Pembayaran sewa dilakukan sesuai tagihan yang diterbitkan pemilik kos.
                                </li>

                                <li>
                                    Penghuni bertanggung jawab atas kerusakan fasilitas akibat kelalaian pribadi.
                                </li>

                                <li>
                                    Penyewaan kamar mengikuti periode dan ketentuan yang telah disepakati.
                                </li>
                            </ol>

                            <label class="rental-terms-checkbox">
                                <input
                                    type="checkbox"
                                    name="syarat_disetujui"
                                    value="1"
                                    {{ old('syarat_disetujui') ? 'checked' : '' }}
                                    required
                                >

                                <span>
                                    Saya telah membaca dan menyetujui syarat dan ketentuan penyewaan kamar.
                                </span>
                            </label>

                        </div>

                    </div>

                </div>

                <div class="complaint-information rental-form-notice">

                    <strong>Informasi Pengajuan</strong>

                    <p>
                        Pengajuan sewa akan dikirim kepada pemilik kos.
                        Penyewaan belum dianggap disetujui sebelum pemilik kos
                        memberikan persetujuan.
                    </p>

                </div>

                <div class="resident-profile-actions rental-form-actions">

                    <a href="{{ route('penghuni.pengajuan-sewa.index') }}"
                       class="resident-reset-button">
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="resident-save-button"
                        onclick="return confirm('Apakah kamu yakin ingin mengirim pengajuan sewa ini?')"
                    >
                        Kirim Pengajuan Sewa
                    </button>

                </div>

            </form>

        </div>

    @else

        <div class="resident-panel resident-no-room">
            <h2>Belum Ada Kamar Tersedia</h2>
        </div>

    @endif

</div>

<script>
    const rentalKamar = document.getElementById('id_kamar');
    const rentalDuration = document.getElementById('durasi_bulan');
    const rentalStart = document.getElementById('tanggal_mulai');

    const rentalPreview = document.getElementById('rentalRoomPreview');

    function formatRupiah(angka) {
        return 'Rp' + Number(angka).toLocaleString('id-ID');
    }

    function formatTanggal(date) {
        return new Intl.DateTimeFormat('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        }).format(date);
    }

    function hitungTanggalSelesai(tanggal, durasi) {
        const hasil = new Date(
            tanggal.getFullYear(),
            tanggal.getMonth() + durasi,
            1
        );

        const hariTerakhir = new Date(
            hasil.getFullYear(),
            hasil.getMonth() + 1,
            0
        ).getDate();

        hasil.setDate(Math.min(tanggal.getDate(), hariTerakhir));
        hasil.setDate(hasil.getDate() - 1);

        return hasil;
    }

    function updateRentalPreview() {
        const option = rentalKamar?.options[rentalKamar.selectedIndex];

        if (!option || !option.value) {
            if (rentalPreview) {
                rentalPreview.style.display = 'none';
            }

            document.getElementById('rentalHargaBulanan').textContent = 'Rp0';
            document.getElementById('rentalDurasi').textContent = '-';
            document.getElementById('rentalTanggalSelesai').textContent = '-';
            document.getElementById('rentalEstimasiTotal').textContent = 'Rp0';

            return;
        }

        const harga = Number(option.dataset.harga || 0);
        const luas = option.dataset.luas || '-';
        const deskripsi = option.dataset.deskripsi || '-';
        const fasilitas = option.dataset.fasilitas || 'Belum ada fasilitas terdaftar';

        document.getElementById('rentalPreviewHarga').textContent = formatRupiah(harga);
        document.getElementById('rentalPreviewLuas').textContent =
            luas === '-' ? '-' : luas + ' m²';

        document.getElementById('rentalPreviewDeskripsi').textContent = deskripsi;
        document.getElementById('rentalPreviewFasilitas').textContent = fasilitas;

        rentalPreview.style.display = 'block';

        updateRentalEstimate();
    }

    function updateRentalEstimate() {
        const option = rentalKamar?.options[rentalKamar.selectedIndex];
        const durasi = Number(rentalDuration?.value || 0);
        const harga = Number(option?.dataset.harga || 0);
        const tanggal = rentalStart?.value;

        document.getElementById('rentalHargaBulanan').textContent =
            formatRupiah(harga);

        document.getElementById('rentalDurasi').textContent =
            durasi ? durasi + ' Bulan' : '-';

        document.getElementById('rentalEstimasiTotal').textContent =
            formatRupiah(harga * durasi);

        if (tanggal && durasi) {
            const [tahun, bulan, hari] = tanggal.split('-').map(Number);
            const tanggalMulai = new Date(tahun, bulan - 1, hari);
            const tanggalSelesai = hitungTanggalSelesai(tanggalMulai, durasi);

            document.getElementById('rentalTanggalSelesai').textContent =
                formatTanggal(tanggalSelesai);
        } else {
            document.getElementById('rentalTanggalSelesai').textContent = '-';
        }
    }

    if (rentalKamar) {
        rentalKamar.addEventListener('change', updateRentalPreview);
        updateRentalPreview();
    }

    if (rentalDuration) {
        rentalDuration.addEventListener('change', updateRentalEstimate);
    }

    if (rentalStart) {
        rentalStart.addEventListener('change', updateRentalEstimate);
    }
</script>

@endsection