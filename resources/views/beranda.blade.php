<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kost Harmoni</title>
    <link rel="stylesheet" href="{{ asset('css/beranda.css') }}">
</head>

<body>

    <header class="home-navbar">
        <div class="home-logo">
            <h2>Kost Harmoni</h2>
        </div>

        <nav class="home-nav-links">
            <a href="#beranda">Beranda</a>
            <a href="#kamar">Kamar</a>
            <a href="#fasilitas">Fasilitas</a>

            <a href="{{ route('login') }}" class="home-login">
                Login
            </a>

            <a href="{{ route('register') }}" class="home-register">
                Daftar
            </a>
        </nav>
    </header>

    <section class="home-hero" id="beranda">
        <div>
            <span class="hero-label">SELAMAT DATANG DI KOST HARMONI</span>

            <h1>Temukan Hunian Nyaman untuk Keseharianmu</h1>

            <p>
                Kost Harmoni menyediakan hunian yang nyaman dan fasilitas
                yang menunjang aktivitas sehari-hari. Temukan kamar yang
                sesuai dengan kebutuhanmu.
            </p>

            <div class="hero-buttons">
                <a href="#kamar" class="hero-primary">
                    Lihat Kamar
                </a>

                <a href="{{ route('login') }}" class="hero-secondary">
                    Login untuk Mengajukan
                </a>
            </div>
        </div>

        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=1000"
                alt="Interior hunian yang nyaman">
        </div>
    </section>

    <section class="home-section" id="kamar">

        <div class="home-section-heading">
            <span>PILIHAN KAMAR</span>
            <h2>Kamar yang Tersedia</h2>
            <p>Temukan kamar yang sesuai dengan kebutuhan dan kenyamananmu.</p>
        </div>

        <div class="home-room-grid">

            @forelse($kamars as $kamar)

                <div class="home-room-card">

                    <div class="home-room-image">
                        @if($kamar->foto_kamar)
                            <img src="{{ asset('storage/' . $kamar->foto_kamar) }}" alt="Kamar {{ $kamar->nomor_kamar }}">
                        @else
                            <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=800" alt="Ilustrasi kamar">
                        @endif
                    </div>

                    <div class="home-room-content">

                        <h3>Kamar {{ $kamar->nomor_kamar }}</h3>

                        <p>
                            {{ $kamar->deskripsi ?: 'Kamar nyaman untuk menunjang aktivitas sehari-hari.' }}
                        </p>

                        <div class="home-room-price">
                            Rp{{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}
                            <small>/ bulan</small>
                        </div>

                        <div class="home-room-info">
                            Luas {{ $kamar->luas_kamar ?? '-' }} m²
                            •
                            {{ $kamar->fasilitas->count() }} fasilitas
                        </div>

                        <a href="{{ route('login') }}" class="home-room-button">
                            Login untuk Ajukan Survei
                        </a>

                    </div>
                </div>

            @empty

                <div class="home-empty">
                    Saat ini belum ada kamar yang tersedia.
                    Silakan kunjungi kembali nanti.
                </div>

            @endforelse

        </div>
    </section>

    <section class="home-section home-facility-section" id="fasilitas">

        <div class="home-section-heading">
            <span>KENYAMANAN PENGHUNI</span>
            <h2>Fasilitas Kost</h2>
            <p>Fasilitas yang disediakan untuk menunjang kenyamanan penghuni.</p>
        </div>

        <div class="home-facility-grid">

            @forelse($fasilitas as $item)

                <div class="home-facility-card">

                    <div class="home-facility-icon">
                        @if($item->ikon)
                            {{ $item->ikon }}
                        @else
                            ✓
                        @endif
                    </div>

                    <h3>{{ $item->nama_fasilitas }}</h3>

                    <p>
                        {{ $item->deskripsi ?: 'Fasilitas yang disediakan untuk penghuni Kost Harmoni.' }}
                    </p>

                </div>

            @empty

                <div class="home-empty">
                    Informasi fasilitas belum tersedia.
                </div>

            @endforelse

        </div>

    </section>

    <section class="home-cta">
        <h2>Temukan Kamar yang Tepat untukmu</h2>

        <p>
            Daftarkan akun dan ajukan jadwal survei untuk melihat kamar secara langsung.
        </p>

        <a href="{{ route('register') }}">
            Daftar Sekarang
        </a>
    </section>

    <footer class="home-footer">
        © {{ date('Y') }} Kost Harmoni. Seluruh hak cipta dilindungi.
    </footer>

</body>

</html>