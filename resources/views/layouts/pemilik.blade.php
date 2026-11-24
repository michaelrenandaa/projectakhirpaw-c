<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Kostify</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pemilik.css') }}">
</head>

<body>

    <div class="app">

        <aside class="sidebar">

            <div class="brand">
                Kost<span>ify.</span>
            </div>

            <div class="panel-label">OWNER PANEL</div>
            <div class="menu-label">MENU UTAMA</div>

            <a href="{{ route('pemilik.dashboard') }}"
                class="{{ request()->routeIs('pemilik.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('pemilik.kamar.index') }}"
                class="{{ request()->routeIs('pemilik.kamar.*') ? 'active' : '' }}">
                Data Kamar
            </a>

            <a href="{{ route('pemilik.fasilitas.index') }}"
                class="{{ request()->routeIs('pemilik.fasilitas.*') ? 'active' : '' }}">
                Manajemen Fasilitas
            </a>

            <a href="{{ route('pemilik.penghuni.index') }}"
                class="{{ request()->routeIs('pemilik.penghuni.*') ? 'active' : '' }}">
                Data Penghuni
            </a>

            <a href="{{ route('pemilik.pengajuan-survei.index') }}"
                class="{{ request()->routeIs('pemilik.pengajuan-survei.*') ? 'active' : '' }}">
                Pengajuan Survei
            </a>

            <a href="{{ route('pemilik.pengajuan-sewa.index') }}"
                class="{{ request()->routeIs('pemilik.pengajuan-sewa.*') ? 'active' : '' }}">
                Pengajuan Sewa
            </a>

            <a href="{{ route('pemilik.pembayaran.index') }}"
                class="{{ request()->routeIs('pemilik.pembayaran.*') ? 'active' : '' }}">
                Pembayaran
            </a>

            <a href="{{ route('pemilik.pengumuman.index') }}"
                class="{{ request()->routeIs('pemilik.pengumuman.*') ? 'active' : '' }}">
                Pengumuman
            </a>

            <a href="{{ route('pemilik.keluhan.index') }}"
                class="{{ request()->routeIs('pemilik.keluhan.*') ? 'active' : '' }}">
                Keluhan
            </a>

            <div class="menu-label">PENGATURAN</div>

            <a href="{{ route('pemilik.pengaturan-akun') }}"
                class="{{ request()->routeIs('pemilik.pengaturan-akun*') ? 'active' : '' }}">
                Pengaturan Akun
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    Logout
                </button>
            </form>

        </aside>

        <main class="main">

            <header class="topbar">

                <div>
                    <strong>Dashboard</strong>
                    <br>
                    <small>Panel Pengelolaan Kost Harmoni</small>
                </div>

                <div class="profile">

                    <div class="avatar">
                        @if(auth()->user()->foto_profil)
                            <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="Foto Profil Pemilik">
                        @else
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        @endif
                    </div>

                    <div>
                        <strong>{{ auth()->user()->name }}</strong>
                        <br>
                        <small>Pemilik Kos</small>
                    </div>

                </div>

            </header>

            @yield('content')

        </main>

    </div>

</body>

</html>