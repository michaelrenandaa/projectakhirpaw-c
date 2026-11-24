<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Penghuni') - Kostify</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/penghuni.css') }}">
</head>

<body>

    <div class="resident-wrapper">

        <aside class="resident-sidebar">

            <div class="resident-brand">
                <h2>Kostify.</h2>
            </div>

            <div class="resident-panel-label">
                RESIDENT PANEL
            </div>

            <nav class="resident-menu">

                <div class="resident-menu-label">
                    MENU UTAMA
                </div>

                <a href="{{ route('penghuni.dashboard') }}"
                    class="{{ request()->routeIs('penghuni.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>

                <a href="{{ route('penghuni.survei.index') }}"
                    class="{{ request()->routeIs('penghuni.survei.*') ? 'active' : '' }}">
                    Pengajuan Survei
                </a>

                <a href="{{ route('penghuni.pengajuan-sewa.index') }}"
                    class="{{ request()->routeIs('penghuni.pengajuan-sewa.*') ? 'active' : '' }}">
                    Pengajuan Sewa
                </a>

                <a href="{{ route('penghuni.informasi-kamar') }}"
                    class="{{ request()->routeIs('penghuni.informasi-kamar') ? 'active' : '' }}">
                    Informasi Kamar
                </a>

                <a href="{{ route('penghuni.tagihan.index') }}"
                    class="{{ request()->routeIs('penghuni.tagihan.*') ? 'active' : '' }}">
                    Tagihan & Pembayaran
                </a>

                <a href="{{ route('penghuni.riwayat-pembayaran') }}"
                    class="{{ request()->routeIs('penghuni.riwayat-pembayaran') ? 'active' : '' }}">
                    Riwayat Pembayaran
                </a>

                <div class="resident-menu-label resident-menu-spacer">
                    INFORMASI
                </div>

                <a href="{{ route('penghuni.pengumuman.index') }}"
                    class="{{ request()->routeIs('penghuni.pengumuman.*') ? 'active' : '' }}">
                    Pengumuman
                </a>

                <a href="{{ route('penghuni.keluhan.index') }}"
                    class="{{ request()->routeIs('penghuni.keluhan.*') ? 'active' : '' }}">
                    Keluhan
                </a>

            </nav>

            <div class="resident-sidebar-bottom">

                <div class="resident-menu-label">
                    PENGATURAN
                </div>

                <a href="{{ route('penghuni.profil') }}"
                    class="resident-bottom-link {{ request()->routeIs('penghuni.profil*') ? 'active' : '' }}">
                    Profil Saya
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="resident-logout">
                        Logout
                    </button>
                </form>

            </div>

        </aside>


        <main class="resident-main">

            <header class="resident-topbar">

                <div class="resident-topbar-heading">
                    <strong>Dashboard</strong>
                    <br>
                    <small>Panel Pengelolaan Kostify</small>
                </div>

                <div class="resident-topbar-profile">

                    <div class="resident-topbar-avatar">

                        @if(auth()->user()->foto_profil)

                            <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="Foto Profil Penghuni">

                        @else

                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                        @endif

                    </div>

                    <div class="resident-topbar-user">

                        <strong>{{ auth()->user()->name }}</strong>

                        <small>Penghuni Kos</small>

                    </div>

                </div>

            </header>

            <div class="resident-content">
                @yield('content')
            </div>

        </main>

    </div>

</body>

</html>