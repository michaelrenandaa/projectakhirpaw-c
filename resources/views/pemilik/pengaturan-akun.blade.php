@extends('layouts.pemilik')

@section('title', 'Pengaturan Akun')

@section('content')

    <div class="page-heading">
        <h1>Pengaturan Akun</h1>
        <p>Kelola informasi profil dan keamanan akun Kost Harmoni.</p>
    </div>

    @if(session('success_profile'))
        <div class="owner-settings-alert owner-settings-success">
            {{ session('success_profile') }}
        </div>
    @endif

    @if(session('success_password'))
        <div class="owner-settings-alert owner-settings-success">
            {{ session('success_password') }}
        </div>
    @endif

    <div class="owner-settings-grid">

        <section class="owner-settings-card">

            <div class="owner-settings-heading">
                <div>
                    <h2>Informasi Profil</h2>
                    <p>Perbarui informasi akun pemilik kos.</p>
                </div>
            </div>

            <div class="owner-profile-header">

                @if($user->foto_profil)
                    <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Foto Profil" class="owner-profile-avatar">
                @else
                    <div class="owner-profile-placeholder">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                <div>
                    <strong>{{ $user->name }}</strong>
                    <small>Pemilik Kos</small>
                </div>

            </div>

            <form action="{{ route('pemilik.pengaturan-akun.profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="owner-settings-form-grid">

                    <div class="owner-settings-field">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <small class="owner-settings-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="owner-settings-field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <small class="owner-settings-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="owner-settings-field">
                        <label for="no_telepon">Nomor Telepon</label>
                        <input type="text" id="no_telepon" name="no_telepon"
                            value="{{ old('no_telepon', $user->no_telepon) }}" placeholder="08xxxxxxxxxx">
                        @error('no_telepon')
                            <small class="owner-settings-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="owner-settings-field owner-settings-full">
                        <label for="alamat">Alamat Lengkap</label>
                        <textarea id="alamat" name="alamat" rows="3"
                            placeholder="Masukkan alamat lengkap">{{ old('alamat', $user->alamat) }}</textarea>
                        @error('alamat')
                            <small class="owner-settings-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="owner-settings-field owner-settings-full">
                        <label for="foto_profil">Foto Profil</label>
                        <input type="file" id="foto_profil" name="foto_profil" accept=".jpg,.jpeg,.png,.webp">
                        <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                        @error('foto_profil')
                            <small class="owner-settings-error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="owner-settings-actions">
                    <button type="submit" class="owner-settings-button">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </section>

        <section class="owner-settings-card">

            <div class="owner-settings-heading">
                <div>
                    <h2>Keamanan Akun</h2>
                    <p>Perbarui password untuk menjaga keamanan akun.</p>
                </div>
            </div>

            <form action="{{ route('pemilik.pengaturan-akun.password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="owner-settings-field">
                    <label for="current_password">Password Saat Ini</label>
                    <input type="password" id="current_password" name="current_password"
                        placeholder="Masukkan password saat ini" required>
                    @error('current_password')
                        <small class="owner-settings-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="owner-settings-field">
                    <label for="password">Password Baru</label>
                    <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required>
                    @error('password')
                        <small class="owner-settings-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="owner-settings-field">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        placeholder="Ulangi password baru" required>
                </div>

                <div class="owner-password-note">
                    Password baru minimal terdiri dari 8 karakter dan harus berbeda dari password lama.
                </div>

                <div class="owner-settings-actions">
                    <button type="submit" class="owner-settings-button">
                        Ubah Password
                    </button>
                </div>

            </form>
        </section>

    </div>

@endsection