@extends('layouts.penghuni')

@section('title', 'Ajukan Survei')
@section('page-heading', 'Ajukan Survei')

@section('content')

    <div class="resident-survey-create-page">

        <div class="room-page-heading">
            <div>
                <h2>Ajukan Jadwal Survei</h2>
                <p>Pilih kamar dan tentukan waktu kunjungan yang kamu inginkan.</p>
            </div>

            <a href="{{ route('penghuni.survei.index') }}" class="resident-reset-button">
                Kembali
            </a>
        </div>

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

        @if(session('error'))
            <div class="resident-alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="resident-panel resident-survey-form-card">

            <form action="{{ route('penghuni.survei.store') }}" method="POST">

                @csrf

                <div class="resident-form-group">

                    <label for="id_kamar">Pilih Kamar</label>

                    <select name="id_kamar" id="id_kamar" required>

                        <option value="">Pilih kamar yang ingin disurvei</option>

                        @foreach($kamars as $kamar)

                            <option value="{{ $kamar->id_kamar }}" data-harga="{{ $kamar->harga_per_bulan }}"
                                data-luas="{{ $kamar->luas_kamar ?? '-' }}" data-deskripsi="{{ $kamar->deskripsi ?? '-' }}"
                                data-fasilitas="{{ $kamar->fasilitas->where('status_fasilitas', 'aktif')->pluck('nama_fasilitas')->implode(', ') }}"
                                {{ old('id_kamar') == $kamar->id_kamar ? 'selected' : '' }}>
                                Kamar {{ $kamar->nomor_kamar }} -
                                Rp{{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}/bulan
                            </option>

                        @endforeach

                    </select>

                </div>

                <div id="surveyRoomPreview" class="survey-room-preview" style="display:none;">

                    <span class="resident-overline">INFORMASI KAMAR</span>

                    <div class="survey-preview-grid">

                        <div>
                            <small>Harga Per Bulan</small>
                            <strong id="previewHarga">-</strong>
                        </div>

                        <div>
                            <small>Luas Kamar</small>
                            <strong id="previewLuas">-</strong>
                        </div>

                    </div>

                    <div class="survey-preview-description">
                        <small>Deskripsi Kamar</small>
                        <p id="previewDeskripsi">-</p>
                    </div>

                    <div class="survey-preview-description">
                        <small>Fasilitas Kamar</small>
                        <p id="previewFasilitas">-</p>
                    </div>

                </div>

                <div class="resident-form-group">

                    <label for="tanggal_survei">Tanggal Survei</label>

                    <input type="date" name="tanggal_survei" id="tanggal_survei" min="{{ now()->format('Y-m-d') }}"
                        value="{{ old('tanggal_survei') }}" required>

                </div>

                <div class="resident-form-group">

                    <label for="waktu_survei">Waktu Survei</label>

                    <input type="time" name="waktu_survei" id="waktu_survei" value="{{ old('waktu_survei') }}" required>

                </div>

                <div class="resident-form-group">

                    <label for="catatan">Catatan (Opsional)</label>

                    <textarea name="catatan" id="catatan" rows="4" maxlength="1000"
                        placeholder="Tambahkan informasi atau pertanyaan kepada pemilik kos...">{{ old('catatan') }}</textarea>

                </div>

                <div class="complaint-information">

                    <strong>Informasi Pengajuan</strong>

                    <p>
                        Pengajuan survei akan dikirim kepada pemilik kos.
                        Jadwal survei baru dianggap disetujui setelah
                        mendapatkan konfirmasi dari pemilik.
                    </p>

                </div>

                <div class="resident-form-actions">

                    <a href="{{ route('penghuni.survei.index') }}" class="resident-cancel-button">
                        Batal
                    </a>

                    <button type="submit" class="resident-create-button"
                        onclick="return confirm('Apakah kamu yakin ingin mengirim pengajuan survei ini?')">
                        Kirim Pengajuan
                    </button>

                </div>

            </form>

        </div>

    </div>

    <script>
        const surveyRoomSelect = document.getElementById('id_kamar');
        const surveyRoomPreview = document.getElementById('surveyRoomPreview');

        function formatHargaSurvei(harga) {
            return 'Rp' + Number(harga).toLocaleString('id-ID');
        }

        function updateSurveyRoomPreview() {

            const selectedOption =
                surveyRoomSelect.options[surveyRoomSelect.selectedIndex];

            if (!selectedOption || !selectedOption.value) {
                surveyRoomPreview.style.display = 'none';
                return;
            }

            const harga = selectedOption.dataset.harga || 0;
            const luas = selectedOption.dataset.luas || '-';
            const deskripsi = selectedOption.dataset.deskripsi || '-';
            const fasilitas = selectedOption.dataset.fasilitas || '-';

            document.getElementById('previewHarga').textContent =
                formatHargaSurvei(harga);

            document.getElementById('previewLuas').textContent =
                luas === '-' ? '-' : luas + ' m²';

            document.getElementById('previewDeskripsi').textContent =
                deskripsi;

            document.getElementById('previewFasilitas').textContent =
                fasilitas;

            surveyRoomPreview.style.display = 'block';
        }

        surveyRoomSelect.addEventListener('change', updateSurveyRoomPreview);

        updateSurveyRoomPreview();
    </script>

@endsection