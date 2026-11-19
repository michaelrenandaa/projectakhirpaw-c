@extends('layouts.pemilik')

@section('title', 'Tambah Fasilitas')

@section('content')

    <div class="page-heading">
        <h1>Tambah Fasilitas</h1>
        <p>Tambahkan fasilitas baru yang tersedia di Kost Harmoni.</p>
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

    <form action="{{ route('pemilik.fasilitas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-card">

            <div class="card-title">
                <h3>Informasi Fasilitas</h3>
            </div>

            <div class="form-row">

                <div class="form-group-custom">
                    <label>Nama Fasilitas *</label>

                    <input type="text" name="nama_fasilitas" class="form-input" placeholder="Contoh: WiFi"
                        value="{{ old('nama_fasilitas') }}" required>
                </div>

                <div class="form-group-custom">
                    <label>Kategori Fasilitas *</label>

                    <select name="kategori" class="form-input" required>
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

            </div>

            <div class="form-group-custom">
                <label>Deskripsi Fasilitas</label>

                <textarea name="deskripsi" class="form-input" placeholder="Jelaskan fasilitas yang tersedia..."
                    rows="4">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-group-custom">
                <label>Ikon Fasilitas</label>

                <input type="text" name="ikon" class="form-input" placeholder="Contoh: wifi, air-conditioning, atau 📶"
                    value="{{ old('ikon') }}">

                <small style="display:block;color:#888;margin-top:7px;">
                    Masukkan nama ikon atau simbol sederhana sebagai penanda fasilitas.
                </small>
            </div>

        </div>


        <div class="form-card">

            <div class="card-title">
                <h3>Foto Fasilitas</h3>
            </div>

            <div class="form-group-custom">

                <label>Upload Foto (Opsional)</label>

                <input type="file" name="foto_fasilitas" id="foto_fasilitas" class="form-input" accept=".jpg,.jpeg,.png">

                <small style="display:block;color:#888;margin-top:8px;">
                    Format JPG, JPEG, PNG. Maksimal ukuran 2 MB.
                </small>

                <div style="margin-top:15px;">

                    <img id="preview" alt="Preview Foto Fasilitas"
                        style="display:none;width:200px;height:140px;object-fit:cover;border-radius:12px;">

                </div>

            </div>

        </div>


        <div class="form-card">

            <div class="card-title">
                <h3>Status Fasilitas</h3>
            </div>

            <div class="form-group-custom">

                <label>Status *</label>

                <select name="status_fasilitas" class="form-input" required>
                    <option value="aktif" {{ old('status_fasilitas', 'aktif') == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="tidak_aktif" {{ old('status_fasilitas') == 'tidak_aktif' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>

                </select>

                <small style="display:block;color:#888;margin-top:7px;">
                    Fasilitas aktif dapat dipilih ketika mengelola fasilitas kamar.
                </small>

            </div>

        </div>


        <div style="display:flex;justify-content:flex-end;gap:12px;margin-bottom:25px;">

            <a href="{{ route('pemilik.fasilitas.index') }}" class="btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn-green">
                Simpan Fasilitas
            </button>

        </div>

    </form>


    <script>
        const inputFoto = document.getElementById('foto_fasilitas');
        const preview = document.getElementById('preview');

        inputFoto.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (!file) {
                preview.style.display = 'none';
                preview.removeAttribute('src');
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Gunakan format JPG, JPEG, atau PNG.');

                inputFoto.value = '';
                preview.style.display = 'none';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');

                inputFoto.value = '';
                preview.style.display = 'none';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(file);
        });
    </script>

@endsection