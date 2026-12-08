@extends('app')

@section('title', 'Galeri | Tasty Food')

@section('body_class', 'gallery-page')

@section('page_styles')
    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body.gallery-page {
            margin: 0;
            color: #111111;
            background: #ffffff;
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .gallery-container {
            width: min(86%, 1200px);
            margin-inline: auto;
        }

        .gallery-page a:focus-visible,
        .gallery-page button:focus-visible {
            outline: 3px solid #e9a000;
            outline-offset: 4px;
        }

        .gallery-hero {
            position: relative;
            display: flex;
            min-height: 380px;
            align-items: center;
            color: #ffffff;
            background:
                linear-gradient(90deg, rgba(0, 0, 0, 0.56), rgba(0, 0, 0, 0.08)),
                linear-gradient(0deg, rgba(0, 0, 0, 0.25), transparent 65%),
                url('{{ asset("images/optimized/monika-grabkowska-P1aohbiT-EY-unsplash.jpg") }}') center 53% / cover no-repeat;
        }

        .gallery-header {
            position: absolute;
            z-index: 2;
            top: 0;
            left: 0;
            width: 100%;
        }

        .gallery-header-inner {
            display: flex;
            min-height: 90px;
            align-items: center;
            justify-content: space-between;
        }

        .gallery-brand {
            color: #ffffff;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
            text-decoration: none;
        }

        .gallery-nav {
            display: flex;
            align-items: center;
            gap: clamp(18px, 3vw, 36px);
        }

        .gallery-nav a {
            color: #ffffff;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.04em;
            text-decoration: none;
            text-transform: uppercase;
            transition: color 160ms ease;
        }

        .gallery-nav a:hover,
        .gallery-nav a[aria-current="page"] {
            color: #f5b400;
        }

        .gallery-menu-toggle {
            display: none;
            width: 46px;
            height: 46px;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 50%;
            color: #ffffff;
            background: rgba(0, 0, 0, 0.18);
            cursor: pointer;
        }

        .gallery-menu-toggle svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-width: 2;
        }

        .gallery-hero-content {
            padding-top: 40px;
        }

        .gallery-hero h1 {
            margin: 0;
            font-size: clamp(30px, 4vw, 42px);
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.1;
        }

        .gallery-showcase {
            padding-block: 46px 50px;
            background: #f4f4f4;
        }

        .gallery-carousel {
            position: relative;
        }

        .gallery-track {
            display: flex;
            overflow-x: auto;
            border-radius: 12px;
            scroll-behavior: smooth;
            scroll-snap-type: x mandatory;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
        }

        .gallery-track::-webkit-scrollbar {
            display: none;
        }

        .gallery-slide {
            flex: 0 0 100%;
            min-width: 0;
            aspect-ratio: 2.5 / 1;
            overflow: hidden;
            scroll-snap-align: start;
        }

        .gallery-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .gallery-arrow {
            position: absolute;
            z-index: 1;
            top: 50%;
            display: grid;
            width: 48px;
            height: 48px;
            place-items: center;
            padding: 0;
            border: 0;
            border-radius: 50%;
            color: #111111;
            background: #ffffff;
            box-shadow: 0 2px 9px rgba(0, 0, 0, 0.16);
            cursor: pointer;
            transform: translateY(-50%);
            transition: color 160ms ease, background-color 160ms ease;
        }

        .gallery-arrow:hover {
            color: #ffffff;
            background: #111111;
        }

        .gallery-arrow svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 2.5;
        }

        .gallery-arrow--previous {
            left: -20px;
        }

        .gallery-arrow--next {
            right: -20px;
        }

        .gallery-arrow--previous svg {
            transform: rotate(180deg);
        }

        .gallery-carousel-status,
        .gallery-dialog-title,
        .gallery-visually-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%);
        }

        .gallery-grid-section {
            padding-block: 60px 66px;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .gallery-photo {
            display: block;
            min-width: 0;
            aspect-ratio: 1;
            overflow: hidden;
            padding: 0;
            border: 0;
            border-radius: 12px;
            background: #eeeeee;
            cursor: zoom-in;
        }

        .gallery-photo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 220ms ease;
        }

        .gallery-photo:hover img {
            transform: scale(1.035);
        }

        .gallery-dialog {
            position: relative;
            width: min(92vw, 1100px);
            max-width: none;
            max-height: 92vh;
            padding: 54px 18px 18px;
            border: 0;
            border-radius: 12px;
            background: #111111;
        }

        .gallery-dialog::backdrop {
            background: rgba(0, 0, 0, 0.84);
        }

        .gallery-dialog img {
            display: block;
            width: 100%;
            max-height: calc(92vh - 76px);
            border-radius: 6px;
            object-fit: contain;
        }

        .gallery-dialog-close {
            position: absolute;
            top: 10px;
            right: 12px;
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            color: #ffffff;
            background: transparent;
            cursor: pointer;
        }

        .gallery-dialog-close svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-width: 2;
        }

        .gallery-footer {
            padding: 58px 0 22px;
            color: #ffffff;
            background: #111111;
        }

        .gallery-footer-grid {
            display: grid;
            grid-template-columns: 2fr 0.8fr 0.8fr 1.25fr;
            gap: clamp(22px, 4vw, 48px);
        }

        .gallery-footer-title {
            display: inline-block;
            margin-bottom: 14px;
            color: #ffffff;
            font-size: 22px;
            font-weight: 800;
            text-decoration: none;
        }

        .gallery-footer-description {
            max-width: 340px;
            margin: 0;
            color: #dedede;
            font-size: 12px;
            line-height: 1.8;
        }

        .gallery-socials {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .gallery-socials a {
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
        }

        .gallery-socials img {
            display: block;
            width: 36px;
            height: 36px;
            object-fit: contain;
        }

        .gallery-footer-column h2 {
            margin: 2px 0 16px;
            font-size: 15px;
            font-weight: 700;
        }

        .gallery-footer-column a {
            display: block;
            width: fit-content;
            min-height: 30px;
            color: #dedede;
            font-size: 12px;
            text-decoration: none;
        }

        .gallery-footer-column a:hover {
            color: #f5b400;
        }

        .gallery-footer-contact a {
            display: flex;
            min-height: 38px;
            align-items: center;
            gap: 10px;
            overflow-wrap: anywhere;
        }

        .gallery-footer-contact img {
            width: 20px;
            height: 22px;
            flex: 0 0 22px;
            object-fit: contain;
        }

        .gallery-copyright {
            margin: 42px 0 0;
            color: #cccccc;
            font-size: 10px;
            text-align: center;
        }

        @media (max-width: 900px) {
            .gallery-hero {
                min-height: 284px;
            }

            .gallery-slide {
                aspect-ratio: 2.5 / 1;
            }
        }

        @media (max-width: 720px) {
            .gallery-hero {
                min-height: 330px;
            }

            .gallery-slide {
                aspect-ratio: 2 / 1;
            }

            .gallery-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
            }

            .gallery-footer-grid {
                grid-template-columns: 1.5fr 1fr 1fr;
            }

            .gallery-footer-brand {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 640px) {
            .gallery-container {
                width: min(90%, 520px);
            }

            .gallery-hero {
                min-height: 270px;
                background-position: 55% center;
            }

            .gallery-header-inner {
                min-height: 74px;
            }

            .gallery-brand {
                font-size: 20px;
            }

            .gallery-menu-toggle {
                display: inline-flex;
            }

            .gallery-nav {
                position: absolute;
                top: 100%;
                right: 5%;
                left: 5%;
                display: none;
                align-items: stretch;
                gap: 0;
                padding: 8px 18px;
                border-radius: 10px;
                background: #111111;
                box-shadow: 0 10px 24px rgba(0, 0, 0, 0.25);
            }

            .gallery-header.is-open .gallery-nav {
                display: flex;
                flex-direction: column;
            }

            .gallery-nav a {
                display: flex;
                min-height: 46px;
                align-items: center;
                border-bottom: 1px solid rgba(255, 255, 255, 0.14);
                font-size: 12px;
            }

            .gallery-nav a:last-child {
                border-bottom: 0;
            }

            .gallery-hero-content {
                padding-top: 36px;
            }

            .gallery-hero h1 {
                font-size: clamp(28px, 8vw, 36px);
            }

            .gallery-showcase {
                padding-block: 28px 30px;
            }

            .gallery-track {
                border-radius: 10px;
            }

            .gallery-slide {
                aspect-ratio: 1.2 / 1;
            }

            .gallery-arrow {
                width: 46px;
                height: 46px;
            }

            .gallery-arrow--previous {
                left: -12px;
            }

            .gallery-arrow--next {
                right: -12px;
            }

            .gallery-grid-section {
                padding-block: 32px 38px;
            }

            .gallery-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .gallery-photo {
                border-radius: 10px;
            }

            .gallery-footer {
                padding-top: 42px;
            }

            .gallery-footer-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 28px 20px;
            }

            .gallery-footer-brand {
                grid-column: 1 / -1;
            }

            .gallery-footer-column h2 {
                font-size: 14px;
            }

            .gallery-footer-column a {
                min-height: 38px;
                font-size: 12px;
            }

            .gallery-copyright {
                margin-top: 32px;
            }

            .gallery-dialog {
                width: 96vw;
                padding: 56px 10px 10px;
            }

            .gallery-dialog img {
                max-height: calc(92vh - 72px);
            }
        }

        @media (max-width: 360px) {
            .gallery-footer-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .gallery-footer-brand {
                grid-column: auto;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                transition-duration: 0.01ms !important;
            }
        }
    </style>
@endsection

@section('content')
    <main>
        <section class="gallery-hero" aria-labelledby="gallery-title">
            <header class="gallery-header site-header">
                <div class="gallery-container gallery-header-inner">
                    <a class="gallery-brand" href="{{ route('home') }}" aria-label="Tasty Food, kembali ke beranda">TASTY FOOD</a>

                    <button class="gallery-menu-toggle site-menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="gallery-navigation">
                        <span class="site-menu-toggle__line"></span>
                        <span class="site-menu-toggle__line"></span>
                        <span class="site-menu-toggle__line"></span>
                    </button>

                    <nav class="gallery-nav site-nav" id="gallery-navigation" aria-label="Navigasi utama">
                        <a href="{{ route('home') }}">Home</a>
                        <a href="{{ route('tentang') }}">Tentang</a>
                        <a href="{{ route('berita') }}">Berita</a>
                        <a href="{{ route('galeri') }}" aria-current="page">Galeri</a>
                        <a href="{{ route('kontak') }}">Kontak</a>
                    </nav>
                </div>
            </header>

            <div class="gallery-container gallery-hero-content">
                <h1 id="gallery-title">GALERI KAMI</h1>
            </div>
        </section>

        <section class="gallery-showcase" aria-label="Foto pilihan">
            <div class="gallery-container gallery-carousel">
                <div class="gallery-track" id="gallery-track" tabindex="0" aria-label="Carousel foto pilihan. Geser ke samping untuk melihat foto lain.">
                    @forelse ($galleries->take(5) as $gallery)
                        <div class="gallery-slide">
                            <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title ?: 'Foto galeri Tasty Food' }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}" fetchpriority="{{ $loop->first ? 'high' : 'auto' }}" decoding="async">
                        </div>
                    @empty
                        <div class="gallery-slide">
                            <img src="{{ asset('images/optimized/brooke-lark-oaz0raysASk-unsplash.jpg') }}" alt="Salmon dan sayuran tersaji di atas meja oranye" fetchpriority="high" decoding="async">
                        </div>
                        <div class="gallery-slide">
                            <img src="{{ asset('images/optimized/anna-pelzer-IGfIGP5ONV0-unsplash.jpg') }}" alt="Salad segar dengan sayuran berwarna-warni" loading="lazy" decoding="async">
                        </div>
                        <div class="gallery-slide">
                            <img src="{{ asset('images/optimized/eiliv-aceron-ZuIDLSz3XLg-unsplash.jpg') }}" alt="Aneka hidangan Nusantara tersaji di meja" loading="lazy" decoding="async">
                        </div>
                        <div class="gallery-slide">
                            <img src="{{ asset('images/optimized/mariana-medvedeva-iNwCO9ycBlc-unsplash.jpg') }}" alt="Hidangan sayuran segar di atas piring" loading="lazy" decoding="async">
                        </div>
                        <div class="gallery-slide">
                            <img src="{{ asset('images/optimized/jonathan-borba-Gkc_xM3VY34-unsplash.jpg') }}" alt="Koki menyajikan hidangan di dapur" loading="lazy" decoding="async">
                        </div>
                    @endforelse
                </div>

                <button class="gallery-arrow gallery-arrow--previous" type="button" aria-label="Foto sebelumnya">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m9 5 7 7-7 7" />
                    </svg>
                </button>
                <button class="gallery-arrow gallery-arrow--next" type="button" aria-label="Foto berikutnya">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m9 5 7 7-7 7" />
                    </svg>
                </button>
                <p class="gallery-carousel-status" aria-live="polite" aria-atomic="true"></p>
            </div>
        </section>

        <section class="gallery-grid-section" aria-labelledby="gallery-grid-title">
            <div class="gallery-container">
                <h2 class="gallery-visually-hidden" id="gallery-grid-title">Semua foto makanan</h2>
                <div class="gallery-grid">
                    @forelse ($galleries as $gallery)
                        <button class="gallery-photo" type="button" aria-label="Perbesar foto: {{ $gallery->title ?: 'foto galeri' }}" data-lightbox-src="{{ $gallery->image_url }}" data-lightbox-alt="{{ $gallery->title ?: 'Foto galeri Tasty Food' }}">
                            <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title ?: 'Foto galeri Tasty Food' }}" loading="lazy" decoding="async">
                        </button>
                    @empty
                    <button class="gallery-photo" type="button" aria-label="Perbesar foto: hidangan dengan aneka lauk" data-lightbox-src="{{ asset('images/optimized/anh-nguyen-kcA-c3f_3FE-unsplash.jpg') }}" data-lightbox-alt="Hidangan dengan aneka lauk dan sayuran">
                        <img src="{{ asset('images/optimized/anh-nguyen-kcA-c3f_3FE-unsplash.jpg') }}" alt="Hidangan dengan aneka lauk dan sayuran" loading="lazy" decoding="async">
                    </button>
                    <button class="gallery-photo" type="button" aria-label="Perbesar foto: salad sayuran segar" data-lightbox-src="{{ asset('images/optimized/anna-pelzer-IGfIGP5ONV0-unsplash.jpg') }}" data-lightbox-alt="Salad sayuran segar berwarna-warni">
                        <img src="{{ asset('images/optimized/anna-pelzer-IGfIGP5ONV0-unsplash.jpg') }}" alt="Salad sayuran segar berwarna-warni" loading="lazy" decoding="async">
                    </button>
                    <button class="gallery-photo" type="button" aria-label="Perbesar foto: hidangan di atas meja" data-lightbox-src="{{ asset('images/optimized/brooke-lark-1Rm9GLHV0UA-unsplash.jpg') }}" data-lightbox-alt="Hidangan segar di atas meja">
                        <img src="{{ asset('images/optimized/brooke-lark-1Rm9GLHV0UA-unsplash.jpg') }}" alt="Hidangan segar di atas meja" loading="lazy" decoding="async">
                    </button>
                    <button class="gallery-photo" type="button" aria-label="Perbesar foto: semangkuk buah segar" data-lightbox-src="{{ asset('images/optimized/brooke-lark-nBtmglfY0HU-unsplash.jpg') }}" data-lightbox-alt="Semangkuk hidangan dengan bahan segar">
                        <img src="{{ asset('images/optimized/brooke-lark-nBtmglfY0HU-unsplash.jpg') }}" alt="Semangkuk hidangan dengan bahan segar" loading="lazy" decoding="async">
                    </button>
                    <button class="gallery-photo" type="button" aria-label="Perbesar foto: salad dengan bunga dan sayuran" data-lightbox-src="{{ asset('images/optimized/brooke-lark-oaz0raysASk-unsplash.jpg') }}" data-lightbox-alt="Salad dan sayuran tersaji di atas meja oranye">
                        <img src="{{ asset('images/optimized/brooke-lark-oaz0raysASk-unsplash.jpg') }}" alt="Salad dan sayuran tersaji di atas meja oranye" loading="lazy" decoding="async">
                    </button>
                    <button class="gallery-photo" type="button" aria-label="Perbesar foto: aneka hidangan Nusantara" data-lightbox-src="{{ asset('images/optimized/eiliv-aceron-ZuIDLSz3XLg-unsplash.jpg') }}" data-lightbox-alt="Aneka hidangan tersaji di atas meja">
                        <img src="{{ asset('images/optimized/eiliv-aceron-ZuIDLSz3XLg-unsplash.jpg') }}" alt="Aneka hidangan tersaji di atas meja" loading="lazy" decoding="async">
                    </button>
                    <button class="gallery-photo" type="button" aria-label="Perbesar foto: sarapan buah segar" data-lightbox-src="{{ asset('images/optimized/ella-olsson-mmnKI8kMxpc-unsplash.jpg') }}" data-lightbox-alt="Semangkuk sarapan dengan buah segar">
                        <img src="{{ asset('images/optimized/ella-olsson-mmnKI8kMxpc-unsplash.jpg') }}" alt="Semangkuk sarapan dengan buah segar" loading="lazy" decoding="async">
                    </button>
                    <button class="gallery-photo" type="button" aria-label="Perbesar foto: sup dengan udang" data-lightbox-src="{{ asset('images/optimized/fathul-abrar-T-qI_MI2EMA-unsplash.jpg') }}" data-lightbox-alt="Sup dengan udang dan pelengkap">
                        <img src="{{ asset('images/optimized/fathul-abrar-T-qI_MI2EMA-unsplash.jpg') }}" alt="Sup dengan udang dan pelengkap" loading="lazy" decoding="async">
                    </button>
                    <button class="gallery-photo" type="button" aria-label="Perbesar foto: makanan tersaji untuk dibagikan" data-lightbox-src="{{ asset('images/optimized/luisa-brimble-HvXEbkcXjSk-unsplash.jpg') }}" data-lightbox-alt="Berbagai makanan tersaji di atas meja">
                        <img src="{{ asset('images/optimized/luisa-brimble-HvXEbkcXjSk-unsplash.jpg') }}" alt="Berbagai makanan tersaji di atas meja" loading="lazy" decoding="async">
                    </button>
                    <button class="gallery-photo" type="button" aria-label="Perbesar foto: koki menyiapkan makanan" data-lightbox-src="{{ asset('images/optimized/jonathan-borba-Gkc_xM3VY34-unsplash.jpg') }}" data-lightbox-alt="Koki menyiapkan makanan di dapur">
                        <img src="{{ asset('images/optimized/jonathan-borba-Gkc_xM3VY34-unsplash.jpg') }}" alt="Koki menyiapkan makanan di dapur" loading="lazy" decoding="async">
                    </button>
                    <button class="gallery-photo" type="button" aria-label="Perbesar foto: bahan makanan di atas talenan" data-lightbox-src="{{ asset('images/optimized/michele-blackwell-rAyCBQTH7ws-unsplash.jpg') }}" data-lightbox-alt="Bahan makanan segar di atas talenan">
                        <img src="{{ asset('images/optimized/michele-blackwell-rAyCBQTH7ws-unsplash.jpg') }}" alt="Bahan makanan segar di atas talenan" loading="lazy" decoding="async">
                    </button>
                    <button class="gallery-photo" type="button" aria-label="Perbesar foto: pancake dengan buah beri" data-lightbox-src="{{ asset('images/optimized/monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}" data-lightbox-alt="Pancake dengan buah beri dan irisan jeruk">
                        <img src="{{ asset('images/optimized/monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}" alt="Pancake dengan buah beri dan irisan jeruk" loading="lazy" decoding="async">
                    </button>
                    @endforelse
                </div>
                @if ($galleries->hasPages())
                    <div class="mt-6">{{ $galleries->links() }}</div>
                @endif
            </div>
        </section>

        <dialog class="gallery-dialog" aria-labelledby="gallery-dialog-title">
            <h2 class="gallery-dialog-title" id="gallery-dialog-title">Foto galeri</h2>
            <button class="gallery-dialog-close" type="button" aria-label="Tutup foto">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
            <img src="{{ asset('images/optimized/anh-nguyen-kcA-c3f_3FE-unsplash.jpg') }}" alt="Hidangan dengan aneka lauk dan sayuran" decoding="async">
        </dialog>

        <footer class="gallery-footer">
            <div class="gallery-container">
                <div class="gallery-footer-grid">
                    <div class="gallery-footer-brand">
                        <a class="gallery-footer-title" href="{{ route('home') }}">Tasty Food</a>
                        <p class="gallery-footer-description">Inspirasi makanan dan informasi kuliner untuk menemani hari Anda.</p>
                        <div class="gallery-socials" aria-label="Media sosial">
                            <a href="#" aria-label="Facebook Tasty Food"><img src="{{ asset('images/001-facebook@2x.png') }}" alt=""></a>
                            <a href="#" aria-label="Twitter Tasty Food"><img src="{{ asset('images/002-twitter@2x.png') }}" alt=""></a>
                        </div>
                    </div>

                    <div class="gallery-footer-column">
                        <h2>Tautan</h2>
                        <a href="{{ route('berita') }}">Berita</a>
                        <a href="{{ route('galeri') }}">Galeri</a>
                        <a href="{{ route('tentang') }}">Tentang kami</a>
                    </div>

                    <div class="gallery-footer-column">
                        <h2>Informasi</h2>
                        <a href="{{ route('tentang') }}">Tentang kami</a>
                        <a href="{{ route('kontak') }}">Kontak kami</a>
                    </div>

                    <div class="gallery-footer-column gallery-footer-contact">
                        <h2>Kontak</h2>
                        <a href="mailto:tastyfood@gmail.com"><img src="{{ asset('images/ic_markunread_24px@2x.png') }}" alt=""><span>tastyfood@gmail.com</span></a>
                        <a href="tel:+6281234567890"><img src="{{ asset('images/ic_call_24px@2x.png') }}" alt=""><span>+62 812 3456 7890</span></a>
                        <a href="https://maps.google.com/?q=Bandung,+Jawa+Barat"><img src="{{ asset('images/ic_place_24px@2x.png') }}" alt=""><span>Kota Bandung, Jawa Barat</span></a>
                    </div>
                </div>
                <p class="gallery-copyright">Copyright ©{{ date('Y') }} Tasty Food. All rights reserved.</p>
            </div>
        </footer>
    </main>

    <script>
        const galleryTrack = document.querySelector('.gallery-track');
        const gallerySlides = Array.from(galleryTrack.querySelectorAll('.gallery-slide'));
        const galleryStatus = document.querySelector('.gallery-carousel-status');
        let currentSlide = 0;
        let announcementTimer;

        const showSlide = (index) => {
            currentSlide = (index + gallerySlides.length) % gallerySlides.length;
            galleryTrack.scrollTo({
                left: currentSlide * galleryTrack.clientWidth,
                behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'
            });
            galleryStatus.textContent = `Foto ${currentSlide + 1} dari ${gallerySlides.length}: ${gallerySlides[currentSlide].querySelector('img').alt}`;
        };

        document.querySelector('.gallery-arrow--previous').addEventListener('click', () => {
            showSlide(currentSlide - 1);
        });

        document.querySelector('.gallery-arrow--next').addEventListener('click', () => {
            showSlide(currentSlide + 1);
        });

        galleryTrack.addEventListener('scroll', () => {
            window.clearTimeout(announcementTimer);
            announcementTimer = window.setTimeout(() => {
                currentSlide = Math.round(galleryTrack.scrollLeft / galleryTrack.clientWidth);
                galleryStatus.textContent = `Foto ${currentSlide + 1} dari ${gallerySlides.length}: ${gallerySlides[currentSlide].querySelector('img').alt}`;
            }, 120);
        }, { passive: true });

        window.addEventListener('resize', () => {
            galleryTrack.scrollTo({ left: currentSlide * galleryTrack.clientWidth, behavior: 'auto' });
        });

        const galleryDialog = document.querySelector('.gallery-dialog');
        const galleryDialogImage = galleryDialog.querySelector('img');

        document.querySelectorAll('.gallery-photo').forEach((photo) => {
            photo.addEventListener('click', () => {
                galleryDialogImage.src = photo.dataset.lightboxSrc;
                galleryDialogImage.alt = photo.dataset.lightboxAlt;
                galleryDialog.showModal();
            });
        });

        document.querySelector('.gallery-dialog-close').addEventListener('click', () => {
            galleryDialog.close();
        });

        galleryDialog.addEventListener('click', (event) => {
            if (event.target === galleryDialog) {
                galleryDialog.close();
            }
        });

    </script>
@endsection