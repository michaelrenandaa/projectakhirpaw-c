@extends('layouts.pemilik')

@section('title', 'Tambah Kamar')

@section('content')

<div class="page-heading">
    <h1>Tambah Kamar</h1>
    <p>Tambahkan informasi kamar baru di Kostify.</p>
</div>

@if($errors->any())
    <div class="alert-danger">
        <strong>Periksa kembali data yang kamu masukkan.</strong>
        <ul style="margin: 8px 0 0 18px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form
    action="{{ route('pemilik.kamar.store') }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf

    <div class="form-card">

        <div class="card-title">
            <h3>Informasi Kamar</h3>
        </div>

        <div class="form-row">

            <div class="form-group-custom">
                <label>Nomor Kamar *</label>
                <input
                    type="text"
                    name="nomor_kamar"
                    class="form-input"
                    placeholder="Contoh: A-01"
                    value="{{ old('nomor_kamar') }}"
                    required
                >
            </div>

            <div class="form-group-custom">
                <label>Harga Sewa per Bulan (Rp) *</label>
                <input
                    type="number"
                    name="harga_per_bulan"
                    class="form-input"
                    placeholder="Contoh: 1000000"
                    value="{{ old('harga_per_bulan') }}"
                    min="1"
                    required
                >
            </div>

            <div class="form-group-custom">
                <label>Luas Kamar (m²)</label>
                <input
                    type="number"
                    step="0.01"
                    name="luas_kamar"
                    class="form-input"
                    placeholder="Contoh: 3.50"
                    value="{{ old('luas_kamar') }}"
                    min="0"
                >
            </div>

            <div class="form-group-custom">
                <label>Status Kamar *</label>
                <select
                    name="status_kamar"
                    class="form-input"
                    required
                >
                    <option
                        value="tersedia"
                        {{ old('status_kamar', 'tersedia') == 'tersedia' ? 'selected' : '' }}
                    >
                        Tersedia
                    </option>

                    <option
                        value="perbaikan"
                        {{ old('status_kamar') == 'perbaikan' ? 'selected' : '' }}
                    >
                        Dalam Perbaikan
                    </option>
                </select>
            </div>

        </div>

        <div class="form-group-custom">
            <label>Deskripsi Kamar</label>
            <textarea
                name="deskripsi"
                class="form-input"
                placeholder="Masukkan deskripsi kamar..."
            >{{ old('deskripsi') }}</textarea>
        </div>

    </div>

    <div class="form-card">

        <div class="card-title">
            <h3>Foto Kamar</h3>
        </div>

        <div class="form-group-custom">
            <label>Upload Foto Kamar</label>

            <input
                type="file"
                name="foto_kamar"
                class="form-input"
                id="foto_kamar"
                accept=".jpg,.jpeg,.png"
            >

            <small style="display:block;color:#888;margin-top:8px;">
                Format JPG, JPEG, PNG. Maksimal ukuran 2 MB.
            </small>

            <div style="margin-top:15px;">
                <img
                    id="preview"
                    alt="Preview Foto Kamar"
                    style="display:none;width:200px;height:140px;object-fit:cover;border-radius:12px;"
                >
            </div>
        </div>

    </div>

    <div class="form-card">

        <div class="card-title">
            <h3>Fasilitas Kamar</h3>
        </div>

        <p style="font-size:12px;color:#888;margin-bottom:18px;">
            Pilih fasilitas yang tersedia di kamar ini.
            Kamu dapat memilih lebih dari satu fasilitas.
        </p>

        @if($fasilitas->isEmpty())

            <div style="background:#F7F5EF;padding:18px;border-radius:10px;font-size:12px;color:#777;">
                Belum ada fasilitas yang terdaftar.
                Tambahkan data fasilitas terlebih dahulu melalui Manajemen Fasilitas.
            </div>

        @else

            <div class="room-create-facility-list">

                @foreach($fasilitas as $item)

                    <label>
                        <input
                            type="checkbox"
                            name="fasilitas[]"
                            value="{{ $item->id_fasilitas }}"
                            {{ in_array($item->id_fasilitas, old('fasilitas', [])) ? 'checked' : '' }}
                        >

                        {{ $item->nama_fasilitas }}
                    </label>

                @endforeach

            </div>

        @endif

    </div>

    <div style="display:flex;justify-content:flex-end;gap:12px;margin-bottom:25px;">

        <a
            href="{{ route('pemilik.kamar.index') }}"
            class="btn-secondary"
        >
            Batal
        </a>

        <button type="submit" class="btn-green">
            Simpan Kamar
        </button>

    </div>

</form>

<script>
    const inputFoto = document.getElementById('foto_kamar');
    const preview = document.getElementById('preview');

    inputFoto.addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (!file) {
            preview.style.display = 'none';
            preview.removeAttribute('src');
            return;
        }

        if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar.');
            inputFoto.value = '';
            preview.style.display = 'none';
            return;
        }

        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };

        reader.readAsDataURL(file);
    });
</script>

@endsection
