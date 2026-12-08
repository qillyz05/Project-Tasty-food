@extends('app')

@section('title', 'Kontak Kami | Tasty Food')

@section('body_class', 'contact-body')

@section('page_styles')
    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body.contact-body {
            margin: 0;
            color: #111111;
            background: #ffffff;
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .contact-container {
            width: min(86%, 1200px);
            margin: 0 auto;
        }

        .contact-hero {
            position: relative;
            display: flex;
            min-height: 380px;
            align-items: flex-end;
            padding: 0 0 68px;
            color: #ffffff;
            background:
                linear-gradient(90deg, rgba(0, 0, 0, .62), rgba(0, 0, 0, .12)),
                linear-gradient(rgba(0, 0, 0, .16), rgba(0, 0, 0, .16)),
                url('{{ asset("images/optimized/monika-grabkowska-P1aohbiT-EY-unsplash.jpg") }}') center 48% / cover no-repeat;
        }

        .contact-header {
            position: fixed;
            z-index: 1000;
            top: 0;
            left: 0;
            width: 100%;
            padding: 17px 0;
            background: rgba(15, 20, 23, .9);
            box-shadow: 0 2px 12px rgba(0, 0, 0, .16);
        }

        .contact-header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .contact-brand {
            color: #ffffff;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.5px;
            text-decoration: none;
        }

        .contact-nav {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .contact-nav a {
            color: #ffffff;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: .5px;
            text-decoration: none;
            text-transform: uppercase;
            transition: color .2s ease;
        }

        .contact-nav a:hover,
        .contact-nav a[aria-current="page"] {
            color: #e9a000;
        }

        .contact-menu-toggle {
            display: none;
            width: 44px;
            height: 44px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0;
            border: 0;
            background: transparent;
            color: #ffffff;
            cursor: pointer;
        }

        .contact-menu-toggle span {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .contact-menu-toggle svg {
            width: 23px;
            height: 23px;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-width: 2;
        }

        .contact-hero-content {
            width: min(86%, 1200px);
            margin: 0 auto;
        }

        .contact-hero h1 {
            margin: 0;
            font-size: clamp(32px, 4vw, 44px);
            font-weight: 800;
            letter-spacing: -.03em;
            line-height: 1.15;
        }

        .contact-main {
            padding: 48px 0 76px;
        }

        .contact-form-section h2 {
            margin: 0 0 26px;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -.02em;
        }

        .contact-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .contact-fields {
            display: grid;
            gap: 12px;
        }

        .contact-control {
            width: 100%;
            min-width: 0;
            height: 56px;
            padding: 0 16px;
            border: 1.5px solid #888888;
            border-radius: 10px;
            background: #ffffff;
            color: #111111;
            font: inherit;
            font-size: 14px;
        }

        .contact-control::placeholder {
            color: #656565;
            opacity: 1;
        }

        .contact-control:focus-visible {
            outline: 3px solid rgba(17, 17, 17, .24);
            outline-offset: 2px;
            border-color: #111111;
        }

        .contact-message {
            min-height: 192px;
            height: 100%;
            padding-top: 15px;
            resize: vertical;
        }

        .contact-submit {
            grid-column: 1 / -1;
            min-height: 58px;
            margin-top: 2px;
            border: 0;
            border-radius: 10px;
            background: #050505;
            color: #ffffff;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color .2s ease, transform .2s ease;
        }

        .contact-submit:hover {
            background: #333333;
        }

        .contact-submit:active {
            transform: translateY(1px);
        }

        .contact-status {
            grid-column: 1 / -1;
            margin: 0 0 16px;
            padding: 14px 16px;
            border-radius: 8px;
            color: #333333;
            font-size: 14px;
            scroll-margin-top: 100px;
        }

        .contact-status--success {
            border: 1px solid #b7dfc3;
            background: #edf8f0;
            color: #174d28;
        }

        .contact-status--error {
            border: 1px solid #efb6b6;
            background: #fff1f1;
            color: #762323;
        }

        .contact-details {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 28px;
            margin-top: 92px;
            text-align: center;
        }

        .contact-detail {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .contact-detail-icon {
            display: grid;
            width: 76px;
            height: 76px;
            place-items: center;
            margin-bottom: 14px;
            border-radius: 50%;
            background: #050505;
            color: #ffffff;
        }

        .contact-detail-icon svg {
            width: 25px;
            height: 25px;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 2;
        }

        .contact-detail h3 {
            margin: 0 0 4px;
            font-size: 17px;
            font-weight: 700;
        }

        .contact-detail a,
        .contact-detail p {
            margin: 0;
            color: #333333;
            font-size: 14px;
            text-decoration: none;
        }

        .contact-detail a:hover {
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .contact-map-section {
            padding: 76px 0;
            background: #f4f4f4;
        }

        .contact-map {
            display: block;
            width: 100%;
            aspect-ratio: 16 / 7;
            border: 0;
            border-radius: 8px;
            background: #e5e5e5;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .08);
        }

        .contact-footer {
            padding: 72px 0 24px;
            background: #111111;
            color: #ffffff;
        }

        .contact-footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 38px;
        }

        .contact-footer-title {
            display: inline-block;
            margin-bottom: 15px;
            color: #ffffff;
            font-size: 22px;
            font-weight: 800;
            text-decoration: none;
        }

        .contact-footer-description {
            max-width: 330px;
            margin: 0;
            color: #cccccc;
            font-size: 12px;
            line-height: 1.8;
        }

        .contact-socials {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .contact-socials a {
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
            border-radius: 50%;
        }

        .contact-socials img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .contact-footer-column h2 {
            margin: 2px 0 18px;
            font-size: 15px;
            font-weight: 700;
        }

        .contact-footer-column a {
            display: block;
            margin-bottom: 11px;
            color: #cccccc;
            font-size: 12px;
            text-decoration: none;
        }

        .contact-footer-column a:hover {
            color: #e9a000;
        }

        .contact-footer-info a {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .contact-footer-info img {
            width: 20px;
            height: 22px;
            flex: 0 0 22px;
            object-fit: contain;
        }

        .contact-copyright {
            margin: 48px 0 0;
            padding-top: 22px;
            border-top: 1px solid #303030;
            color: #aaaaaa;
            font-size: 10px;
            text-align: center;
        }

        @media (max-width: 900px) {
            .contact-footer-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 36px;
            }
        }

        @media (max-width: 700px) {
            .contact-container,
            .contact-hero-content {
                width: min(88%, 560px);
            }

            .contact-hero {
                min-height: 300px;
                padding-bottom: 48px;
                background-position: 52% center;
            }

            .contact-header {
                padding: 10px 0;
            }

            .contact-brand {
                font-size: 20px;
            }

            .contact-menu-toggle {
                display: flex;
            }

            .contact-nav {
                position: absolute;
                top: 100%;
                right: 6%;
                display: flex;
                width: min(260px, 88vw);
                align-items: stretch;
                flex-direction: column;
                gap: 0;
                padding: 8px 16px;
                background: #111111;
                box-shadow: 0 10px 18px rgba(0, 0, 0, .24);
                opacity: 0;
                pointer-events: none;
                transform: translateY(-8px);
                transition: opacity .2s ease, transform .2s ease;
                visibility: hidden;
            }

            .contact-header.is-open .contact-nav {
                opacity: 1;
                pointer-events: auto;
                transform: translateY(0);
                visibility: visible;
            }

            .contact-nav a {
                display: flex;
                min-height: 46px;
                align-items: center;
                justify-content: flex-end;
                font-size: 12px;
            }

            .contact-main {
                padding: 40px 0 64px;
            }

            .contact-form-section h2 {
                margin-bottom: 20px;
                font-size: 22px;
            }

            .contact-form {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .contact-fields {
                gap: 10px;
            }

            .contact-control {
                height: 54px;
                font-size: 16px;
            }

            .contact-message {
                min-height: 160px;
            }

            .contact-submit {
                min-height: 54px;
                font-size: 15px;
            }

            .contact-status {
                font-size: 13px;
            }

            .contact-details {
                grid-template-columns: 1fr;
                gap: 36px;
                margin-top: 64px;
            }

            .contact-map-section {
                padding: 44px 0;
            }

            .contact-map {
                aspect-ratio: 4 / 3;
            }

            .contact-footer {
                padding: 56px 0 22px;
            }

            .contact-footer-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .contact-footer-column h2 {
                margin-bottom: 12px;
            }

            .contact-footer-column a {
                min-height: 32px;
                margin-bottom: 4px;
                font-size: 13px;
            }

            .contact-copyright {
                margin-top: 32px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                transition-duration: .01ms !important;
            }
        }
    </style>
@endsection

@section('content')
<main class="contact-page">
    <section class="contact-hero" aria-labelledby="contact-title">
        <header class="contact-header site-header">
            <div class="contact-container contact-header-inner">
                <a class="contact-brand" href="{{ route('home') }}" aria-label="Tasty Food, kembali ke beranda">TASTY FOOD</a>
                <button class="contact-menu-toggle site-menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="contact-navigation">
                    <span class="site-menu-toggle__line"></span>
                    <span class="site-menu-toggle__line"></span>
                    <span class="site-menu-toggle__line"></span>
                </button>
                <nav class="contact-nav site-nav" id="contact-navigation" aria-label="Navigasi utama">
                    <a href="{{ route('home') }}#home">Home</a>
                    <a href="{{ route('tentang') }}">Tentang</a>
                    <a href="{{ route('berita') }}">Berita</a>
                    <a href="{{ route('galeri') }}">Galeri</a>
                    <a href="{{ route('kontak') }}" aria-current="page">Kontak</a>
                </nav>
            </div>
        </header>
        <div class="contact-hero-content">
            <h1 id="contact-title">KONTAK KAMI</h1>
        </div>
    </section>

    <section class="contact-main" aria-labelledby="contact-form-title">
        <div class="contact-container">
            <div class="contact-form-section">
                <h2 id="contact-form-title">KONTAK KAMI</h2>
                @if (session('success'))
                    <p class="contact-status contact-status--success" id="contact-status" tabindex="-1" role="status" aria-live="polite">{{ session('success') }}</p>
                @endif
                @if ($errors->any())
                    <div class="contact-status contact-status--error" id="contact-status" tabindex="-1" role="alert" aria-live="assertive">
                        <p>Pesan belum terkirim. Periksa kembali isian berikut:</p>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form class="contact-form" id="contact-form" action="{{ route('kontak.store') }}" method="POST">
                    @csrf
                    <div class="contact-fields">
                        <label class="sr-only" for="contact-subject">Subject</label>
                        <input class="contact-control" id="contact-subject" name="subject" type="text" placeholder="Subject" value="{{ old('subject') }}" maxlength="255" required>
                        <label class="sr-only" for="contact-name">Nama</label>
                        <input class="contact-control" id="contact-name" name="name" type="text" placeholder="Name" value="{{ old('name') }}" autocomplete="name" maxlength="255" required>
                        <label class="sr-only" for="contact-email">Email</label>
                        <input class="contact-control" id="contact-email" name="email" type="email" placeholder="Email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                    </div>
                    <label class="sr-only" for="contact-message">Pesan</label>
                    <textarea class="contact-control contact-message" id="contact-message" name="message" placeholder="Message" maxlength="10000" required>{{ old('message') }}</textarea>
                    <button class="contact-submit" type="submit">KIRIM</button>
                </form>
            </div>

            <div class="contact-details" aria-label="Informasi kontak">
                <div class="contact-detail">
                    <span class="contact-detail-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M3 5.5h18v13H3zM3.5 6l8.5 6.5L20.5 6" /></svg>
                    </span>
                    <h3>EMAIL</h3>
                    <a href="mailto:tastyfood@gmail.com">tastyfood@gmail.com</a>
                </div>
                <div class="contact-detail">
                    <span class="contact-detail-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M6.5 3.5h3l1.5 4-2 1.5a15 15 0 0 0 6 6l1.5-2 4 1.5v3c0 1.1-.9 2-2 2C10.8 19.5 4.5 13.2 4.5 5.5c0-1.1.9-2 2-2z" /></svg>
                    </span>
                    <h3>PHONE</h3>
                    <a href="tel:+6281234567890">+62 812 3456 7890</a>
                </div>
                <div class="contact-detail">
                    <span class="contact-detail-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0z" /><circle cx="12" cy="10" r="2.2" /></svg>
                    </span>
                    <h3>LOCATION</h3>
                    <a href="https://maps.google.com/?q=Bandung,+Jawa+Barat">Kota Bandung, Jawa Barat</a>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-map-section" aria-label="Peta lokasi Tasty Food di Bandung">
        <div class="contact-container">
            <iframe
                class="contact-map"
                title="Peta Kota Bandung, Jawa Barat"
                src="https://maps.google.com/maps?q=Kota%20Bandung%2C%20Jawa%20Barat&amp;output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen>
            </iframe>
        </div>
    </section>

    <footer class="contact-footer">
        <div class="contact-container">
            <div class="contact-footer-grid">
                <div>
                    <a class="contact-footer-title" href="{{ route('home') }}">Tasty Food</a>
                    <p class="contact-footer-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    <div class="contact-socials" aria-label="Media sosial">
                        <a href="#" aria-label="Facebook Tasty Food"><img src="{{ asset('images/001-facebook@2x.png') }}" alt=""></a>
                        <a href="#" aria-label="Twitter Tasty Food"><img src="{{ asset('images/002-twitter@2x.png') }}" alt=""></a>
                    </div>
                </div>
                <div class="contact-footer-column">
                    <h2>Useful links</h2>
                    <a href="{{ route('berita') }}">Blog</a>
                    <a href="{{ route('home') }}#tentang">Hewan</a>
                    <a href="{{ route('galeri') }}">Galeri</a>
                    <a href="{{ route('home') }}#berita">Testimonial</a>
                </div>
                <div class="contact-footer-column">
                    <h2>Privacy</h2>
                    <a href="#contact-form-title">Karir</a>
                    <a href="{{ route('tentang') }}">Tentang Kami</a>
                    <a href="{{ route('kontak') }}">Kontak Kami</a>
                    <a href="#contact-form-title">Servis</a>
                </div>
                <div class="contact-footer-column contact-footer-info">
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
            <p class="contact-copyright">Copyright ©2026 All rights reserved</p>
        </div>
    </footer>
</main>

@endsection