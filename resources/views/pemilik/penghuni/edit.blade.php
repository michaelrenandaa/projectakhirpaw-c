@extends('layouts.pemilik')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Edit Data Penghuni</h1>
            <p>Perbarui informasi profil penghuni Kost Harmoni.</p>
        </div>

        <a href="{{ route('pemilik.penghuni.show', $penghuni->id) }}" class="btn-secondary">
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('pemilik.penghuni.update', $penghuni->id) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-section">
                <h3>Informasi Pribadi</h3>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $penghuni->name) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $penghuni->email) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="no_telepon">Nomor Telepon</label>
                        <input type="text" id="no_telepon" name="no_telepon"
                            value="{{ old('no_telepon', $penghuni->no_telepon) }}">
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3">{{ old('alamat', $penghuni->alamat) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Foto Profil</h3>

                <div class="profile-upload">
                    <div>
                        @if($penghuni->foto_profil)
                            <img id="previewFoto" src="{{ asset('storage/' . $penghuni->foto_profil) }}" alt="Foto penghuni"
                                class="tenant-detail-photo">
                        @else
                            <div id="fotoPlaceholder" class="tenant-detail-placeholder">
                                {{ strtoupper(substr($penghuni->name, 0, 1)) }}
                            </div>

                            <img id="previewFoto" src="" alt="Preview foto" class="tenant-detail-photo" style="display:none;">
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="foto_profil">Pilih Foto Baru</label>
                        <input type="file" name="foto_profil" id="foto_profil" accept="image/*">
                        <small>Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.</small>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('pemilik.penghuni.show', $penghuni->id) }}" class="btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn-green">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('foto_profil').addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (file) {
                const preview = document.getElementById('previewFoto');
                const placeholder = document.getElementById('fotoPlaceholder');

                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';

                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            }
        });
    </script>
@endsection