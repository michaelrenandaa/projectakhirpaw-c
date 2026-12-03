@extends('layouts.pemilik')

@section('title', 'Edit Fasilitas')

@section('content')

    
    <div class="page-heading">
        <h1>Edit Fasilitas</h1>
        <p>Perbarui informasi fasilitas Kostify.</p>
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

    
    <form
        action="{{ route('pemilik.fasilitas.update', $fasilitas->id_fasilitas) }}"
        method="POST"
        enctype="multipart/form-data"
        class="facility-edit-form"
    >

        @csrf
        @method('PUT')

        <div class="facility-edit-card">

            <h3>Informasi Fasilitas</h3>

            <div class="facility-edit-info-grid">

                
                <div class="facility-edit-field">

                    <label for="nama_fasilitas">
                        Nama Fasilitas <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="nama_fasilitas"
                        id="nama_fasilitas"
                        class="form-input"
                        value="{{ old('nama_fasilitas', $fasilitas->nama_fasilitas) }}"
                        required
                    >

                </div>

                
                <div class="facility-edit-field">

                    <label for="kategori">
                        Kategori <span>*</span>
                    </label>

                    <select
                        name="kategori"
                        id="kategori"
                        class="form-input"
                        required
                    >

                        <option value="">Pilih Kategori</option>

                        @foreach([
                            'Elektronik',
                            'Perabot',
                            'Sanitasi',
                            'Internet',
                            'Umum',
                            'Keamanan'
                        ] as $kategori)

                            <option
                                value="{{ $kategori }}"
                                {{ old('kategori', $fasilitas->kategori) == $kategori ? 'selected' : '' }}
                            >
                                {{ $kategori }}
                            </option>

                        @endforeach

                    </select>

                </div>

                
                <div class="facility-edit-field">

                    <label for="ikon">
                        Ikon Fasilitas
                    </label>

                    <input
                        type="text"
                        name="ikon"
                        id="ikon"
                        class="form-input"
                        value="{{ old('ikon', $fasilitas->ikon) }}"
                        placeholder="Contoh: wifi atau"
                    >

                </div>

                
                <div class="facility-edit-field facility-edit-full">

                    <label for="deskripsi">
                        Deskripsi Fasilitas
                    </label>

                    <textarea
                        name="deskripsi"
                        id="deskripsi"
                        class="form-input"
                        rows="3"
                        placeholder="Masukkan deskripsi fasilitas..."
                    >{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>

                </div>

            </div>

        </div>

        <div class="facility-edit-bottom">

            
            <div class="facility-edit-card">

                <h3>Foto Fasilitas</h3>

                
                @if($fasilitas->foto_fasilitas)

                    <div class="facility-current-photo">

                        <small>Foto saat ini</small>

                        <img
                            src="{{ asset('storage/' . $fasilitas->foto_fasilitas) }}"
                            alt="{{ $fasilitas->nama_fasilitas }}"
                        >

                    </div>

                @else

                    <div class="facility-no-photo">
                        <small>Belum ada foto fasilitas.</small>
                    </div>

                @endif

                
                <div class="facility-edit-field">

                    <label for="foto_fasilitas">
                        Ganti Foto Fasilitas
                    </label>

                    <input
                        type="file"
                        name="foto_fasilitas"
                        id="foto_fasilitas"
                        class="form-input"
                        accept=".jpg,.jpeg,.png"
                    >

                    <small class="facility-edit-help">
                        Format JPG, JPEG, PNG. Maksimal 2 MB.
                    </small>

                </div>

                <div
                    class="facility-new-preview"
                    id="previewContainer"
                    style="display:none;"
                >

                    <small>Preview foto baru</small>

                    <img
                        id="preview"
                        src=""
                        alt="Preview Foto Baru"
                    >

                </div>

            </div>

            <div class="facility-edit-card">

                <h3>Status Fasilitas</h3>

                <div class="facility-edit-field">

                    <label for="status_fasilitas">
                        Status <span>*</span>
                    </label>

                    <select
                        name="status_fasilitas"
                        id="status_fasilitas"
                        class="form-input"
                        required
                    >

                        <option
                            value="aktif"
                            {{ old('status_fasilitas', $fasilitas->status_fasilitas) == 'aktif' ? 'selected' : '' }}
                        >
                            Aktif
                        </option>

                        <option
                            value="tidak_aktif"
                            {{ old('status_fasilitas', $fasilitas->status_fasilitas) == 'tidak_aktif' ? 'selected' : '' }}
                        >
                            Tidak Aktif
                        </option>

                    </select>

                    <small class="facility-edit-help">
                        Fasilitas tidak aktif tidak digunakan untuk kamar baru.
                    </small>

                </div>

            </div>

        </div>

        <div class="facility-edit-actions">

            <a
                href="{{ route('pemilik.fasilitas.index') }}"
                class="btn-secondary"
            >
                Batal
            </a>

            <button type="submit" class="btn-green">
                Simpan Perubahan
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