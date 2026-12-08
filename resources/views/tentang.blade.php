@extends('app')

@section('title', 'Tentang Kami | Tasty Food')

@section('body_class', 'about-body')

@section('page_styles')
    <!-- CSS Internal Langsung Disatukan -->
    <style>
        /* ==========================================================================
           BASE & RESET STYLES
           ========================================================================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body.about-body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            color: #111111;
            background-color: #ffffff;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        .about-container {
            width: 86%;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ==========================================================================
           HERO & NAVBAR SECTION
           ========================================================================== */
        .about-hero {
            position: relative;
            height: 380px;
            background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)),
                        url('{{ asset("images/optimized/monika-grabkowska-P1aohbiT-EY-unsplash.jpg") }}') center/cover no-repeat;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .about-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            padding: 30px 0;
            background-color: transparent;
            transition: background-color 0.3s ease, box-shadow 0.3s ease, backdrop-filter 0.3s ease;
        }

        .about-header.is-scrolled {
            background-color: rgba(17, 17, 17, 0.92);
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.18);
        }

        .about-header-inner {
            width: 86%;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .about-brand {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
            text-decoration: none;
            color: #ffffff;
        }

        .about-nav {
            display: flex;
            gap: 32px;
        }

        .about-nav a {
            font-size: 11px;
            text-transform: uppercase;
            text-decoration: none;
            color: #ffffff;
            font-weight: 500;
            letter-spacing: 1px;
            transition: color 0.3s ease;
        }

        .about-nav a:hover,
        .about-nav a[aria-current="page"] {
            color: #e9a000;
        }

        /* Mobile Toggle Button */
        .about-menu-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            align-items: center;
            gap: 8px;
            color: #ffffff;
        }

        .about-menu-label {
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .about-menu-toggle svg {
            width: 24px;
            height: 24px;
            stroke: #ffffff;
            stroke-width: 2;
            stroke-linecap: round;
        }

        .about-hero-inner {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-top: 60px;
        }

        .about-hero-inner h1 {
            font-size: 36px;
            font-weight: 800;
            letter-spacing: 2px;
            text-align: center;
        }

        /* ==========================================================================
           INTRO SECTION (TASTY FOOD)
           ========================================================================== */
        .about-intro {
            padding: 80px 0;
        }

        .about-intro-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .about-copy h2 {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 18px;
            letter-spacing: -0.5px;
        }

        .about-copy p {
            font-size: 11px;
            line-height: 1.8;
            color: #555555;
            margin-bottom: 15px;
        }

        .about-copy-lead {
            font-weight: 500;
        }

        /* Grid Pasangan Foto */
        .about-photo-pair {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .about-photo-pair img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        /* ==========================================================================
           VALUES SECTION (VISI & MISI)
           ========================================================================== */
        .about-values {
            background-color: #f9f9f9;
            padding: 80px 0;
            display: flex;
            flex-direction: column;
            gap: 80px;
        }

        .about-value-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .about-mission-photo {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        /* ==========================================================================
           FOOTER SECTION
           ========================================================================== */
        .about-footer {
            background-color: #111111;
            color: #ffffff;
            padding: 75px 0 25px 0;
        }

        .about-footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 40px;
        }

        .about-footer-brand .about-footer-title {
            font-size: 22px;
            font-weight: 800;
            color: #ffffff;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 18px;
        }

        .about-footer-brand p {
            font-size: 10px;
            line-height: 1.9;
            color: #cccccc;
            max-width: 320px;
        }

        .about-social-links {
            display: flex;
            gap: 12px;
            margin-top: 22px;
        }

        .about-social-links a {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background-color: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease;
        }

        .about-social-links a:hover {
            transform: translateY(-2px);
        }

        .about-social-links img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .about-footer-column h2 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #ffffff;
        }

        .about-footer-column a {
            display: block;
            font-size: 10px;
            color: #cccccc;
            text-decoration: none;
            margin-bottom: 12px;
            transition: color 0.3s ease;
        }

        .about-footer-column a:hover {
            color: #e9a000;
        }

        .about-contact-column a {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .about-contact-column img {
            width: 20px;
            height: 22px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .about-copyright {
            text-align: center;
            margin-top: 60px;
            padding-top: 25px;
            border-top: 1px solid #222222;
            font-size: 9px;
            color: #888888;
        }

        /* ==========================================================================
           RESPONSIVE MEDIA QUERIES (MOBILE & TABLET)
           ========================================================================== */
        @media (max-width: 992px) {
            .about-intro-grid,
            .about-value-row {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .about-mission {
                display: flex;
                flex-direction: column;
            }

            .about-footer-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 35px;
            }
        }

        @media (max-width: 768px) {
            .about-hero {
                height: 300px;
            }

            .about-hero-inner h1 {
                font-size: 28px;
            }

            .about-menu-toggle {
                display: flex;
            }

            .about-nav {
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background-color: #111111;
                flex-direction: column;
                align-items: center;
                padding: 25px 0;
                gap: 20px;
                clip-path: polygon(0 0, 100% 0, 100% 0, 0 0);
                transition: clip-path 0.4s ease-in-out;
                box-shadow: 0 10px 15px rgba(0, 0, 0, 0.3);
            }

            .about-header.is-open .about-nav {
                clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
            }

            .about-header.is-open {
                background-color: #111111;
            }

            .about-photo-pair img {
                height: 180px;
            }

            .about-mission-photo {
                height: 200px;
            }
        }

        @media (max-width: 576px) {
            .about-footer-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .about-photo-pair {
                grid-template-columns: 1fr;
            }

            .about-photo-pair img {
                height: 200px;
            }
        }
    </style>
@endsection

@section('content')
<main class="about-page">
    <section class="about-hero" aria-labelledby="about-title">
        <header class="about-header site-header">
            <div class="about-header-inner">
                <a class="about-brand" href="{{ route('home') }}" aria-label="Tasty Food, kembali ke beranda">TASTY FOOD</a>

                <button class="about-menu-toggle site-menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="about-navigation">
                    <span class="site-menu-toggle__line"></span>
                    <span class="site-menu-toggle__line"></span>
                    <span class="site-menu-toggle__line"></span>
                </button>

                <nav class="about-nav site-nav" id="about-navigation" aria-label="Navigasi utama">
                    <a href="{{ route('home') }}#home">Home</a>
                    <a href="{{ route('tentang') }}" aria-current="page">Tentang</a>
                    <a href="{{ route('berita') }}">Berita</a>
                    <a href="{{ route('galeri') }}">Galeri</a>
                    <a href="{{ route('kontak') }}">Kontak</a>
                </nav>
            </div>
        </header>

        <div class="about-hero-inner">
            <h1 id="about-title">TENTANG KAMI</h1>
        </div>
    </section>

    <section class="about-intro" aria-labelledby="intro-title">
        <div class="about-container about-intro-grid">
            <div class="about-copy">
                <h2 id="intro-title">TASTY FOOD</h2>
                <p class="about-copy-lead">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante.
                </p>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante.
                </p>
            </div>

            <div class="about-photo-pair">
                <img src="{{ asset('images/optimized/anna-pelzer-IGfIGP5ONV0-unsplash.jpg') }}" alt="Salad segar dengan aneka sayuran" width="1400" height="933" fetchpriority="high" decoding="async">
                <img src="{{ asset('images/optimized/brooke-lark-1Rm9GLHV0UA-unsplash.jpg') }}" alt="Hidangan sehat yang disiapkan dengan bahan segar" width="933" height="1400" loading="lazy" decoding="async">
            </div>
        </div>
    </section>

    <div class="about-values">
        <section class="about-container about-value-row about-vision" aria-labelledby="vision-title">
            <div class="about-photo-pair">
                <img src="{{ asset('images/optimized/luisa-brimble-HvXEbkcXjSk-unsplash.jpg') }}" alt="Hidangan sehat tersaji di meja" loading="lazy" decoding="async">
                <img src="{{ asset('images/optimized/jonathan-borba-Gkc_xM3VY34-unsplash.jpg') }}" alt="Semangkuk hidangan dengan bahan berwarna segar" loading="lazy" decoding="async">
            </div>
            <div class="about-copy">
                <h2 id="vision-title">VISI</h2>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce scelerisque magna aliquet cursus tempus. Duis viverra metus et turpis elementum elementum. Aliquam rutrum placerat tellus ut suscipit. Curabitur luctus lectus vitae eros malesuada eleifend. Mauris eget tellus odio. Phasellus vestibulum turpis ac sem commodo, at posuere eros consequat. Duis nec ex at ante volutpat posuere. Morbi vel nunc tortor, nulla facilisi. Nulla accumsan ullamcorper purus nec venenatis. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer imperdiet erat vel leo rutrum lobortis.
                </p>
            </div>
        </section>

        <section class="about-container about-value-row about-mission" aria-labelledby="mission-title">
            <div class="about-copy">
                <h2 id="mission-title">MISI</h2>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce scelerisque magna aliquet cursus tempus. Duis viverra metus et turpis elementum elementum. Aliquam rutrum placerat tellus ut suscipit. Curabitur luctus lectus vitae eros malesuada eleifend. Mauris eget tellus odio. Phasellus vestibulum turpis ac sem commodo, at posuere eros consequat. Duis nec ex at ante volutpat posuere. Morbi vel nunc tortor, nulla facilisi. Nulla accumsan ullamcorper purus nec venenatis. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer imperdiet erat vel leo rutrum lobortis.
                </p>
            </div>
            <img class="about-mission-photo" src="{{ asset('images/optimized/fathul-abrar-T-qI_MI2EMA-unsplash.jpg') }}" alt="Bahan segar yang digunakan untuk menyiapkan makanan" loading="lazy" decoding="async">
        </section>
    </div>

    <footer class="about-footer" id="about-contact">
        <div class="about-container">
            <div class="about-footer-grid">
                <div class="about-footer-brand">
                    <a href="{{ route('home') }}" class="about-footer-title">Tasty Food</a>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                    <div class="about-social-links" aria-label="Media sosial">
                        <a href="#" aria-label="Facebook Tasty Food">
                            <img src="{{ asset('images/001-facebook.png') }}" alt="">
                        </a>
                        <a href="#" aria-label="Twitter Tasty Food">
                            <img src="{{ asset('images/002-twitter.png') }}" alt="">
                        </a>
                    </div>
                </div>

                <div class="about-footer-column">
                    <h2>Useful links</h2>
                    <a href="{{ route('berita') }}">Blog</a>
                    <a href="{{ route('home') }}#tentang">Hewan</a>
                    <a href="{{ route('galeri') }}">Galeri</a>
                    <a href="{{ route('home') }}#berita">Testimonial</a>
                </div>

                <div class="about-footer-column">
                    <h2>Privacy</h2>
                    <a href="{{ route('home') }}#kontak">Karir</a>
                    <a href="{{ route('tentang') }}">Tentang Kami</a>
                    <a href="{{ route('kontak') }}">Kontak Kami</a>
                    <a href="{{ route('home') }}#kontak">Servis</a>
                </div>

                <div class="about-footer-column about-contact-column">
                    <h2>Contact Info</h2>
                    <a href="mailto:tastyfood@gmail.com">
                        <img src="{{ asset('images/ic_markunread_24px@2x.png') }}" alt="">
                        <span>tastyfood@gmail.com</span>
                    </a>
                    <a href="tel:+6281234567890">
                        <img src="{{ asset('images/ic_call_24px@2x.png') }}" alt="">
                        <span>+62 812 3456 7890</span>
                    </a>
                    <a href="https://maps.google.com/?q=Bandung,+Jawa+Barat">
                        <img src="{{ asset('images/ic_place_24px@2x.png') }}" alt="">
                        <span>Kota Bandung, Jawa Barat</span>
                    </a>
                </div>
            </div>

            <p class="about-copyright">Copyright ©2023 All rights reserved</p>
        </div>
    </footer>
</main>

<script>
    const aboutHeader = document.querySelector('.about-header');

    const updateHeaderOnScroll = () => {
        aboutHeader.classList.toggle('is-scrolled', window.scrollY > 24);
    };

    window.addEventListener('scroll', updateHeaderOnScroll, { passive: true });
    updateHeaderOnScroll();

</script>
@endsection