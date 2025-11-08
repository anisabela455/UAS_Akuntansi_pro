<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NailArt+
Tren nail art + tutorial + booking salon.</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
            /* About Me Section */
    .about-me {
        background-color: var(--light-text);
        color: var(--dark-text);
        padding: 80px 20px;
    }

    .about-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 40px;
    }

    .about-photo {
        flex: 1 1 300px;
        text-align: center;
    }

    .about-photo img {
    width: 250px;       /* lebih sempit */
    height: 380px;      /* lebih tinggi → jadi persegi panjang ke bawah */
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 5px 15px #F3E5F5(0,0,0,0.15);
    }

    .about-content {
        flex: 1 1 500px;
    }

    .about-content h3.discover-text {
        color: var(--accent-color);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 10px;
    }

    .about-content h2 {
        color: var(--primary-color);
        font-size: 2.2em;
        margin-bottom: 20px;
    }

    .about-content p {
        font-size: 1.05em;
        color: #CE93D8;
        margin-bottom: 15px;
    }

    .about-details {
        background-color: var(--light-bg);
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px #6A1B9A(0,0,0,0.05);
    }

    .about-details p {
        margin: 6px 0;
        font-size: 0.95em;
        color: #FFFFFF;
    }

    .about-me .btn {
        background-color: var(--accent-color);
        color: var(--light-text);
        font-weight: 600;
    }

    .about-me .btn:hover {
        background-color: var(--primary-color);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .about-container {
            flex-direction: column;
            text-align: center;
        }

        .about-details {
            text-align: left;
        }

        .about-photo img {
            width: 220px;
            height: 220px;
        }
    }

       /* Variabel Warna */
:root {
    --primary-color: #F48FB1;   /* Pink utama */
    --accent-color: #FFEB3B;    /* Kuning cerah */
    --light-bg: #FFF9C4;        /* Kuning pastel background */
    --dark-text: #212121;       /* Teks gelap elegan */
    --light-text: #ed2ecaff;      /* Putih */
    --gray-text: #F8BBD0;       /* Pink pastel */
    --danger-color: #f125b0ff;    /* Pink tua */
}

        /* Base Styles */
        body {
            font-family: 'Roboto', sans-serif;
            line-height: 1.6;
            color: var(--dark-text);
            background-color: var(--light-bg);
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Typography */
        h1, h2, h3, h4, h5, h6 {
            color: var(--primary-color);
            margin-bottom: 0.8em;
        }

        h1 { font-size: 2.8em; }
        h2 { font-size: 2.2em; }
        h3 { font-size: 1.8em; }

        p {
            margin-bottom: 1em;
        }

        a {
            color: var(--accent-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        a:hover {
            color: var(--primary-color);
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            transition: background-color 0.3s ease, color 0.3s ease;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background-color: var(--accent-color);
            color: var(--light-text);
        }

        .btn-primary:hover {
            background-color: #FFEB3B;  /* Darker accent */
        }

        .btn-secondary {
            background-color: var(--primary-color);
            color: var(--light-text);
        }

        .btn-secondary:hover {
            background-color: #FFF9C4;  /* Darker primary */
        }

        .btn-outline-primary {
            background-color: transparent;
            color: var(--accent-color);
            border: 2px solid var(--accent-color);
        }

        .btn-outline-primary:hover {
            background-color: var(--accent-color);
            color: var(--light-text);
        }

        .btn-large {
            padding: 15px 30px;
            font-size: 1.1em;
        }

        .btn-danger {
            background-color: var(--danger-color);
            color: var(--light-text);
        }

        .btn-danger:hover {
            background-color: #FFF9C4;  ; /* Darker red */
        }

       /* Header & Navbar */
.main-header {
    background-color: #FFFFFF; /* Putih */
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    padding: 15px 0;
}

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.navbar-brand img {
    height: 40px;
}

.nav-links {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
}

.nav-links li {
    margin-left: 30px;
    position: relative;
}

.nav-links a {
    color: #F48FB1; /* Pink lembut */
    font-weight: 500;
    padding: 10px 0;
    display: block;
}

.nav-links a:hover {
    color: #FFEB3B; /* Kuning cerah */
}

.dropdown-menu {
    display: none;
    position: absolute;
    background-color: #FFFFFF; /* Putih */
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    min-width: 180px;
    z-index: 10;
    border-radius: 5px;
    overflow: hidden;
    padding: 10px 0;
}

.dropdown:hover .dropdown-menu {
    display: block;
}

.dropdown-menu a {
    color: #212121; /* Abu gelap */
    padding: 10px 20px;
    display: block;
}

.dropdown-menu a:hover {
    background-color: #f4dd0eff; /* Kuning pastel */
    color: #F48FB1; /* Pink lembut */
}

        /* Hero Section */
        .hero-section {
        background: linear-gradient(to bottom,#FFFFFF(13, 71, 161, 0.1), rgba(13, 71, 161, 0.5)),
            url('/img/Kinay.jpg') no-repeat center center/cover;
        color: var(--light-text);
        text-align: center;
        padding: 100px 20px;
        border-bottom-left-radius: 20px;
        border-bottom-right-radius: 20px;
        }

        .hero-section h1 {
            color: var(--light-text);
            font-size: 3.5em;
            margin-bottom: 0.5em;
        }

        .hero-section p {
            font-size: 1.3em;
            margin-bottom: 2em;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-buttons .btn {
            margin: 0 10px;
        }

        /* Services Overview */
        .services-overview {
            padding: 80px 0;
            background-color: var(--light-bg);
            text-align: center;
        }

        .services-overview h2 {
            margin-bottom: 40px;
        }

        .service-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .service-card {
            background-color: var(--light-text);
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-card .icon {
            font-size: 3em;
            color: var(--accent-color);
            margin-bottom: 20px;
        }

        .service-card h3 {
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        /* Why Choose Us */
        .why-choose-us {
            padding: 80px 0;
            background-color: var(--light-text);
            text-align: center;
        }

        .why-choose-us h2 {
            margin-bottom: 40px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .feature-item {
            padding: 30px;
            border: 1px solid #E0E0E0;
            border-radius: 8px;
            text-align: center;
        }

        .feature-item i {
            font-size: 2.5em;
            color: var(--accent-color);
            margin-bottom: 15px;
        }

        .feature-item h3 {
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        /* Call to Action Section */
        .call-to-action {
            background-color: var(--primary-color);
            color: var(--light-text);
            padding: 60px 20px;
            text-align: center;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        .call-to-action h2 {
            color: var(--light-text);
            margin-bottom: 20px;
        }

        .call-to-action p {
            font-size: 1.1em;
            margin-bottom: 30px;
        }


        /* Footer */
.main-footer {
    background-color: #F8BBD0; /* Pink pastel */
    color: #FFFFFF; /* Putih */
    padding: 60px 0 20px;
    font-size: 0.9em;
}

.footer-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
}

.footer-col h4 {
    color: #FFFFFF; /* Putih */
    margin-bottom: 20px;
    font-size: 1.2em;
}

.footer-col ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-col ul li {
    margin-bottom: 10px;
}

.footer-col ul li a {
    color: #FFFFFF; /* Putih */
    opacity: 0.8;
}

.footer-col ul li a:hover {
    opacity: 1;
    color: #FFEBEE; /* Putih pink soft */
}

.footer-col p {
    margin-bottom: 10px;
    opacity: 0.8;
    color: #FFFFFF;
}

.footer-col i {
    margin-right: 8px;
    color: #FFFFFF; /* Ikon putih */
}

.social-icons a {
    color: #FFFFFF; /* Putih */
    font-size: 1.5em;
    margin-right: 15px;
    opacity: 0.8;
}

.social-icons a:hover {
    color: #FFEBEE; /* Pink very soft */
    opacity: 1;
}

.footer-bottom {
    text-align: center;
    border-top: 1px solid rgba(255, 255, 255, 1);
    padding-top: 20px;
    margin-top: 20px;
    opacity: 0.7;
    color: #FFFFFF;
}

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .nav-links {
                flex-direction: column;
                width: 100%;
                margin-top: 15px;
                /* Ini akan dikontrol oleh JS untuk menu mobile, defaultnya disembunyikan */
                display: none;
            }

            .nav-links.active { /* Kelas untuk menampilkan menu mobile */
                display: flex;
            }

            .nav-links li {
                margin: 0;
                width: 100%;
                text-align: center;
            }

            .nav-links li a {
                padding: 15px 0;
                border-top: 1px solid #eee;
            }

            .dropdown-menu {
                position: static;
                box-shadow: none;
                width: 100%;
                padding: 0;
            }

            .dropdown-menu a {
                padding-left: 40px; /* Indent dropdown items */
            }

            .hero-section h1 {
                font-size: 2.5em;
            }

            .hero-section p {
                font-size: 1em;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .hero-buttons .btn {
                margin: 10px 0;
                width: 80%; /* Adjust width for mobile buttons */
                max-width: 300px;
            }

            .service-cards, .features-grid, .footer-grid {
                grid-template-columns: 1fr;
            }

            .mobile-menu-toggle {
                display: block; /* Tampilkan tombol toggle di mobile */
            }
        }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none; /* Sembunyikan secara default di desktop */
            background: none;
            border: none;
            font-size: 1.8em;
            color: var(--primary-color);
            cursor: pointer;
            padding: 5px 10px;
        }
    </style>
</head>
<body>
    <header class="main-header">
     <nav class="navbar">
        <div class="container">
            <!-- <a href="{{ url('/') }}" class="navbar-brand">
                <img src="{{ asset('img/Kinay.jpg') }}" alt="Nama Perusahaan Logo">
            </a> -->
            <button class="mobile-menu-toggle" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="nav-links">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li class="dropdown">
                    <a href="#">Layanan <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-menu">
                        <a href="{{ url('/layanan/pajak') }}">Pajak</a>
                        <a href="{{ url('/layanan/audit') }}">Audit</a>
                        <a href="{{ url('/layanan/pembukuan') }}">Pembukuan</a>
                        </div>
                </li>
                <li><a href="{{ url('/tentang-kami') }}">Tentang Kami</a></li>
                <li><a href="{{ url('/blog') }}">Artikel</a></li>
                <li><a href="{{ url('/kontak') }}">Hubungi Kami</a></li>

                {{-- Bagian Autentikasi Laravel --}}
                @guest
                    <li><a href="{{ route('login') }}">Login</a></li>
                    @if (Route::has('register'))
                        <li><a href="{{ route('register') }}" >Register</a></li>
                    @endif
                @else
                    <li class="dropdown">
                        <a href="#">{{ Auth::user()->name }} <i class="fas fa-chevron-down"></i></a>
                        <div class="dropdown-menu">
                            <a href="{{ url('/dashboard') }}">Dashboard</a> {{-- Asumsi ada halaman dashboard --}}
                            <a href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="btn-danger-link">
                                Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                @endguest
                {{-- Akhir Bagian Autentikasi --}}

            </ul>
            {{-- Tombol CTA utama (non-auth) --}}
            @guest
                @endguest
        </div>
    </nav>
    </header>

    <main class="content-wrapper">
        <section class="hero-section">
            <div class="container">
                <h1>NailArt+</h1>
                <p>Tren nail art + tutorial + booking salon.</p>
                <div class="hero-buttons">
                    <a href="{{ url('/konsultasi') }}" class="btn btn-primary btn-large">Mulai Konsultasi Gratis</a>
                    <a href="{{ url('/layanan') }}" class="btn btn-secondary btn-large">Lihat Layanan Kami</a>
                </div>
            </div>
        </section>

        <section class="services-overview">
            <div class="container">
                <h2>Layanan Unggulan Kami</h2>
                <div class="service-cards">
                    <div class="service-card">
                        <i class="fas fa-chart-line icon"></i>
                        <h3>Konsultasi Perjalanan</h3>
                        <p>Membantu merencanakan dan mengatur perjalanan wisata.</p>
                    </div>
                    <div class="service-card">
                        <i class="fas fa-book icon"></i>
                        <h3>Pembukuan & Laporan Keuangan</h3>
                        <p>Catatan keuangan akurat untuk mengetahui kondisi keuangan yang akurat.</p>
                    </div>
                    <div class="service-card">
                        <i class="fas fa-magnifying-glass-dollar icon"></i>
                        <h3>Audit Independen</h3>
                        <p>Memastikan transparansi dan kepatuhan finansial perusahaan Anda.</p>
                    </div>
                </div>
                <div class="text-center">
                    <a href="{{ url('/layanan') }}" class="btn btn-outline-primary">Pelajari Lebih Lanjut tentang Layanan Kami</a>
                </div>
            </div>
        </section>

        <section class="why-choose-us">
            <div class="container">
                <h2>Mengapa Memilih Kami?</h2>
                <div class="features-grid">
                    <div class="feature-item">
                        <i class="fas fa-award"></i>
                        <h3>Pengalaman & Keahlian</h3>
                        <p>Tim profesional dengan pengalaman bertahun-tahun di berbagai industri.</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-shield-alt"></i>
                        <h3>Integritas & Kepercayaan</h3>
                        <p>Menjaga kerahasiaan dan integritas data keuangan Anda adalah prioritas kami.</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-lightbulb"></i>
                        <h3>Solusi Inovatif</h3>
                        <p>Mengadopsi teknologi terbaru untuk layanan yang lebih efisien dan akurat.</p>
                    </div>
                </div>
            </div>
        </section>
                <!-- Profil Section -->
        <section class="about-me">
            <div class="container about-container">
                <div class="about-photo">
                    <img src="/img/.jpg" alt="Foto Profil">
                </div>
                <div class="about-content">
                    <h2>Profil</h2>
                    <p>
                        Halo! Nama saya <strong>Anisa Bela</strong>. Saya seorang 
                        <strong>Mahasiswa Universitas Hang Tuah Pekanbaru</strong> yang berlokasi di Pekanbaru, Riau.
                        Dengan Program Studi Sistem Informasi di bidang pengembangan web, saya memiliki 
                        keahlian dalam membangun situs web modern, fungsional, dan premium.
                    </p>

                    <div class="about-details">
                        <p><strong>Name:</strong> Anisa Bela</p>
                        <p><strong>Phone:</strong> +6282285381544</p>
                        <p><strong>Experience:</strong> 5 Years</p>
                        <p><strong>Age:</strong> 20</p>
                        <p><strong>Address:</strong> Pekanbaru, Riau</p>
                    </div>
        </section>
<section class="call-to-action">
    <div class="container">
        <h2>Ingin Tampil dengan Nail Art yang Lebih Cantik?</h2>
        <p>Dapatkan inspirasi, tutorial, dan booking salon nail art dengan mudah hanya dalam satu aplikasi.</p>
        <a href="{{ url('/kontak') }}" class="btn btn-primary btn-large">Mulai Nail Art Sekarang</a>
    </div>
</section>


    <footer class="main-footer">
    <div class="container">
        <div class="footer-grid">

            <div class="footer-col">
                <h4>Nailify Studio</h4>
                <p>Tampil cantik dengan nail art modern, desain estetik, dan layanan profesional.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Menu Utama</h4>
                <ul>
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ url('/layanan') }}">Layanan Nail Art</a></li>
                    <li><a href="{{ url('/galeri') }}">Galeri Desain</a></li>
                    <li><a href="{{ url('/tutorial') }}">Tutorial Nail Art</a></li>
                </ul>
            </div>

        </div>
    </div>
</footer>

                <div class="footer-col">
                    <h4>Hubungi Kami</h4>
                    <p><i class="fas fa-map-marker-alt"></i> Jl. Aik Karang, Belitung</p>
                    <p><i class="fas fa-phone"></i> +62 831 8384 8066</p>
                    <p><i class="fas fa-envelope"></i> @tourxtravel.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Universitas Hang Tuah Pekanbaru.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
            const navLinks = document.querySelector('.nav-links');

            if (mobileMenuToggle && navLinks) {
                mobileMenuToggle.addEventListener('click', function () {
                    navLinks.classList.toggle('active');
                });
            }

            // Untuk dropdown menu di desktop
            const dropdowns = document.querySelectorAll('.dropdown');
            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('mouseenter', () => {
                    const dropdownMenu = dropdown.querySelector('.dropdown-menu');
                    if (dropdownMenu) {
                        dropdownMenu.style.display = 'block';
                    }
                });
                dropdown.addEventListener('mouseleave', () => {
                    const dropdownMenu = dropdown.querySelector('.dropdown-menu');
                    if (dropdownMenu) {
                        dropdownMenu.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>