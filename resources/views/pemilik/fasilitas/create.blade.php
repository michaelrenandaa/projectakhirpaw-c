@extends('layouts.pemilik')

@section('title', 'Tambah Fasilitas')

@section('content')

    <div class="page-heading">
        <h1>Tambah Fasilitas</h1>
        <p>Tambahkan fasilitas baru yang tersedia di Kostify.</p>
    </div>

    @if($errors->any())
        <div class="alert-danger">
            <strong>Periksa kembali data yang kamu masukkan.</strong>

            <ul style="margin:8px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pemilik.fasilitas.store') }}" method="POST" enctype="multipart/form-data"
        class="facility-create-form">

        @csrf

        <div class="facility-create-card">

            <h3>Informasi Fasilitas</h3>

            <div class="facility-create-info-grid">

                <div class="facility-create-field">

                    <label for="nama_fasilitas">
                        Nama Fasilitas <span>*</span>
                    </label>

                    <input type="text" name="nama_fasilitas" id="nama_fasilitas" class="form-input"
                        placeholder="Contoh: WiFi" value="{{ old('nama_fasilitas') }}" required>

                </div>

                <div class="facility-create-field">

                    <label for="kategori">
                        Kategori Fasilitas <span>*</span>
                    </label>

                    <select name="kategori" id="kategori" class="form-input" required>

                        <option value="">Pilih Kategori</option>

                        @foreach([
                                'Elektronik',
                                'Perabot',
                                'Sanitasi',
                                'Internet',
                                'Umum',
                                'Keamanan'
                            ] as $kategori)

                            <option value="{{ $kategori }}" {{ old('kategori') == $kategori ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="facility-create-field facility-create-full">

                    <label for="deskripsi">
                        Deskripsi Fasilitas
                    </label>

                    <textarea name="deskripsi" id="deskripsi" class="form-input" rows="3"
                        placeholder="Jelaskan fasilitas yang tersedia...">{{ old('deskripsi') }}</textarea>

                </div>

                <div class="facility-create-field facility-create-full">

                    <label for="ikon">
                        Ikon Fasilitas
                    </label>

                    <input type="text" name="ikon" id="ikon" class="form-input" placeholder="Contoh: wifi, air-conditioning"
                        value="{{ old('ikon') }}">

                </div>

            </div>

        </div>

        <div class="facility-create-bottom">

            <div class="facility-create-card">

                <h3>Foto Fasilitas</h3>

                <div class="facility-create-field">

                    <label for="foto_fasilitas">
                        Upload Foto (Opsional)
                    </label>

                    <input type="file" name="foto_fasilitas" id="foto_fasilitas" class="form-input"
                        accept=".jpg,.jpeg,.png">

                    <small class="facility-create-help">
                        Format JPG, JPEG, PNG. Maksimal ukuran 2 MB.
                    </small>

                </div>

                <div class="facility-create-preview" id="previewContainer" style="display:none;">

                    <small>Preview Foto</small>

                    <img id="preview" src="" alt="Preview Foto Fasilitas">

                </div>

            </div>

            <div class="facility-create-card">

                <h3>Status Fasilitas</h3>

                <div class="facility-create-field">

                    <label for="status_fasilitas">
                        Status <span>*</span>
                    </label>

                    <select name="status_fasilitas" id="status_fasilitas" class="form-input" required>

                        <option value="aktif" {{ old('status_fasilitas', 'aktif') == 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="tidak_aktif" {{ old('status_fasilitas') == 'tidak_aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>

                    <small class="facility-create-help">
                        Fasilitas aktif dapat dipilih ketika mengelola fasilitas kamar.
                    </small>

                </div>

            </div>

        </div>

        <div class="facility-create-actions">

            <a href="{{ route('pemilik.fasilitas.index') }}" class="btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn-green">
                Simpan Fasilitas
            </button>

        </div>

    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const inputFoto = document.getElementById('foto_fasilitas');
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('previewContainer');

            if (!inputFoto || !preview || !previewContainer) {
                return;
            }

            inputFoto.addEventListener('change', function (event) {

                const file = event.target.files[0];

                if (!file) {
                    preview.src = '';
                    previewContainer.style.display = 'none';
                    return;
                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/png'
                ];

                if (!allowedTypes.includes(file.type)) {
                    alert('Gunakan format JPG, JPEG, atau PNG.');

                    inputFoto.value = '';
                    preview.src = '';
                    previewContainer.style.display = 'none';

                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran foto maksimal 2 MB.');

                    inputFoto.value = '';
                    preview.src = '';
                    previewContainer.style.display = 'none';

                    return;
                }

                const reader = new FileReader();

                reader.onload = function (e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'flex';
                };

                reader.readAsDataURL(file);

            });

        });
    </script>

@endsection