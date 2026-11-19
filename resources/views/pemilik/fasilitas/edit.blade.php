@extends('layouts.pemilik')

@section('title', 'Edit Fasilitas')

@section('content')

<div class="page-heading">
    <h1>Edit Fasilitas</h1>
    <p>Perbarui informasi fasilitas Kost Harmoni.</p>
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
>

    @csrf
    @method('PUT')

    <div class="form-card">

        <h3 style="margin-bottom:20px;">Informasi Fasilitas</h3>

        <div class="form-row">

            <div class="form-group-custom">
                <label>Nama Fasilitas *</label>

                <input
                    type="text"
                    name="nama_fasilitas"
                    class="form-input"
                    value="{{ old('nama_fasilitas', $fasilitas->nama_fasilitas) }}"
                    required
                >
            </div>

            <div class="form-group-custom">
                <label>Kategori *</label>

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

                        <option
                            value="{{ $kategori }}"
                            {{ old('kategori', $fasilitas->kategori) == $kategori ? 'selected' : '' }}
                        >
                            {{ $kategori }}
                        </option>

                    @endforeach

                </select>
            </div>

        </div>

        <div class="form-group-custom">

            <label>Deskripsi Fasilitas</label>

            <textarea
                name="deskripsi"
                class="form-input"
                rows="4"
                placeholder="Masukkan deskripsi fasilitas..."
            >{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>

        </div>

        <div class="form-group-custom">

            <label>Ikon Fasilitas</label>

            <input
                type="text"
                name="ikon"
                class="form-input"
                value="{{ old('ikon', $fasilitas->ikon) }}"
                placeholder="Contoh: wifi atau 📶"
            >

        </div>

    </div>

    <div class="form-card">

        <h3 style="margin-bottom:18px;">Foto Fasilitas</h3>

        @if($fasilitas->foto_fasilitas)

            <p style="font-size:12px;color:#888;margin-bottom:10px;">
                Foto saat ini:
            </p>

            <img
                src="{{ asset('storage/'.$fasilitas->foto_fasilitas) }}"
                alt="{{ $fasilitas->nama_fasilitas }}"
                style="width:200px;height:140px;object-fit:cover;border-radius:12px;margin-bottom:15px;"
            >

        @endif

        <div class="form-group-custom">

            <label>Ganti Foto Fasilitas</label>

            <input
                type="file"
                name="foto_fasilitas"
                id="foto_fasilitas"
                class="form-input"
                accept=".jpg,.jpeg,.png"
            >

            <small style="display:block;color:#888;margin-top:7px;">
                JPG, JPEG, PNG. Maksimal 2 MB.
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

        <h3 style="margin-bottom:18px;">Status Fasilitas</h3>

        <div class="form-group-custom">

            <label>Status *</label>

            <select
                name="status_fasilitas"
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

        </div>

    </div>

    <div style="display:flex;justify-content:flex-end;gap:12px;margin-bottom:25px;">

        <a href="{{ route('pemilik.fasilitas.index') }}"
           class="btn-secondary">
            Batal
        </a>

        <button type="submit" class="btn-green">
            Simpan Perubahan
        </button>

    </div>

</form>

<script>
    const inputFoto = document.getElementById('foto_fasilitas');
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

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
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
