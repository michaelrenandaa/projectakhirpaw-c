@extends('layouts.auth')

@section('title', 'Login')

@section('image-title', 'Selamat Datang Kembali!')

@section('image-description', 'Masuk ke akun Kost Harmoni dan nikmati kemudahan dalam mengelola kebutuhan tempat tinggalmu.')

@section('content')

    <div class="logo">
        Kost <span>Harmoni.</span>
    </div>

    <h2>Masuk ke Akun</h2>
    <p class="subtitle">Silakan masuk untuk melanjutkan.</p>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="general-error">
            Terdapat kesalahan. Silakan periksa kembali data login kamu.
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Jenis Akun</label>
            <select name="role" class="form-control" required>
                <option value="">Pilih Jenis Akun</option>
                <option value="penghuni" {{ old('role') == 'penghuni' ? 'selected' : '' }}>
                    Penghuni
                </option>
                <option value="pemilik_kos" {{ old('role') == 'pemilik_kos' ? 'selected' : '' }}>
                    Pemilik Kos
                </option>
            </select>
            @error('role')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Masukkan email" value="{{ old('email') }}"
                required>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-options">
            <label>
                <input type="checkbox" name="remember" value="1">
                Ingat Saya
            </label>

            <a href="#" class="forgot-link">Lupa Password?</a>
        </div>

        <button type="submit" class="btn-primary">
            Masuk
        </button>
    </form>

    <div class="auth-footer">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar Sekarang</a>
    </div>

@endsection