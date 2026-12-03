
@extends('layouts.auth')

@section('title', 'Registrasi')
@section('image-title', 'Mulai Perjalanan Nyamanmu!')
@section('image-description', 'Buat akun Kostify dan nikmati kemudahan melihat kamar serta mengajukan penyewaan.')

@section('content')

    <div class="logo">
        Kost <span>ify.</span>
    </div>

    <h2>Buat Akun Baru</h2>
    <p class="subtitle">
        Daftarkan dirimu untuk mulai menggunakan layanan Kostify.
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
            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name') }}"
                placeholder="Nama lengkap"
                required
            >

            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                placeholder="Email aktif"
                required
            >

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Nomor Telepon</label>
            <input
                type="text"
                name="no_telepon"
                class="form-control"
                value="{{ old('no_telepon') }}"
                placeholder="08xxxxxxxxxx"
            >

            @error('no_telepon')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Alamat Lengkap</label>
            <textarea
                name="alamat"
                class="form-control"
                placeholder="Masukkan alamat lengkap"
            >{{ old('alamat') }}</textarea>

            @error('alamat')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Password</label>

            <div class="password-wrapper">
                <input
                    type="password"
                    name="password"
                    id="register-password"
                    class="form-control"
                    placeholder="Minimal 8 karakter"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    data-target="register-password"
                    aria-label="Tampilkan password"
                >
                    <svg class="eye-open" viewBox="0 0 24 24">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>

                    <svg class="eye-closed" viewBox="0 0 24 24">
                        <path d="m3 3 18 18"/>
                        <path d="M10.6 5.1A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
                        <path d="M6.6 6.6C3.6 8.5 2 12 2 12s3.5 7 10 7a10.8 10.8 0 0 0 4-.8"/>
                        <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                    </svg>
                </button>
            </div>

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>

            <div class="password-wrapper">
                <input
                    type="password"
                    name="password_confirmation"
                    id="register-password-confirmation"
                    class="form-control"
                    placeholder="Ulangi password"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    data-target="register-password-confirmation"
                    aria-label="Tampilkan konfirmasi password"
                >
                    <svg class="eye-open" viewBox="0 0 24 24">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>

                    <svg class="eye-closed" viewBox="0 0 24 24">
                        <path d="m3 3 18 18"/>
                        <path d="M10.6 5.1A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
                        <path d="M6.6 6.6C3.6 8.5 2 12 2 12s3.5 7 10 7a10.8 10.8 0 0 0 4-.8"/>
                        <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                    </svg>
                </button>
            </div>
        </div>

        <button type="submit" class="btn-primary">
            Daftar Sekarang
        </button>
    </form>

    <div class="auth-footer">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk di Sini</a>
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
