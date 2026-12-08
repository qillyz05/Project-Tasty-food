<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Food - Healthy Food</title>
    <meta name="description" content="Tasty Food - Healthy Food">
    <meta name="keywords" content="Tasty Food, Healthy Food, Restaurant, Culinary, Food Blog">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS Styling -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #111111;
            background-color: #ffffff;
            -webkit-font-smoothing: antialiased;
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        .container-custom {
            width: 86%;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Navbar */
        .header-nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            padding: 12px 0;
            background: rgba(244, 244, 244, 0.97);
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        }

        .nav-container {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 38px;
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
            text-decoration: none;
            color: #111;
        }

        .nav-menu {
            display: flex;
            gap: 32px;
            list-style: none;
        }

        .nav-menu a {
            font-size: 11px;
            text-transform: uppercase;
            text-decoration: none;
            color: #111;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-menu a:hover {
            color: #e9a000;
        }

        /* Hamburger Button (Mobile) */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            background: none;
            border: none;
            z-index: 101;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background-color: #111;
            transition: 0.3s;
        }

        /* Hero Section */
        .hero-section {
            background-color: #f4f4f4;
            position: relative;
            overflow: hidden;
            padding: 100px 0 90px;
        }

        .hero-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            min-height: 520px;
        }

        .hero-content {
            width: 48%;
            z-index: 10;
        }

        .hero-line {
            width: 42px;
            height: 2px;
            background-color: #111;
            margin-bottom: 22px;
        }

        .hero-content h1 {
            font-size: 48px;
            font-weight: 300;
            line-height: 1.2;
        }

        .hero-content h1 strong {
            display: block;
            font-weight: 800;
        }

        .hero-content p {
            font-size: 13px;
            line-height: 1.8;
            color: #555;
            max-width: 490px;
            margin: 15px 0;
        }

        .btn-primary-custom {
            display: inline-block;
            background-color: #050505;
            color: white;
            padding: 17px 42px;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .btn-primary-custom:hover {
            background-color: #e9a000;
        }

        /* Hero Image Container (Responsive Desktop & Mobile) */
        .hero-image-box {
            position: absolute;
            top: -105px;
            right: -135px;
            width: 640px;
            height: 640px;
            border-radius: 50%;
            overflow: hidden;
            border: 5px solid #ddd;
            background: #fff;
            flex-shrink: 0;
            box-shadow: 0 8px 18px rgba(0, 0, 0, .18);
        }

        .hero-image-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Tentang Section */
        .tentang-section {
            padding: 90px 0 130px;
            text-align: center;
        }

        .tentang-section h2 {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .tentang-section p {
            max-width: 520px;
            margin: 0 auto;
            font-size: 11px;
            line-height: 1.8;
            color: #555;
        }

        /* Keunggulan / Cards Section */
        .keunggulan-section {
            padding: 180px 0 145px;
            position: relative;
            overflow: hidden;
        }

        .keunggulan-background {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .keunggulan-section::before {
            position: absolute;
            inset: 0;
            z-index: 1;
            background: linear-gradient(rgba(0, 0, 0, .45), rgba(0, 0, 0, .45));
            content: "";
            pointer-events: none;
        }

        .keunggulan-section .cards-grid {
            position: relative;
            z-index: 2;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card-item {
            background: white;
            border-radius: 12px;
            padding: 140px 20px 40px;
            text-align: center;
            position: relative;
            margin-top: 35px;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }

        .card-img-wrapper {
            width: 190px;
            height: 190px;
            border-radius: 50%;
            position: absolute;
            top: -95px;
            left: 50%;
            transform: translateX(-50%);
            border: 4px solid white;
            overflow: hidden;
            background: white;
        }

        .card-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.12);
        }

        .card-item h3 {
            font-size: 20px;
            font-weight: bold;
            margin: 10px 0;
        }

        .card-item p {
            font-size: 12px;
            line-height: 1.7;
            color: #555;
        }

        /* Berita Section */
        .berita-section {
            padding: 100px 0 128px;
            background-color: #f4f4f4;
        }

        .section-title {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-title h2 {
            font-size: 28px;
            font-weight: bold;
        }

        .berita-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
        }

        .berita-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .berita-card:hover {
            transform: translateY(-4px);
        }

        .berita-card.main-article {
            grid-column: span 2;
            grid-row: span 2;
        }

        .berita-img {
            width: 100%;
            height: 200px;
            overflow: hidden;
            background-color: #eee;
        }

        .main-article .berita-img {
            height: 390px;
        }

        .berita-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .berita-body {
            padding: 18px;
            display: flex;
            flex-direction: column;
            flex: 1;
            justify-content: space-between;
        }

        .berita-body h3 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .berita-body p {
            font-size: 12px;
            line-height: 1.8;
            color: #555;
        }

        .berita-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding-top: 10px;
        }

        .read-more {
            color: #e9a000;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
        }

        .read-more:hover {
            text-decoration: underline;
        }

        .dots {
            color: #ccc;
            font-size: 10px;
        }

        /* Galeri Section */
        .galeri-section {
            padding: 80px 0 150px;
        }

        .galeri-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .galeri-item {
            overflow: hidden;
            border-radius: 12px;
            height: 400px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .galeri-item img {
            height: 100%;
            width: 100%;
            object-fit: cover;
            border-radius: 12px;
            transition: transform 0.3s ease;
        }

        .galeri-item img:hover {
            transform: scale(1.025);
        }

        .text-center {
            text-align: center;
        }

        .mt-35 {
            margin-top: 35px;
        }

        /* Footer Section */
        .footer-section {
            background-color: #111;
            color: white;
            padding: 125px 0 60px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
        }

        .footer-col h2 {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .footer-col h3 {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .footer-col p {
            font-size: 11px;
            line-height: 1.9;
            color: #ccc;
        }

        .social-icons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .social-btn {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
        }

        .social-btn img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .footer-links a {
            font-size: 10px;
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: #e9a000;
        }

        .footer-contact-info {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .footer-contact-info p {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 10px;
            color: #ccc;
        }

        .footer-contact-info img {
            width: 20px;
            height: 22px;
            flex: 0 0 22px;
            object-fit: contain;
        }

        .copyright {
            text-align: center;
            margin-top: 250px;
            font-size: 9px;
            color: #999;
        }

        /* ================= RESPONSIVE MEDIA QUERIES ================= */
        @media (max-width: 992px) {
            .hero-section {
                padding: 110px 0 55px;
            }
            .hero-wrapper {
                flex-direction: column;
                text-align: center;
                gap: 26px;
                min-height: 0;
            }
            .hero-content {
                width: 100%;
                order: 1;
            }
            .hero-line {
                margin: 0 auto 22px auto;
            }
            .hero-content p {
                max-width: 100%;
            }
            .hero-image-box {
                width: 280px;
                height: 280px;
                margin: 0 auto;
                position: relative;
                inset: auto;
                order: 2;
            }
            .tentang-section {
                padding: 65px 0 48px;
            }
            .keunggulan-section {
                padding: 80px 0;
            }
            .card-item {
                padding: 65px 20px 25px;
            }
            .card-img-wrapper {
                width: 110px;
                height: 110px;
                top: -55px;
            }
            .card-item h3 {
                font-size: 17px;
            }
            .card-item p {
                font-size: 11px;
            }
            .berita-section {
                padding: 80px 0;
            }
            .berita-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .berita-card.main-article {
                grid-column: 1 / -1;
                grid-row: auto;
            }
            .main-article .berita-img {
                height: 300px;
            }
            .berita-body h3 {
                font-size: 14px;
            }
            .berita-body p {
                font-size: 10px;
            }
            .galeri-section {
                padding: 80px 0;
            }
            .galeri-item {
                height: 300px;
            }
            .footer-section {
                padding: 75px 0 25px;
            }
            .footer-col h2 {
                font-size: 23px;
            }
            .footer-col p {
                font-size: 10px;
            }
            .copyright {
                margin-top: 60px;
            }
            .cards-grid,
            .galeri-grid,
            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .nav-container {
                justify-content: space-between;
                gap: 0;
            }
            .hamburger {
                display: flex;
                width: 44px;
                height: 44px;
                margin-left: auto;
                align-items: flex-end;
                justify-content: center;
            }
            .nav-menu {
                position: absolute;
                top: 100%;
                right: 7%;
                left: auto;
                width: min(260px, 86vw);
                background-color: white;
                flex-direction: column;
                align-items: stretch;
                padding: 12px 18px;
                gap: 0;
                box-shadow: 0 10px 15px rgba(0,0,0,0.1);
                clip-path: polygon(0 0, 100% 0, 100% 0, 0 0);
                transition: clip-path 0.4s ease-in-out;
            }
            .nav-menu li {
                text-align: right;
            }
            .nav-menu a {
                display: flex;
                min-height: 44px;
                align-items: center;
                justify-content: flex-end;
            }
            .nav-menu.active {
                clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
            }
            .hero-wrapper {
                flex-direction: column;
            }
            .hero-content {
                order: 1;
            }
            .hero-image-box {
                order: 2;
            }
        }

        @media (max-width: 576px) {
            .hero-section {
                padding: 105px 0 42px;
            }
            .cards-grid, 
            .berita-grid, 
            .galeri-grid, 
            .footer-grid {
                grid-template-columns: 1fr;
            }
            .hero-content h1 {
                font-size: 28px;
            }
            .hero-content p {
                font-size: 11px;
            }
            .hero-image-box {
                width: 220px;
                height: 220px;
            }
            .berita-grid {
                grid-template-columns: 1fr;
            }
            .berita-card.main-article {
                grid-column: auto;
            }
            .main-article .berita-img {
                height: 220px;
            }
            .galeri-item {
                height: 240px;
            }
        }

        @media (min-width: 993px) and (max-width: 1200px) {
            .hero-content {
                width: 54%;
            }
            .hero-content h1 {
                font-size: 42px;
            }
            .hero-image-box {
                width: 500px;
                height: 500px;
                top: -35px;
                right: -120px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/site-navigation.css') }}">
</head>
<body>

    <!-- NAVBAR -->
    <header class="header-nav site-header site-header--light">
        <div class="container-custom nav-container">
            <a href="#home" class="logo">TASTY FOOD</a>
            
            <button class="hamburger site-menu-toggle" id="hamburger" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="nav-menu">
                <span class="site-menu-toggle__line"></span>
                <span class="site-menu-toggle__line"></span>
                <span class="site-menu-toggle__line"></span>
            </button>

            <nav>
                <ul class="nav-menu site-nav" id="nav-menu">
                    <li><a href="#home">Home</a></li>
                    <li><a href="{{ route('tentang') }}">Tentang</a></li>
                    <li><a href="{{ route('berita') }}">Berita</a></li>
                    <li><a href="{{ route('galeri') }}">Galeri</a></li>
                    <li><a href="{{ route('kontak') }}">Kontak</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero-section" id="home">
        <div class="container-custom hero-wrapper">
            <div class="hero-content">
                <div class="hero-line"></div>
                <h1>
                    HEALTHY
                    <strong>TASTY FOOD</strong>
                </h1>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque.
                </p>
                <a href="#tentang" class="btn-primary-custom">TENTANG KAMI</a>
            </div>

            <!-- Hero Image (Tetap Muncul di Mobile & Desktop) -->
            <div class="hero-image-box">
                <img src="{{ asset('images/optimized/img-4-2000x2000.jpg') }}" alt="Healthy Food" width="1000" height="1000" fetchpriority="high" decoding="async">
            </div>
        </div>
    </section>

    <!-- TENTANG KAMI -->
    <section class="tentang-section" id="tentang">
        <div class="container-custom">
            <h2>TENTANG KAMI</h2>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque.
            </p>
            <div style="width: 55px; height: 2px; background-color: #111; margin: 25px auto 0 auto;"></div>
        </div>
    </section>

    <!-- KEUNGGULAN -->
    <section class="keunggulan-section">
        <img class="keunggulan-background" src="{{ asset('images/optimized/monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}" alt="" aria-hidden="true" loading="lazy" decoding="async">
        <div class="container-custom cards-grid">
            
            <div class="card-item">
                <div class="card-img-wrapper">
                    <img src="{{ asset('images/optimized/img-1.jpg') }}" alt="Food" loading="lazy" decoding="async">
                </div>
                <h3>LOREM IPSUM</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
            </div>

            <div class="card-item">
                <div class="card-img-wrapper">
                    <img src="{{ asset('images/optimized/img-2.jpg') }}" alt="Food" loading="lazy" decoding="async">
                </div>
                <h3>LOREM IPSUM</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
            </div>

            <div class="card-item">
                <div class="card-img-wrapper">
                    <img src="{{ asset('images/optimized/img-3.jpg') }}" alt="Food" loading="lazy" decoding="async">
                </div>
                <h3>LOREM IPSUM</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
            </div>

            <div class="card-item">
                <div class="card-img-wrapper">
                    <img src="{{ asset('images/optimized/img-4.jpg') }}" alt="Food" loading="lazy" decoding="async">
                </div>
                <h3>LOREM IPSUM</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
            </div>

        </div>
    </section>

    <!-- BERITA -->
    <section class="berita-section" id="berita">
        <div class="container-custom">
            <div class="section-title">
                <h2>BERITA KAMI</h2>
            </div>

            <div class="berita-grid">
                @if ($mainNews)
                    <article class="berita-card main-article">
                        <div class="berita-img">
                            <img src="{{ $mainNews->image_url }}" alt="{{ $mainNews->title }}" loading="lazy" decoding="async">
                        </div>
                        <div class="berita-body">
                            <div>
                                <h3>{{ $mainNews->title }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit($mainNews->content, 420) }}</p>
                            </div>
                            <div class="berita-footer">
                                <a href="{{ route('berita') }}" class="read-more">Baca selengkapnya</a>
                                <span class="dots">•••</span>
                            </div>
                        </div>
                    </article>
                @else
                <article class="berita-card main-article">
                    <div class="berita-img">
                        <img src="{{ asset('images/optimized/fathul-abrar-T-qI_MI2EMA-unsplash.jpg') }}" alt="Berita Utama" loading="lazy" decoding="async">
                    </div>
                    <div class="berita-body">
                        <div>
                            <h3>LOREM IPSUM DOLOR SIT AMET, CONSECTETUR ADIPISCING ELIT</h3>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce scelerisque magna aliquet cursus tempus. Duis viverra metus et turpis elementum elementum. Aliquam rutrum placerat tellus et suscipit. Curabitur facilisis lectus vitae eros malesuada eleifend. Mauris eget tellus odio. Pellentesque ultrices turpis ac sem commodo, at posuere eros consequat.
                            </p>
                        </div>
                        <div class="berita-footer">
                            <a href="#" class="read-more">Baca selengkapnya</a>
                            <span class="dots">•••</span>
                        </div>
                    </div>
                </article>
                @endif

                @if ($otherNews->isNotEmpty())
                    @foreach ($otherNews as $item)
                        <article class="berita-card">
                            <div class="berita-img">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                            </div>
                            <div class="berita-body">
                                <div>
                                    <h3>{{ $item->title }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit($item->content, 150) }}</p>
                                </div>
                                <div class="berita-footer">
                                    <a href="{{ route('berita') }}" class="read-more">Baca selengkapnya</a>
                                    <span class="dots">•••</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                @else
                <article class="berita-card">
                    <div class="berita-img">
                        <img src="{{ asset('images/optimized/sanket-shah-SVA7TyHxojY-unsplash.jpg') }}" alt="Berita 1" loading="lazy" decoding="async">
                    </div>
                    <div class="berita-body">
                        <div>
                            <h3>LOREM IPSUM</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
                        </div>
                        <div class="berita-footer">
                            <a href="#" class="read-more">Baca selengkapnya</a>
                            <span class="dots">•••</span>
                        </div>
                    </div>
                </article>

                <article class="berita-card">
                    <div class="berita-img">
                        <img src="{{ asset('images/optimized/sebastian-coman-photography-eBmyH7oO5wY-unsplash.jpg') }}" alt="Berita 2" loading="lazy" decoding="async">
                    </div>
                    <div class="berita-body">
                        <div>
                            <h3>LOREM IPSUM</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
                        </div>
                        <div class="berita-footer">
                            <a href="#" class="read-more">Baca selengkapnya</a>
                            <span class="dots">•••</span>
                        </div>
                    </div>
                </article>

                <article class="berita-card">
                    <div class="berita-img">
                        <img src="{{ asset('images/optimized/jimmy-dean-Jvw3pxgeiZw-unsplash.jpg') }}" alt="Berita 3" loading="lazy" decoding="async">
                    </div>
                    <div class="berita-body">
                        <div>
                            <h3>LOREM IPSUM</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
                        </div>
                        <div class="berita-footer">
                            <a href="#" class="read-more">Baca selengkapnya</a>
                            <span class="dots">•••</span>
                        </div>
                    </div>
                </article>

                <article class="berita-card">
                    <div class="berita-img">
                        <img src="{{ asset('images/optimized/luisa-brimble-HvXEbkcXjSk-unsplash.jpg') }}" alt="Berita 4" loading="lazy" decoding="async">
                    </div>
                    <div class="berita-body">
                        <div>
                            <h3>LOREM IPSUM</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
                        </div>
                        <div     class="berita-footer">
                            <a href="#" class="read-more">Baca selengkapnya</a>
                            <span class="dots">•••</span>
                        </div>
                    </div>
                </article>
                @endif

            </div>
        </div>
    </section>

    <!-- GALERI -->
    <section class="galeri-section" id="galeri">
        <div class="container-custom">
            <div class="section-title">
                <h2>GALERI KAMI</h2>
            </div>

            <div class="galeri-grid">
                @forelse ($galleries as $gallery)
                    <div class="galeri-item">
                        <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title ?: 'Foto galeri Tasty Food' }}" loading="lazy" decoding="async">
                    </div>
                @empty
                    <div class="galeri-item">
                        <img src="{{ asset('images/optimized/brooke-lark-oaz0raysASk-unsplash.jpg') }}" alt="Galeri 1" loading="lazy" decoding="async">
                    </div>
                    <div class="galeri-item">
                        <img src="{{ asset('images/optimized/ella-olsson-mmnKI8kMxpc-unsplash.jpg') }}" alt="Galeri 2" loading="lazy" decoding="async">
                    </div>
                    <div class="galeri-item">
                        <img src="{{ asset('images/optimized/eiliv-aceron-ZuIDLSz3XLg-unsplash.jpg') }}" alt="Galeri 3" loading="lazy" decoding="async">
                    </div>
                    <div class="galeri-item">
                        <img src="{{ asset('images/optimized/jonathan-borba-Gkc_xM3VY34-unsplash.jpg') }}" alt="Galeri 4" loading="lazy" decoding="async">
                    </div>
                    <div class="galeri-item">
                        <img src="{{ asset('images/optimized/mariana-medvedeva-iNwCO9ycBlc-unsplash.jpg') }}" alt="Galeri 5" loading="lazy" decoding="async">
                    </div>
                    <div class="galeri-item">
                        <img src="{{ asset('images/optimized/monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}" alt="Galeri 6" loading="lazy" decoding="async">
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-35">
                <a href="{{ route('galeri') }}" class="btn-primary-custom">LIHAT LEBIH BANYAK</a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer-section" id="kontak">
        <div class="container-custom footer-grid">
            
            <div class="footer-col">
                <h2>Tasty Food</h2>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.
                </p>
                <div class="social-icons">
                    <a href="#" class="social-btn" aria-label="Facebook Tasty Food"><img src="{{ asset('images/001-facebook@2x.png') }}" alt=""></a>
                    <a href="#" class="social-btn" aria-label="Twitter Tasty Food"><img src="{{ asset('images/002-twitter@2x.png') }}" alt=""></a>
                </div>
            </div>

            <div class="footer-col footer-links">
                <h3>Useful Links</h3>
                <a href="{{ route('berita') }}">Blog</a>
                <a href="#tentang">Hewan</a>
                <a href="{{ route('galeri') }}">Galeri</a>
                <a href="#">Testimonial</a>
            </div>

            <div class="footer-col footer-links">
                <h3>Privacy</h3>
                <a href="#">Karir</a>
                <a href="#tentang">Tentang Kami</a>
                <a href="{{ route('kontak') }}">Kontak Kami</a>
                <a href="#">Servis</a>
            </div>

            <div class="footer-col footer-contact-info">
                <h3>Contact Info</h3>
                <p><img src="{{ asset('images/ic_markunread_24px@2x.png') }}" alt=""><span>tastyfood@gmail.com</span></p>
                <p><img src="{{ asset('images/ic_call_24px@2x.png') }}" alt=""><span>+62 812 3456 7890</span></p>
                <p><img src="{{ asset('images/ic_place_24px@2x.png') }}" alt=""><span>Kota Bandung, Jawa Barat</span></p>
            </div>

        </div>

        <div class="copyright">
            Copyright © 2026 All rights reserved
        </div>
    </footer>

    <script src="{{ asset('js/site-navigation.js') }}" defer></script>

</body>
</html>