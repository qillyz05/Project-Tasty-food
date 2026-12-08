@extends('app')

@section('title', 'Berita Kami | Tasty Food')

@section('body_class', 'news-page')

@section('page_styles')
    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body.news-page {
            margin: 0;
            color: #111111;
            background: #ffffff;
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .news-page a {
            color: inherit;
        }

        .news-page a:focus-visible,
        .news-page button:focus-visible,
        .news-page summary:focus-visible {
            outline: 3px solid #e9a000;
            outline-offset: 4px;
        }

        .news-container {
            width: min(86%, 1200px);
            margin-inline: auto;
        }

        .news-hero {
            position: relative;
            display: flex;
            min-height: 380px;
            align-items: flex-end;
            color: #ffffff;
            background:
                linear-gradient(90deg, rgba(0, 0, 0, 0.58), rgba(0, 0, 0, 0.08)),
                linear-gradient(0deg, rgba(0, 0, 0, 0.3), transparent 65%),
                url('{{ asset("images/optimized/monika-grabkowska-P1aohbiT-EY-unsplash.jpg") }}') center 53% / cover no-repeat;
        }

        .news-header {
            position: absolute;
            z-index: 2;
            top: 0;
            left: 0;
            width: 100%;
        }

        .news-header-inner {
            display: flex;
            min-height: 90px;
            align-items: center;
            justify-content: space-between;
        }

        .news-brand {
            color: #ffffff;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
            text-decoration: none;
        }

        .news-nav {
            display: flex;
            align-items: center;
            gap: clamp(18px, 3vw, 36px);
        }

        .news-nav a {
            color: #ffffff;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.04em;
            text-decoration: none;
            text-transform: uppercase;
            transition: color 160ms ease;
        }

        .news-nav a:hover,
        .news-nav a[aria-current="page"] {
            color: #f5b400;
        }

        .news-menu-toggle {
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

        .news-menu-toggle svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-width: 2;
        }

        .news-hero-content {
            padding-block: 0 94px;
        }

        .news-hero h1 {
            margin: 0;
            font-size: clamp(30px, 4vw, 42px);
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.1;
        }

        .news-featured {
            padding-block: 54px;
            background: #f4f4f4;
        }

        .news-featured-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 0.94fr);
            align-items: center;
            gap: clamp(24px, 3vw, 38px);
        }

        .news-featured-image {
            display: block;
            width: 100%;
            height: 390px;
            border-radius: 12px;
            object-fit: cover;
            object-position: center 52%;
        }

        .news-featured-copy h2 {
            max-width: 560px;
            margin: 0 0 16px;
            font-size: clamp(22px, 2.4vw, 28px);
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.22;
        }

        .news-featured-copy p {
            margin: 0 0 16px;
            color: #343434;
            font-size: 13px;
            line-height: 1.75;
        }

        .news-more {
            margin-top: 8px;
        }

        .news-more summary {
            display: inline-flex;
            min-height: 46px;
            align-items: center;
            justify-content: center;
            padding: 0 28px;
            color: #ffffff;
            background: #050505;
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
            list-style: none;
            text-align: center;
            text-transform: uppercase;
            transition: background-color 160ms ease;
        }

        .news-more summary::-webkit-details-marker {
            display: none;
        }

        .news-more summary:hover {
            background: #e9a000;
        }

        .news-more[open] summary {
            background: #333333;
        }

        .news-more-extra {
            margin-top: 12px !important;
        }

        .news-latest {
            padding-block: 42px 54px;
        }

        .news-latest h2 {
            margin: 0 0 28px;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .news-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            overflow: hidden;
            border-radius: 11px;
            background: #ffffff;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
        }

        .news-card img {
            display: block;
            width: 100%;
            aspect-ratio: 1.55 / 1;
            object-fit: cover;
        }

        .news-card-content {
            display: flex;
            flex: 1;
            flex-direction: column;
            padding: 14px 14px 10px;
        }

        .news-card h3 {
            margin: 0 0 8px;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.3;
        }

        .news-card p {
            margin: 0;
            color: #343434;
            font-size: 12px;
            line-height: 1.55;
        }

        .news-card-footer {
            display: flex;
            min-height: 44px;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: auto;
            padding-top: 8px;
        }

        .news-card-footer .news-more {
            margin: 0;
        }

        .news-card-footer .news-more summary {
            min-height: 40px;
            padding: 0;
            color: #c98200;
            background: transparent;
            font-size: 11px;
            font-weight: 500;
            text-align: left;
            text-transform: none;
        }

        .news-card-footer .news-more summary:hover {
            color: #8d5b00;
            text-decoration: underline;
        }

        .news-card-footer .news-more[open] summary {
            color: #8d5b00;
        }

        .news-card-extra {
            padding-top: 8px !important;
        }

        .news-dots {
            flex: 0 0 auto;
            color: #999999;
            font-size: 13px;
            letter-spacing: 1px;
        }

        .news-footer {
            padding: 58px 0 22px;
            color: #ffffff;
            background: #111111;
        }

        .news-footer-grid {
            display: grid;
            grid-template-columns: 2fr 0.8fr 0.8fr 1.25fr;
            gap: clamp(22px, 4vw, 48px);
        }

        .news-footer-title {
            display: inline-block;
            margin-bottom: 14px;
            color: #ffffff;
            font-size: 22px;
            font-weight: 800;
            text-decoration: none;
        }

        .news-footer-description {
            max-width: 340px;
            margin: 0;
            color: #dedede;
            font-size: 12px;
            line-height: 1.8;
        }

        .news-socials {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .news-socials a {
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
        }

        .news-socials img {
            display: block;
            width: 36px;
            height: 36px;
            object-fit: contain;
        }

        .news-footer-column h2 {
            margin: 2px 0 16px;
            font-size: 15px;
            font-weight: 700;
        }

        .news-footer-column a {
            display: block;
            width: fit-content;
            margin: 0 0 10px;
            color: #dedede;
            font-size: 12px;
            text-decoration: none;
        }

        .news-footer-column a:hover {
            color: #f5b400;
        }

        .news-footer-contact a {
            display: flex;
            min-height: 32px;
            align-items: center;
            gap: 10px;
            overflow-wrap: anywhere;
        }

        .news-footer-contact img {
            width: 20px;
            height: 22px;
            flex: 0 0 22px;
            object-fit: contain;
        }

        .news-copyright {
            margin: 42px 0 0;
            color: #cccccc;
            font-size: 10px;
            text-align: center;
        }

        @media (max-width: 900px) {
            .news-hero {
                min-height: 330px;
            }

            .news-featured-image {
                height: 330px;
            }

            .news-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }

            .news-footer-grid {
                grid-template-columns: 1.5fr 1fr 1fr;
            }

            .news-footer-brand {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 640px) {
            .news-container {
                width: min(90%, 520px);
            }

            .news-hero {
                min-height: 270px;
                background-position: 55% center;
            }

            .news-header-inner {
                min-height: 74px;
            }

            .news-brand {
                font-size: 20px;
            }

            .news-menu-toggle {
                display: inline-flex;
            }

            .news-nav {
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

            .news-header.is-open .news-nav {
                display: flex;
                flex-direction: column;
            }

            .news-nav a {
                display: flex;
                min-height: 46px;
                align-items: center;
                border-bottom: 1px solid rgba(255, 255, 255, 0.14);
                font-size: 12px;
            }

            .news-nav a:last-child {
                border-bottom: 0;
            }

            .news-hero-content {
                padding-block: 0 46px;
            }

            .news-hero h1 {
                font-size: clamp(28px, 8vw, 36px);
            }

            .news-featured {
                padding-block: 30px;
            }

            .news-featured-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 22px;
            }

            .news-featured-image {
                height: auto;
                aspect-ratio: 1.08 / 1;
            }

            .news-featured-copy h2 {
                margin-bottom: 12px;
                font-size: 23px;
            }

            .news-featured-copy p {
                font-size: 14px;
            }

            .news-latest {
                padding-block: 34px 40px;
            }

            .news-latest h2 {
                margin-bottom: 20px;
                font-size: 22px;
            }

            .news-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }

            .news-card img {
                aspect-ratio: 1.6 / 1;
            }

            .news-card-content {
                padding: 14px 16px 10px;
            }

            .news-card h3 {
                font-size: 17px;
            }

            .news-card p {
                font-size: 14px;
            }

            .news-footer {
                padding-top: 42px;
            }

            .news-footer-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 28px 20px;
            }

            .news-footer-brand {
                grid-column: 1 / -1;
            }

            .news-footer-column h2 {
                font-size: 14px;
            }

            .news-footer-column a {
                min-height: 36px;
                margin-bottom: 4px;
                font-size: 12px;
            }

            .news-copyright {
                margin-top: 32px;
            }
        }

        @media (max-width: 360px) {
            .news-footer-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .news-footer-brand {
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
        <section class="news-hero" aria-labelledby="news-title">
            <header class="news-header site-header">
                <div class="news-container news-header-inner">
                    <a class="news-brand" href="{{ route('home') }}" aria-label="Tasty Food, kembali ke beranda">TASTY FOOD</a>

                    <button class="news-menu-toggle site-menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="news-navigation">
                        <span class="site-menu-toggle__line"></span>
                        <span class="site-menu-toggle__line"></span>
                        <span class="site-menu-toggle__line"></span>
                    </button>

                    <nav class="news-nav site-nav" id="news-navigation" aria-label="Navigasi utama">
                        <a href="{{ route('home') }}">Home</a>
                        <a href="{{ route('tentang') }}">Tentang</a>
                        <a href="{{ route('berita') }}" aria-current="page">Berita</a>
                        <a href="{{ route('galeri') }}">Galeri</a>
                        <a href="{{ route('kontak') }}">Kontak</a>
                    </nav>
                </div>
            </header>

            <div class="news-container news-hero-content">
                <h1 id="news-title">BERITA KAMI</h1>
            </div>
        </section>

        <section class="news-featured" aria-labelledby="featured-title">
            <div class="news-container news-featured-grid">
                @if ($mainNews)
                    <img class="news-featured-image" src="{{ $mainNews->image_url }}" alt="{{ $mainNews->title }}" fetchpriority="high">
                    <div class="news-featured-copy">
                        <h2 id="featured-title">{{ $mainNews->title }}</h2>
                        <p>{{ $mainNews->content }}</p>
                    </div>
                @else
                    <img
                        class="news-featured-image"
                        src="{{ asset('images/optimized/eiliv-aceron-ZuIDLSz3XLg-unsplash.jpg') }}"
                        alt="Salad segar tersaji di atas piring hitam"
                        width="1400"
                        height="2100"
                        fetchpriority="high"
                        decoding="async">

                    <div class="news-featured-copy">
                        <h2 id="featured-title">APA SAJA MAKANAN KHAS NUSANTARA?</h2>
                        <p>Ragam kuliner Nusantara hadir dengan bahan, rasa, dan cara penyajian yang beragam. Setiap hidangan membawa inspirasi untuk mengenal lebih dekat kekayaan makanan Indonesia.</p>
                        <p>Temukan cerita dan inspirasi seputar makanan yang bisa dinikmati bersama keluarga, serta ide untuk mencoba sajian baru di rumah.</p>
                        <details class="news-more">
                            <summary>Baca selengkapnya</summary>
                            <p class="news-more-extra">Tasty Food mengumpulkan inspirasi dan informasi seputar makanan agar Anda bisa menjelajahi berbagai sajian Nusantara. Kunjungi kembali halaman ini untuk membaca pilihan berita lainnya.</p>
                        </details>
                    </div>
                @endif
            </div>
        </section>

        <section class="news-latest" aria-labelledby="latest-title">
            <div class="news-container">
                <h2 id="latest-title">BERITA LAINNYA</h2>

                <div class="news-grid">
                    @forelse ($newsList as $item)
                        <article class="news-card">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                            <div class="news-card-content">
                                <h3>{{ $item->title }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit($item->content, 150) }}</p>
                                <div class="news-card-footer">
                                    <details class="news-more">
                                        <summary>Baca selengkapnya</summary>
                                        <p class="news-card-extra">{{ $item->content }}</p>
                                    </details>
                                    <span class="news-dots" aria-hidden="true">•••</span>
                                </div>
                            </div>
                        </article>
                    @empty
                    <article class="news-card">
                        <img src="{{ asset('images/optimized/luisa-brimble-HvXEbkcXjSk-unsplash.jpg') }}" alt="Aneka hidangan tersaji untuk dibagikan" loading="lazy" decoding="async">
                        <div class="news-card-content">
                            <h3>INSPIRASI SAJIAN BERSAMA</h3>
                            <p>Ide makanan untuk melengkapi waktu berkumpul dan berbagi cerita bersama orang terdekat.</p>
                            <div class="news-card-footer">
                                <details class="news-more">
                                    <summary>Baca selengkapnya</summary>
                                    <p class="news-card-extra">Jelajahi inspirasi makanan lainnya di halaman Berita Tasty Food.</p>
                                </details>
                                <span class="news-dots" aria-hidden="true">•••</span>
                            </div>
                        </div>
                    </article>

                    <article class="news-card">
                        <img src="{{ asset('images/optimized/jonathan-borba-Gkc_xM3VY34-unsplash.jpg') }}" alt="Koki menyiapkan hidangan di dapur" loading="lazy" decoding="async">
                        <div class="news-card-content">
                            <h3>DI BALIK DAPUR</h3>
                            <p>Melihat proses menyiapkan dan menyajikan makanan dengan penuh perhatian.</p>
                            <div class="news-card-footer">
                                <details class="news-more">
                                    <summary>Baca selengkapnya</summary>
                                    <p class="news-card-extra">Jelajahi inspirasi makanan lainnya di halaman Berita Tasty Food.</p>
                                </details>
                                <span class="news-dots" aria-hidden="true">•••</span>
                            </div>
                        </div>
                    </article>

                    <article class="news-card">
                        <img src="{{ asset('images/optimized/michele-blackwell-rAyCBQTH7ws-unsplash.jpg') }}" alt="Bahan makanan segar disiapkan di atas talenan" loading="lazy" decoding="async">
                        <div class="news-card-content">
                            <h3>BAHAN SEGAR PILIHAN</h3>
                            <p>Kenali aneka bahan yang memberi warna dan tekstur pada hidangan sehari-hari.</p>
                            <div class="news-card-footer">
                                <details class="news-more">
                                    <summary>Baca selengkapnya</summary>
                                    <p class="news-card-extra">Jelajahi inspirasi makanan lainnya di halaman Berita Tasty Food.</p>
                                </details>
                                <span class="news-dots" aria-hidden="true">•••</span>
                            </div>
                        </div>
                    </article>

                    <article class="news-card">
                        <img src="{{ asset('images/optimized/sebastian-coman-photography-eBmyH7oO5wY-unsplash.jpg') }}" alt="Berbagai makanan tersusun di atas meja" loading="lazy" decoding="async">
                        <div class="news-card-content">
                            <h3>RAGAM PILIHAN MENU</h3>
                            <p>Temukan inspirasi menu dengan sajian yang beragam untuk menemani hari Anda.</p>
                            <div class="news-card-footer">
                                <details class="news-more">
                                    <summary>Baca selengkapnya</summary>
                                    <p class="news-card-extra">Jelajahi inspirasi makanan lainnya di halaman Berita Tasty Food.</p>
                                </details>
                                <span class="news-dots" aria-hidden="true">•••</span>
                            </div>
                        </div>
                    </article>

                    <article class="news-card">
                        <img src="{{ asset('images/optimized/anna-pelzer-IGfIGP5ONV0-unsplash.jpg') }}" alt="Salad dengan sayuran dan bahan berwarna-warni" loading="lazy" decoding="async">
                        <div class="news-card-content">
                            <h3>WARNA DI ATAS PIRING</h3>
                            <p>Inspirasi memadukan aneka bahan untuk sajian yang terlihat menarik.</p>
                            <div class="news-card-footer">
                                <details class="news-more">
                                    <summary>Baca selengkapnya</summary>
                                    <p class="news-card-extra">Jelajahi inspirasi makanan lainnya di halaman Berita Tasty Food.</p>
                                </details>
                                <span class="news-dots" aria-hidden="true">•••</span>
                            </div>
                        </div>
                    </article>

                    <article class="news-card">
                        <img src="{{ asset('images/optimized/ella-olsson-mmnKI8kMxpc-unsplash.jpg') }}" alt="Semangkuk hidangan dengan bahan segar" loading="lazy" decoding="async">
                        <div class="news-card-content">
                            <h3>IDE MENU HARI INI</h3>
                            <p>Temukan inspirasi sederhana untuk memilih sajian di tengah kesibukan.</p>
                            <div class="news-card-footer">
                                <details class="news-more">
                                    <summary>Baca selengkapnya</summary>
                                    <p class="news-card-extra">Jelajahi inspirasi makanan lainnya di halaman Berita Tasty Food.</p>
                                </details>
                                <span class="news-dots" aria-hidden="true">•••</span>
                            </div>
                        </div>
                    </article>

                    <article class="news-card">
                        <img src="{{ asset('images/optimized/anh-nguyen-kcA-c3f_3FE-unsplash.jpg') }}" alt="Hidangan disajikan dengan aneka lauk" loading="lazy" decoding="async">
                        <div class="news-card-content">
                            <h3>SAJIAN PENUH WARNA</h3>
                            <p>Ragam bentuk dan warna makanan yang mengundang selera untuk dinikmati.</p>
                            <div class="news-card-footer">
                                <details class="news-more">
                                    <summary>Baca selengkapnya</summary>
                                    <p class="news-card-extra">Jelajahi inspirasi makanan lainnya di halaman Berita Tasty Food.</p>
                                </details>
                                <span class="news-dots" aria-hidden="true">•••</span>
                            </div>
                        </div>
                    </article>

                    <article class="news-card">
                        <img src="{{ asset('images/optimized/brooke-lark-1Rm9GLHV0UA-unsplash.jpg') }}" alt="Hidangan sehat dengan sayuran segar" loading="lazy" decoding="async">
                        <div class="news-card-content">
                            <h3>INSPIRASI MAKANAN SEGAR</h3>
                            <p>Pilihan sajian segar untuk menemani berbagai momen di rumah.</p>
                            <div class="news-card-footer">
                                <details class="news-more">
                                    <summary>Baca selengkapnya</summary>
                                    <p class="news-card-extra">Jelajahi inspirasi makanan lainnya di halaman Berita Tasty Food.</p>
                                </details>
                                <span class="news-dots" aria-hidden="true">•••</span>
                            </div>
                        </div>
                    </article>
                    @endforelse
                </div>
                @if ($newsList->hasPages())
                    <div class="mt-8">{{ $newsList->links() }}</div>
                @endif
            </div>
        </section>

        <footer class="news-footer">
            <div class="news-container">
                <div class="news-footer-grid">
                    <div class="news-footer-brand">
                        <a class="news-footer-title" href="{{ route('home') }}">Tasty Food</a>
                        <p class="news-footer-description">Inspirasi makanan dan informasi kuliner untuk menemani hari Anda.</p>
                        <div class="news-socials" aria-label="Media sosial">
                            <a href="#" aria-label="Facebook Tasty Food"><img src="{{ asset('images/001-facebook@2x.png') }}" alt=""></a>
                            <a href="#" aria-label="Twitter Tasty Food"><img src="{{ asset('images/002-twitter@2x.png') }}" alt=""></a>
                        </div>
                    </div>

                    <div class="news-footer-column">
                        <h2>Tautan</h2>
                        <a href="{{ route('berita') }}">Berita</a>
                        <a href="{{ route('galeri') }}">Galeri</a>
                        <a href="{{ route('tentang') }}">Tentang kami</a>
                    </div>

                    <div class="news-footer-column">
                        <h2>Informasi</h2>
                        <a href="{{ route('tentang') }}">Tentang kami</a>
                        <a href="{{ route('kontak') }}">Kontak kami</a>
                    </div>

                    <div class="news-footer-column news-footer-contact">
                        <h2>Kontak</h2>
                        <a href="mailto:tastyfood@gmail.com"><img src="{{ asset('images/ic_markunread_24px@2x.png') }}" alt=""><span>tastyfood@gmail.com</span></a>
                        <a href="tel:+6281234567890"><img src="{{ asset('images/ic_call_24px@2x.png') }}" alt=""><span>+62 812 3456 7890</span></a>
                        <a href="https://maps.google.com/?q=Bandung,+Jawa+Barat"><img src="{{ asset('images/ic_place_24px@2x.png') }}" alt=""><span>Kota Bandung, Jawa Barat</span></a>
                    </div>
                </div>
                <p class="news-copyright">Copyright ©{{ date('Y') }} Tasty Food. All rights reserved.</p>
            </div>
        </footer>
    </main>

@endsection
