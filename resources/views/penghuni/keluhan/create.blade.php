@extends('layouts.penghuni')

@section('title', 'Buat Keluhan')
@section('page-heading', 'Buat Keluhan')

@section('content')

    <div class="resident-complaint-create-page">

        <div class="room-page-heading">
            <div>
                <h2>Sampaikan Keluhan</h2>
                <p>Ceritakan kendala yang kamu alami agar dapat ditindaklanjuti pemilik kos.</p>
            </div>

            <a href="{{ route('penghuni.keluhan.index') }}" class="resident-reset-button">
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

        <div class="resident-panel resident-complaint-form-card">

            <form action="{{ route('penghuni.keluhan.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="resident-form-group">
                    <label for="judul">Judul Keluhan</label>

                    <input type="text" name="judul" id="judul" value="{{ old('judul') }}"
                        placeholder="Contoh: AC kamar tidak berfungsi" maxlength="255" required>
                </div>

                <div class="resident-form-group">
                    <label for="kategori">Kategori Keluhan</label>

                    <select name="kategori" id="kategori" required>
                        <option value="">Pilih kategori keluhan</option>

                        <option value="Fasilitas" {{ old('kategori') == 'Fasilitas' ? 'selected' : '' }}>
                            Fasilitas
                        </option>

                        <option value="Kebersihan" {{ old('kategori') == 'Kebersihan' ? 'selected' : '' }}>
                            Kebersihan
                        </option>

                        <option value="Keamanan" {{ old('kategori') == 'Keamanan' ? 'selected' : '' }}>
                            Keamanan
                        </option>

                        <option value="Air dan Listrik" {{ old('kategori') == 'Air dan Listrik' ? 'selected' : '' }}>
                            Air dan Listrik
                        </option>

                        <option value="Lingkungan" {{ old('kategori') == 'Lingkungan' ? 'selected' : '' }}>
                            Lingkungan
                        </option>

                        <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>
                            Lainnya
                        </option>
                    </select>
                </div>

                <div class="resident-form-group">
                    <label for="deskripsi">Deskripsi Keluhan</label>

                    <textarea name="deskripsi" id="deskripsi" rows="5" maxlength="3000"
                        placeholder="Jelaskan secara detail kendala yang kamu alami..."
                        required>{{ old('deskripsi') }}</textarea>

                    <small>
                        Maksimal 3.000 karakter. Jelaskan masalah agar pemilik kos
                        lebih mudah memahami keluhanmu.
                    </small>
                </div>

                <div class="resident-form-group">
                    <label for="lampiran">Lampiran (Opsional)</label>

                    <input type="file" name="lampiran" id="lampiran" accept=".jpg,.jpeg,.png,.webp,.pdf">

                    <small>
                        Format JPG, JPEG, PNG, WEBP, atau PDF.
                        Ukuran maksimal 2 MB.
                    </small>

                    <div id="lampiranPreview" class="complaint-file-preview" style="display:none;">

                        <img id="lampiranImage" src="" alt="Preview lampiran" style="display:none;">

                        <p id="lampiranFileName"></p>

                    </div>
                </div>

                <div class="resident-profile-actions">

                    <a href="{{ route('penghuni.keluhan.index') }}" class="resident-reset-button">
                        Batal
                    </a>

                    <button type="submit" class="resident-save-button"
                        onclick="return confirm('Apakah kamu yakin ingin mengirim keluhan ini?')">
                        Kirim Keluhan
                    </button>

                </div>

            </form>

        </div>

    </div>

    <script>
        const inputLampiran = document.getElementById('lampiran');
        const previewContainer = document.getElementById('lampiranPreview');
        const previewImage = document.getElementById('lampiranImage');
        const fileName = document.getElementById('lampiranFileName');

        inputLampiran.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (!file) {
                previewContainer.style.display = 'none';
                previewImage.style.display = 'none';
                previewImage.src = '';
                fileName.textContent = '';
                return;
            }

            previewContainer.style.display = 'block';
            fileName.textContent = 'File dipilih: ' + file.name;

            if (file.type.startsWith('image/')) {
                previewImage.src = URL.createObjectURL(file);
                previewImage.style.display = 'block';
            } else {
                previewImage.style.display = 'none';
                previewImage.src = '';
            }
        });
    </script>

@endsection