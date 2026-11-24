@extends('layouts.penghuni')

@section('title', 'Profil Saya')
@section('page-heading', 'Profil Saya')

@section('content')

    <div class="profile-page-heading">
        <div>
            <h2>Informasi Profil</h2>
            <p>Kelola informasi pribadi dan identitas akun kamu.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="resident-alert-success">
            {{ session('success') }}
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

    <div class="resident-profile-card">

        <div class="resident-profile-header">
            <div class="resident-profile-photo">
                @if($penghuni->foto_profil)
                    <img id="previewFoto" src="{{ asset('storage/' . $penghuni->foto_profil) }}" alt="Foto profil penghuni">
                @else
                    <div id="fotoPlaceholder">
                        {{ strtoupper(substr($penghuni->name, 0, 1)) }}
                    </div>

                    <img id="previewFoto" src="" alt="Preview foto profil" style="display:none;">
                @endif
            </div>

            <div class="resident-profile-identity">
                <h3>{{ $penghuni->name }}</h3>
                <p>{{ $penghuni->email }}</p>
                <span>Penghuni Kost Harmoni</span>
            </div>
        </div>

        <form action="{{ route('penghuni.profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="resident-profile-section">
                <h3>Data Pribadi</h3>

                <div class="resident-profile-grid">

                    <div class="resident-form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $penghuni->name) }}"
                            placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="resident-form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $penghuni->email) }}"
                            placeholder="Masukkan email" required>
                    </div>

                    <div class="resident-form-group">
                        <label for="no_telepon">Nomor Telepon</label>
                        <input type="text" name="no_telepon" id="no_telepon"
                            value="{{ old('no_telepon', $penghuni->no_telepon) }}" placeholder="Contoh: 081234567890">
                    </div>

                    <div class="resident-form-group">
                        <label for="alamat">Alamat</label>
                        <textarea name="alamat" id="alamat" rows="4"
                            placeholder="Masukkan alamat lengkap">{{ old('alamat', $penghuni->alamat) }}</textarea>
                    </div>

                </div>
            </div>

            <div class="resident-profile-section">
                <h3>Foto Profil</h3>

                <div class="resident-form-group">
                    <label for="foto_profil">Unggah Foto Baru</label>

                    <input type="file" name="foto_profil" id="foto_profil" accept="image/jpeg,image/png,image/webp">

                    <small>
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti foto.
                    </small>
                </div>
            </div>

            <div class="resident-profile-actions">
                <button type="submit" class="resident-save-button">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

    <script>
        const inputFoto = document.getElementById('foto_profil');

        inputFoto.addEventListener('change', function (event) {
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