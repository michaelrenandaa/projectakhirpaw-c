<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kostify</title>

    <link rel="stylesheet" href="{{ asset('css/beranda.css') }}">
</head>

<body>

    @php
        $alamatKost = 'Kostify, Malang, Jawa Timur';
        $mapsQuery = urlencode($alamatKost);
        $testimonials = [
            [
                'quote' => 'Tempat kos yang nyaman untuk beristirahat setelah menjalani aktivitas sehari-hari.',
                'name' => 'Penghuni 01',
                'detail' => 'Penghuni Kostify',
                'rating' => 5
            ],
            [
                'quote' => 'Informasi kamar dan fasilitas cukup membantu sebelum menentukan pilihan tempat tinggal.',
                'name' => 'Penghuni 02',
                'detail' => 'Penghuni Kostify',
                'rating' => 4
            ],
            [
                'quote' => 'Lingkungan tempat tinggal yang praktis untuk menunjang kegiatan sehari-hari.',
                'name' => 'Penghuni 03',
                'detail' => 'Penghuni Kostify',
                'rating' => 5
            ],
        ];
    @endphp

    <header class="home-header">
        <nav class="home-navbar">

            <a href="#beranda" class="home-brand">
                <span class="home-brand-name">Kostify </span>
            </a>

            <div class="home-nav-menu">
                <a href="#beranda">Beranda</a>
                <a href="#tentang">Tentang Kami</a>
                <a href="#kamar">Pilihan Kamar</a>
                <a href="#fasilitas">Fasilitas</a>
                <a href="#lokasi">Lokasi</a>
            </div>

            <div class="home-nav-auth">
                <a href="{{ route('login') }}" class="home-login-link">Masuk</a>
                <a href="{{ route('register') }}" class="home-register-link">Daftar</a>
            </div>

        </nav>
    </header>

    <main>

        <section class="home-hero" id="beranda">

            <div class="home-hero-content">
                <p class="home-label">SELAMAT DATANG DI KOSTIFY</p>

                <h1>
                    Tempat tinggal nyaman untuk keseharianmu.
                </h1>

                <p class="home-hero-description">
                    Temukan kamar yang sesuai dengan kebutuhanmu.
                    Lihat informasi kamar, fasilitas, dan lokasi Kostify
                    sebelum melakukan pendaftaran.
                </p>

                <div class="home-hero-actions">
                    <a href="#kamar" class="home-primary-button">
                        Lihat Pilihan Kamar
                    </a>

                    <a href="#lokasi" class="home-secondary-button">
                        Lihat Lokasi
                    </a>
                </div>
            </div>

            <div class="home-hero-visual">
                <img src="{{ asset('images/hero-kost.jpg') }}" alt="Suasana Kostify" class="home-hero-image">
            </div>

        </section>

        <section class="home-about-section" id="tentang">

            <div class="home-about-image">
                <img src="{{ asset('images/tentang-kost.jpg') }}" alt="Area Kostify" loading="lazy">
            </div>

            <div class="home-about-content">

                <p class="home-label">TENTANG KOSTIFY</p>

                <h2>
                    Lebih dari sekadar tempat untuk tinggal.
                </h2>

                <p class="home-about-description">
                    Kostify hadir sebagai pilihan tempat tinggal
                    yang memperhatikan kebutuhan penghuni. Mulai dari
                    informasi kamar, fasilitas, hingga proses pengajuan
                    dapat diakses dengan lebih mudah.
                </p>

                <div class="home-about-points">

                    <div class="home-about-point">
                        <span>01</span>
                        <div>
                            <h3>Pilihan kamar</h3>
                            <p>
                                Informasi kamar dan harga dapat dilihat
                                sebelum melakukan pendaftaran.
                            </p>
                        </div>
                    </div>

                    <div class="home-about-point">
                        <span>02</span>
                        <div>
                            <h3>Fasilitas tersedia</h3>
                            <p>
                                Informasi fasilitas membantu calon penghuni
                                mengenali kebutuhan tempat tinggal.
                            </p>
                        </div>
                    </div>

                    <div class="home-about-point">
                        <span>03</span>
                        <div>
                            <h3>Proses lebih mudah</h3>
                            <p>
                                Pengajuan survei dan sewa dapat dilakukan
                                melalui sistem Kostify.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </section>

        <section class="home-room-section" id="kamar">

            <div class="home-section-heading">
                <div>
                    <p class="home-label">INFORMASI KAMAR</p>
                    <h2>Pilihan Kamar</h2>
                </div>
            </div>

            <div class="home-room-grid">

                @forelse ($kamars as $kamar)
                    <article class="home-room-card">

                        <div class="home-room-photo">
                            @if ($kamar->foto_kamar)
                                <img src="{{ asset('storage/' . $kamar->foto_kamar) }}" alt="Kamar {{ $kamar->nomor_kamar }}"
                                    loading="lazy">
                            @else
                                <div class="home-room-placeholder">
                                    Foto kamar belum tersedia
                                </div>
                            @endif
                        </div>

                        <div class="home-room-content">

                            <p class="home-room-number">
                                KAMAR {{ $kamar->nomor_kamar }}
                            </p>

                            <h3>Kamar {{ $kamar->nomor_kamar }}</h3>

                            @if ($kamar->deskripsi)
                                <p class="home-room-description">
                                    {{ $kamar->deskripsi }}
                                </p>
                            @endif

                            <div class="home-room-details">
                                <div>
                                    <span>Luas kamar</span>
                                    <strong>{{ $kamar->luas_kamar ?: '—' }}</strong>
                                </div>

                                <div>
                                    <span>Fasilitas</span>
                                    <strong>{{ $kamar->fasilitas->count() }} fasilitas</strong>
                                </div>
                            </div>

                            <div class="home-room-footer">

                                <div class="home-room-price">
                                    <span>Harga per bulan</span>
                                    <strong>
                                        Rp{{ number_format((float) $kamar->harga_per_bulan, 0, ',', '.') }}
                                    </strong>
                                </div>

                                <a href="{{ route('register') }}" class="home-room-action">
                                    Daftar
                                </a>

                            </div>

                        </div>

                    </article>
                @empty
                    <div class="home-empty-state">
                        Belum ada kamar yang tersedia.
                    </div>
                @endforelse

            </div>

        </section>

        <section class="home-facility-section" id="fasilitas">

            <div class="home-section-heading">
                <div>
                    <p class="home-label">FASILITAS KOST</p>
                    <h2>Fasilitas yang Tersedia</h2>
                </div>
            </div>

            <div class="home-facility-list">

                @forelse ($fasilitas as $item)
                    <article class="home-facility-item">
                        <h3>{{ $item->nama_fasilitas }}</h3>

                        @if ($item->deskripsi)
                            <p>{{ $item->deskripsi }}</p>
                        @endif
                    </article>
                @empty
                    <div class="home-empty-state">
                        Belum ada informasi fasilitas.
                    </div>
                @endforelse

            </div>

        </section>

        <section class="home-testimonial-section">

            <div class="home-testimonial-heading">
                <div>
                    <p class="home-label">PENGALAMAN PENGHUNI</p>
                    <h2>Apa Kata Mereka?</h2>
                </div>
            </div>

            <div class="home-testimonial-slider">
                <div class="home-testimonial-track">

                    <div class="home-testimonial-group">

                        @foreach ($testimonials as $testimonial)
                            <article class="home-testimonial-card">

                                <div class="home-testimonial-body">

                                    <div class="home-testimonial-rating">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span class="{{ $i <= $testimonial['rating'] ? 'star-active' : 'star-inactive' }}">
                                                ★
                                            </span>
                                        @endfor
                                    </div>

                                    <p class="home-testimonial-quote">
                                        “{{ $testimonial['quote'] }}”
                                    </p>

                                </div>

                                <div class="home-testimonial-person">
                                    <div class="home-testimonial-initial">
                                    </div>

                                    <div>
                                        <h3>{{ $testimonial['name'] }}</h3>
                                        <p>{{ $testimonial['detail'] }}</p>
                                    </div>
                                </div>

                            </article>
                        @endforeach

                    </div>

                    <div class="home-testimonial-group" aria-hidden="true">

                        @foreach ($testimonials as $testimonial)
                            <article class="home-testimonial-card">

                                <div class="home-testimonial-body">

                                    <div class="home-testimonial-rating">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span class="{{ $i <= $testimonial['rating'] ? 'star-active' : 'star-inactive' }}">
                                                ★
                                            </span>
                                        @endfor
                                    </div>

                                    <p class="home-testimonial-quote">
                                        “{{ $testimonial['quote'] }}”
                                    </p>

                                </div>

                                <div class="home-testimonial-person">
                                    <div class="home-testimonial-initial">
                                    </div>

                                    <div>
                                        <h3>{{ $testimonial['name'] }}</h3>
                                        <p>{{ $testimonial['detail'] }}</p>
                                    </div>
                                </div>

                            </article>
                        @endforeach

                    </div>

                </div>
            </div>

        </section>

        <section class="home-location-section" id="lokasi">

            <div class="home-location-content">

                <p class="home-label">LOKASI KOST</p>

                <h2>
                    Lokasi Kos yang sangat Strategus.
                </h2>

                <p class="home-location-description">
                    Kostify berada di kawasan Malang dengan akses
                    menuju berbagai tempat penting di sekitarnya.
                    Lokasinya dapat menjadi pilihan bagi mahasiswa
                    yang beraktivitas di sekitar Universitas Brawijaya.
                </p>

                <div class="home-location-information">
                    <div>
                        <span>Lokasi</span>
                        <strong>Malang, Jawa Timur</strong>
                    </div>

                    <div>
                        <span>Universitas terdekat</span>
                        <strong>Universitas Brawijaya</strong>
                    </div>
                </div>

                <a href="https://www.google.com/maps/search/?api=1&query={{ $mapsQuery }}" target="_blank"
                    rel="noopener noreferrer" class="home-location-button">
                    Buka Google Maps
                </a>

            </div>

            <div class="home-location-map">
                <iframe src="https://www.google.com/maps?q={{ $mapsQuery }}&output=embed" title="Peta lokasi Kostify"
                    width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

        </section>

    </main>

    <footer class="home-footer">

        <div class="home-footer-main">

            <div class="home-footer-brand">
                <h2>Kostify</h2>

                <p>
                    Informasi kamar, fasilitas, dan lokasi
                    Kost dalam satu sistem.
                </p>
            </div>

            <div class="home-footer-column">
                <h3>Navigasi</h3>
                <a href="#beranda">Beranda</a>
                <a href="#tentang">Tentang Kami</a>
                <a href="#kamar">Pilihan Kamar</a>
                <a href="#fasilitas">Fasilitas</a>
                <a href="#lokasi">Lokasi</a>
            </div>

            <div class="home-footer-column">
                <h3>Akun</h3>
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Daftar</a>
            </div>

        </div>

        <div class="home-footer-bottom">
            <p>© {{ date('Y') }} Kostify</p>
            <p>Hak cipta dilindungi.</p>
        </div>

    </footer>

</body>

</html>