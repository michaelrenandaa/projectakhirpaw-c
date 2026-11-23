<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Penghuni') - Kost Harmoni</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/penghuni.css') }}">

</head>

<body>

    <div class="resident-wrapper">

        <aside class="resident-sidebar">

            <div class="resident-brand">
                <h2>Kost Harmoni</h2>
                <p>Hunian Nyaman, Hidup Lebih Tenang</p>
            </div>

            <nav class="resident-menu">

                <div class="resident-menu-label">
                    MENU UTAMA
                </div>

                <a href="{{ route('penghuni.dashboard') }}"
                    class="{{ request()->routeIs('penghuni.dashboard') ? 'active' : '' }}">
                    <span class="resident-menu-icon">⌂</span>
                    Dashboard
                </a>

                <a href="#">
                    <span class="resident-menu-icon">♙</span>
                    Profil Saya
                </a>

                <a href="#">
                    <span class="resident-menu-icon">▣</span>
                    Informasi Kamar
                </a>

                <a href="#">
                    <span class="resident-menu-icon">▤</span>
                    Tagihan & Pembayaran
                </a>

                <a href="#">
                    <span class="resident-menu-icon">↻</span>
                    Riwayat Pembayaran
                </a>

                <div class="resident-menu-label" style="margin-top: 25px;">
                    INFORMASI
                </div>

                <a href="#">
                    <span class="resident-menu-icon">▧</span>
                    Pengumuman
                </a>

                <a href="#">
                    <span class="resident-menu-icon">✉</span>
                    Keluhan
                </a>

            </nav>

            <div class="resident-sidebar-bottom">

                <div class="resident-user">
                    <div class="resident-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="resident-user-info">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>Penghuni Kost</small>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="resident-logout">
                        Keluar dari Akun
                    </button>
                </form>

            </div>

        </aside>

        <main class="resident-main">

            <header class="resident-topbar">
                <div>
                    <small>Selamat datang di Kost Harmoni</small>
                    <h2>@yield('page-heading', 'Dashboard Penghuni')</h2>
                </div>
            </header>

            <div class="resident-content">
                @yield('content')
            </div>

        </main>

    </div>

</body>

</html>