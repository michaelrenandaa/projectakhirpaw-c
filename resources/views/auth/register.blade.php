@extends('layouts.auth')
@section('title', 'Registrasi')
@section('image-title', 'Mulai Perjalanan Nyamanmu!')
@section('image-description', 'Buat akun Kost Harmoni dan nikmati kemudahan melihat kamar serta mengajukan penyewaan.')
@section('content')

    <div class="logo">
        Kost <span>Harmoni.</span>
    </div>

    <h2>Buat Akun Baru</h2>
    <p class="subtitle">
        Daftarkan dirimu untuk mulai menggunakan layanan Kost Harmoni.
    </p>

    @if($errors->any())
        <div class="general-error">
            Periksa kembali data yang kamu masukkan.
        </div>
    @endif

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Nama lengkap"
                required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Email aktif"
                required>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Nomor Telepon</label>
            <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon') }}"
                placeholder="08xxxxxxxxxx">
            @error('no_telepon')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Alamat Lengkap</label>
            <textarea name="alamat" class="form-control"
                placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
            @error('alamat')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
        </div>

        <button type="submit" class="btn-primary">
            Daftar Sekarang
        </button>
    </form>

    <div class="auth-footer">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk di Sini</a>
    </div>

@endsection