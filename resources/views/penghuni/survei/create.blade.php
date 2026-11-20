@extends('layouts.penghuni')

@section('title', 'Ajukan Survei')
@section('page-heading', 'Pengajuan Survei')

@section('content')

    <div class="room-page-heading">
        <div>
            <h2>Ajukan Jadwal Survei</h2>
            <p>Pilih kamar dan tentukan waktu kunjungan yang kamu inginkan.</p>
        </div>

        <a href="{{ route('penghuni.survei.index') }}" class="resident-reset-button">
            ← Kembali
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

        <div class="resident-panel resident-survey-form-card">

            <form action="{{ route('penghuni.survei.store') }}" method="POST">

                @csrf

                <div class="resident-form-group">
                    <label for="id_kamar">Pilih Kamar</label>

                    <select name="id_kamar" id="id_kamar" required>
                        <option value="">Pilih kamar yang ingin disurvei</option>

                        @foreach($kamars as $kamar)
                            <option value="{{ $kamar->id_kamar }}"
                                data-harga="{{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}"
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
                        <small>Deskripsi</small>
                        <p id="previewDeskripsi">-</p>
                    </div>

                    <div class="survey-preview-description">
                        <small>Fasilitas</small>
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
                        Jadwal survei baru dianggap disetujui setelah mendapatkan
                        konfirmasi dari pemilik.
                    </p>
                </div>

                <div class="resident-profile-actions">
                    <a href="{{ route('penghuni.survei.index') }}" class="resident-reset-button">
                        Batal
                    </a>

                    <button type="submit" class="resident-save-button"
                        onclick="return confirm('Apakah kamu yakin ingin mengajukan jadwal survei ini?')">
                        Kirim Pengajuan
                    </button>
                </div>

            </form>

        </div>

    @else

        <div class="resident-panel resident-no-room">
            <div class="no-room-icon">⌂</div>

            <h2>Belum Ada Kamar Tersedia</h2>

            <p>
                Saat ini belum ada kamar yang tersedia untuk disurvei.
                Silakan periksa kembali nanti.
            </p>

            <a href="{{ route('penghuni.survei.index') }}" class="resident-detail-button">
                Kembali ke Pengajuan Survei
            </a>
        </div>

    @endif

    <script>
        const kamarSelect = document.getElementById('id_kamar');
        const roomPreview = document.getElementById('surveyRoomPreview');

        function updateRoomPreview() {
            if (!kamarSelect || !roomPreview) return;

            const selectedOption = kamarSelect.options[kamarSelect.selectedIndex];

            if (!selectedOption || !selectedOption.value) {
                roomPreview.style.display = 'none';
                return;
            }

            document.getElementById('previewHarga').textContent =
                'Rp' + selectedOption.dataset.harga;

            document.getElementById('previewLuas').textContent =
                selectedOption.dataset.luas + ' m²';

            document.getElementById('previewDeskripsi').textContent =
                selectedOption.dataset.deskripsi || '-';

            document.getElementById('previewFasilitas').textContent =
                selectedOption.dataset.fasilitas || 'Belum ada fasilitas terdaftar';

            roomPreview.style.display = 'block';
        }

        if (kamarSelect) {
            kamarSelect.addEventListener('change', updateRoomPreview);
            updateRoomPreview();
        }
    </script>

@endsection