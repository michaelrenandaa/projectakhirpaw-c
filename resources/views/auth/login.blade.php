@extends('layouts.auth')

@section('title', 'Login')
@section('image-title', 'Selamat Datang Kembali!')
@section('image-description', 'Masuk ke akun Kostify dan nikmati kemudahan dalam mengelola kebutuhan tempat tinggalmu.')

@section('content')

    <div class="logo">
        Kost <span>ify.</span>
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

            <div class="password-wrapper">
                <input type="password" name="password" id="login-password" class="form-control"
                    placeholder="Masukkan password" required>

                <button type="button" class="toggle-password" data-target="login-password" aria-label="Tampilkan password">
                    <svg class="eye-open" viewBox="0 0 24 24">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>

                    <svg class="eye-closed" viewBox="0 0 24 24">
                        <path d="m3 3 18 18" />
                        <path d="M10.6 5.1A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3 3.8" />
                        <path d="M6.6 6.6C3.6 8.5 2 12 2 12s3.5 7 10 7a10.8 10.8 0 0 0 4-.8" />
                        <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                    </svg>
                </button>
            </div>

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

    <script>
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.target);
                const eyeOpen = this.querySelector('.eye-open');
                const eyeClosed = this.querySelector('.eye-closed');

                const isHidden = input.type === 'password';

                input.type = isHidden ? 'text' : 'password';

                eyeOpen.style.display = isHidden ? 'none' : 'block';
                eyeClosed.style.display = isHidden ? 'block' : 'none';

                this.setAttribute(
                    'aria-label',
                    isHidden ? 'Sembunyikan password' : 'Tampilkan password'
                );
            });
        });
    </script>

@endsection