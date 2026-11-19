
@extends('layouts.pemilik')

@section('title', 'Edit Kamar')

@section('content')

<div class="page-heading">
    <h1>Edit Kamar</h1>
    <p>Perbarui informasi kamar Kost Harmoni.</p>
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
>

    @csrf
    @method('PUT')

    <div class="form-card">

        <h3 style="margin-bottom:20px;">Informasi Kamar</h3>

        <div class="form-row">

            <div class="form-group-custom">
                <label>Nomor Kamar *</label>

                <input
                    type="text"
                    name="nomor_kamar"
                    class="form-input"
                    value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}"
                    required
                >
            </div>

            <div class="form-group-custom">
                <label>Harga Sewa per Bulan (Rp) *</label>

                <input
                    type="number"
                    name="harga_per_bulan"
                    class="form-input"
                    min="1"
                    value="{{ old('harga_per_bulan', $kamar->harga_per_bulan) }}"
                    required
                >
            </div>

            <div class="form-group-custom">
                <label>Luas Kamar (m²)</label>

                <input
                    type="number"
                    name="luas_kamar"
                    class="form-input"
                    step="0.01"
                    min="0"
                    value="{{ old('luas_kamar', $kamar->luas_kamar) }}"
                >
            </div>

            <div class="form-group-custom">
                <label>Status Kamar</label>

                @if($kamar->status_kamar === 'terisi')

                    <input
                        type="text"
                        class="form-input"
                        value="Terisi"
                        readonly
                    >

                    <small style="color:#888;">
                        Status kamar terisi tidak dapat diubah melalui form ini.
                    </small>

                @else

                    <select name="status_kamar" class="form-input">

                        <option value="tersedia"
                            {{ old('status_kamar', $kamar->status_kamar) == 'tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>

                        <option value="perbaikan"
                            {{ old('status_kamar', $kamar->status_kamar) == 'perbaikan' ? 'selected' : '' }}>
                            Dalam Perbaikan
                        </option>

                    </select>

                @endif
            </div>

        </div>

        <div class="form-group-custom">
            <label>Deskripsi Kamar</label>

            <textarea
                name="deskripsi"
                class="form-input"
                placeholder="Masukkan deskripsi kamar..."
            >{{ old('deskripsi', $kamar->deskripsi) }}</textarea>
        </div>

    </div>

    <div class="form-card">

        <h3 style="margin-bottom:18px;">Foto Kamar</h3>

        @if($kamar->foto_kamar)

            <p style="font-size:12px;color:#888;margin-bottom:10px;">
                Foto saat ini:
            </p>

            <img
                src="{{ asset('storage/'.$kamar->foto_kamar) }}"
                alt="Foto Kamar"
                style="width:200px;height:140px;object-fit:cover;border-radius:12px;margin-bottom:15px;"
            >

        @endif

        <div class="form-group-custom">

            <label>Ganti Foto Kamar</label>

            <input
                type="file"
                name="foto_kamar"
                class="form-input"
                id="foto_kamar"
                accept=".jpg,.jpeg,.png"
            >

            <small style="color:#888;display:block;margin-top:8px;">
                Format JPG, JPEG, PNG. Maksimal 2 MB.
            </small>

            <div style="margin-top:15px;">
                <img
                    id="preview"
                    alt="Preview Foto Baru"
                    style="display:none;width:200px;height:140px;object-fit:cover;border-radius:12px;"
                >
            </div>

        </div>

    </div>

    <div class="form-card">

        <h3 style="margin-bottom:18px;">Fasilitas Kamar</h3>

        <p style="font-size:12px;color:#888;margin-bottom:18px;">
            Pilih fasilitas yang tersedia di kamar ini.
        </p>

        @php
            $selectedFasilitas = old(
                'fasilitas',
                $kamar->fasilitas->pluck('id_fasilitas')->toArray()
            );
        @endphp

        @if($fasilitas->isEmpty())

            <p style="color:#888;font-size:12px;">
                Belum ada fasilitas aktif yang terdaftar.
            </p>

        @else

            <div class="facility-list">

                @foreach($fasilitas as $item)

                    <label>
                        <input
                            type="checkbox"
                            name="fasilitas[]"
                            value="{{ $item->id_fasilitas }}"
                            {{ in_array($item->id_fasilitas, $selectedFasilitas) ? 'checked' : '' }}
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
            Simpan Perubahan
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

        if (!['image/jpeg', 'image/png'].includes(file.type)) {
            alert('Gunakan format JPG, JPEG, atau PNG.');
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
