@extends('layouts.pemilik')

@section('title', 'Edit Kamar')

@section('content')

    
    <div class="page-heading">
        <div>
            <h1>Edit Kamar</h1>
            <p>Perbarui informasi kamar Kostify.</p>
        </div>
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
        action="{{ route('pemilik.kamar.update', $kamar->id_kamar) }}"
        method="POST"
        enctype="multipart/form-data"
        class="room-edit-form"
    >

        @csrf
        @method('PUT')

        <div class="room-edit-card">

            <h3>Informasi Kamar</h3>

            <div class="room-edit-info-grid">

                
                <div class="room-edit-field">

                    <label for="nomor_kamar">
                        Nomor Kamar <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="nomor_kamar"
                        id="nomor_kamar"
                        class="form-input"
                        value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}"
                        required
                    >

                </div>
                
                <div class="room-edit-field">

                    <label for="harga_per_bulan">
                        Harga Sewa per Bulan (Rp) <span>*</span>
                    </label>

                    <input
                        type="number"
                        name="harga_per_bulan"
                        id="harga_per_bulan"
                        class="form-input"
                        min="1"
                        value="{{ old('harga_per_bulan', $kamar->harga_per_bulan) }}"
                        required
                    >

                </div>

                
                <div class="room-edit-field">

                    <label for="luas_kamar">
                        Luas Kamar (m²)
                    </label>

                    <input
                        type="number"
                        name="luas_kamar"
                        id="luas_kamar"
                        class="form-input"
                        step="0.01"
                        min="0"
                        value="{{ old('luas_kamar', $kamar->luas_kamar) }}"
                    >

                </div>

                
                <div class="room-edit-field">

                    <label for="status_kamar">
                        Status Kamar
                    </label>

                    @if($kamar->status_kamar === 'terisi')

                        <input
                            type="text"
                            class="form-input"
                            value="Terisi"
                            readonly
                        >

                        <small class="room-edit-help">
                            Status kamar terisi tidak dapat diubah melalui form ini.
                        </small>

                    @else

                        <select
                            name="status_kamar"
                            id="status_kamar"
                            class="form-input"
                        >

                            <option
                                value="tersedia"
                                {{ old('status_kamar', $kamar->status_kamar) == 'tersedia' ? 'selected' : '' }}
                            >
                                Tersedia
                            </option>

                            <option
                                value="perbaikan"
                                {{ old('status_kamar', $kamar->status_kamar) == 'perbaikan' ? 'selected' : '' }}
                            >
                                Dalam Perbaikan
                            </option>

                        </select>

                    @endif

                </div>

                
                <div class="room-edit-field room-edit-full">

                    <label for="deskripsi">
                        Deskripsi Kamar
                    </label>

                    <textarea
                        name="deskripsi"
                        id="deskripsi"
                        class="form-input"
                        rows="3"
                        placeholder="Masukkan deskripsi kamar..."
                    >{{ old('deskripsi', $kamar->deskripsi) }}</textarea>

                </div>

            </div>

        </div>

        <div class="room-edit-bottom">
            
            <div class="room-edit-card">

                <h3>Foto Kamar</h3>

                @if($kamar->foto_kamar)

                    <div class="room-current-photo">

                        <small>Foto saat ini</small>

                        <img
                            src="{{ asset('storage/' . $kamar->foto_kamar) }}"
                            alt="Foto Kamar {{ $kamar->nomor_kamar }}"
                        >

                    </div>

                @else

                    <div class="room-no-photo">
                        <span>🏠</span>
                        <small>Belum ada foto kamar.</small>
                    </div>

                @endif
                
                <div class="room-edit-field">

                    <label for="foto_kamar">
                        Ganti Foto Kamar
                    </label>

                    <input
                        type="file"
                        name="foto_kamar"
                        id="foto_kamar"
                        class="form-input"
                        accept=".jpg,.jpeg,.png"
                    >

                    <small class="room-edit-help">
                        Format JPG, JPEG, PNG. Maksimal 2 MB.
                    </small>

                </div>

                <div class="room-new-preview" id="previewContainer" style="display:none;">

                    <small>Preview foto baru</small>

                    <img
                        id="preview"
                        src=""
                        alt="Preview foto baru"
                    >

                </div>

            </div>

            <div class="room-edit-card">

                <h3>Fasilitas Kamar</h3>

                <p class="room-edit-description">
                    Pilih fasilitas yang tersedia di kamar ini.
                </p>

                @php
                    $selectedFasilitas = old(
                        'fasilitas',
                        $kamar->fasilitas->pluck('id_fasilitas')->toArray()
                    );
                @endphp

                @if($fasilitas->isEmpty())

                    <p class="room-edit-help">
                        Belum ada fasilitas aktif yang terdaftar.
                    </p>

                @else

                    <div class="room-edit-facilities">

                        @foreach($fasilitas as $item)

                            <label class="room-facility-option">

                                <input
                                    type="checkbox"
                                    name="fasilitas[]"
                                    value="{{ $item->id_fasilitas }}"
                                    {{ in_array($item->id_fasilitas, $selectedFasilitas) ? 'checked' : '' }}
                                >

                                <span>
                                    {{ $item->nama_fasilitas }}
                                </span>

                            </label>

                        @endforeach

                    </div>

                @endif

            </div>

        </div>

        <div class="room-edit-actions">

            <a
                href="{{ route('pemilik.kamar.index') }}"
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

            const inputFoto = document.getElementById('foto_kamar');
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