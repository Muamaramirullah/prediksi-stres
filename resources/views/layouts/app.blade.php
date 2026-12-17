```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'TenangKu - Prediksi Stres Mahasiswa')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --primary: #0f5c6e;
            --primary-dark: #0a4756;
            --primary-light: #e8f4f6;
            --background: #f8f9fc;
            --text: #14272e;
            --nav-link: #3f5560;
            --muted: #72788b;
            --border: #ececf4;
            --white: #ffffff;
            --success: #16866b;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            background: var(--background);
            line-height: 1.6;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        button,
        a {
            -webkit-tap-highlight-color: transparent;
        }

        /* ===== NAVBAR ===== */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: var(--white);
            border-top: 4px solid var(--primary);
            border-bottom: 1px solid var(--border);
        }

        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            max-width: 1240px;
            margin: 0 auto;
            padding: 14px 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            flex-shrink: 0;
            gap: 12px;
            color: var(--text);
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand-icon {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: var(--primary);
            color: var(--white);
        }

        .brand-icon svg {
            width: 23px;
            height: 23px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 22px;
            min-width: 0;
        }

        .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            font-size: 13px;
            font-weight: 600;
            color: var(--nav-link);
        }

        .nav-links a {
            position: relative;
            padding: 8px 0;
            transition: color .2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--primary);
        }

        .nav-links a.active::after {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            height: 2px;
            background: var(--primary);
            border-radius: 5px;
            content: "";
        }

        .nav-actions {
            display: flex;
            align-items: center;
            flex-shrink: 0;
            gap: 10px;
        }

        /* ===== BUTTONS ===== */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 17px;
            border: 1px solid transparent;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            cursor: pointer;
            transition: background .2s, color .2s, border-color .2s;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            color: var(--white);
        }

        .btn-outline {
            background: var(--white);
            border-color: var(--border);
            color: var(--text);
        }

        .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-light {
            background: var(--white);
            color: var(--primary);
        }

        .btn-light:hover {
            background: var(--primary-light);
        }

        .btn-danger {
            background: #fff0f0;
            color: #c03939;
            border-color: #ffe0e0;
        }

        .btn-danger:hover {
            background: #ffe1e1;
        }

        /* ===== PAGE CONTENT ===== */

        .page-content {
            min-height: 70vh;
        }

        .container {
            width: min(1160px, 92%);
            margin: 0 auto;
        }

        .page-container {
            width: min(1160px, 92%);
            margin: 0 auto;
            padding-top: 36px;
            padding-bottom: 36px;
        }

        .page-heading {
            margin-bottom: 24px;
        }

        .page-heading h1 {
            margin: 0 0 8px;
            font-size: clamp(24px, 3vw, 32px);
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        /* ===== GENERAL COMPONENTS ===== */

        .card {
            padding: 24px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(20, 39, 46, .025);
        }

        .card-title {
            margin: 0 0 8px;
            font-size: 17px;
            font-weight: 800;
        }

        .muted {
            color: var(--muted);
        }

        .text-primary {
            color: var(--primary);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 700;
        }

        .form-control {
            display: block;
            width: 100%;
            padding: 12px 14px;
            background: #fff;
            border: 1px solid #dfe3eb;
            border-radius: 10px;
            color: var(--text);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 92, 110, .10);
        }

        .alert {
            margin-bottom: 20px;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 14px;
        }

        .alert-success {
            color: #116149;
            background: #e9f8f1;
            border: 1px solid #ccefe0;
        }

        .alert-error {
            color: #a52b2b;
            background: #fff0f0;
            border: 1px solid #ffdada;
        }

        /* ===== FOOTER ===== */

        .site-footer {
            margin-top: 50px;
            padding: 32px 5%;
            background: var(--white);
            border-top: 1px solid var(--border);
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 22px;
            max-width: 1160px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 13px;
        }

        .footer-brand {
            margin: 0 0 5px;
            color: var(--primary);
            font-size: 17px;
            font-weight: 800;
        }

        .footer-description {
            margin: 0 0 7px;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        /* ===== RESPONSIVE ===== */

        .mobile-menu-button {
            display: none;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--primary);
            font-size: 22px;
            cursor: pointer;
        }

        @media (max-width: 1080px) {
            .navbar-inner {
                flex-wrap: wrap;
            }

            .nav-right {
                width: 100%;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 12px;
            }

            .nav-links {
                gap: 16px;
            }
        }

        @media (max-width: 680px) {
            .navbar-inner {
                padding: 12px 5%;
            }

            .navbar-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
            }

            .mobile-menu-button {
                display: inline-flex;
            }

            .nav-right {
                display: none;
                align-items: stretch;
                flex-direction: column;
                width: 100%;
                padding-top: 12px;
            }

            .nav-right.is-open {
                display: flex;
            }

            .nav-links {
                align-items: stretch;
                flex-direction: column;
                gap: 4px;
            }

            .nav-links a {
                padding: 10px 8px;
            }

            .nav-links a.active::after {
                display: none;
            }

            .nav-actions {
                align-items: stretch;
                flex-direction: column;
                width: 100%;
            }

            .nav-actions .btn {
                width: 100%;
            }

            .page-container {
                padding-top: 24px;
                padding-bottom: 24px;
            }

            .card {
                padding: 18px;
            }

            .footer-inner {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        /* CSS khusus halaman yang menggunakan layout ini */
        @yield('styles')
    </style>
</head>

<body>

    {{-- ===== NAVBAR ===== --}}
    <nav class="navbar">
        <div class="navbar-inner">

            <div class="navbar-top">
                <a href="{{ \Illuminate\Support\Facades\Route::has('beranda') ? route('beranda') : url('/') }}"
                   class="brand">
                    <span class="brand-icon">
                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M7.5 12.5c1.2-2.2 2.3-2.2 3.5 0s2.3 2.2 3.5 0 2-1.8 2.5-.8"></path>
                        </svg>
                    </span>
                    <span>TenangKu</span>
                </a>

                <button type="button"
                        class="mobile-menu-button"
                        id="mobileMenuButton"
                        aria-label="Buka menu navigasi"
                        aria-expanded="false"
                        aria-controls="navRight">
                    ☰
                </button>
            </div>

            <div class="nav-right" id="navRight">

                {{-- Menu navigasi --}}
                <div class="nav-links">

                    @if (\Illuminate\Support\Facades\Route::has('beranda'))
                        <a href="{{ route('beranda') }}"
                           class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
                            Beranda
                        </a>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has('cara-kerja'))
                        <a href="{{ route('cara-kerja') }}"
                           class="{{ request()->routeIs('cara-kerja') ? 'active' : '' }}">
                            Cara Kerja
                        </a>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has('faktor'))
                        <a href="{{ route('faktor') }}"
                           class="{{ request()->routeIs('faktor') ? 'active' : '' }}">
                            Faktor Analisis
                        </a>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has('privasi'))
                        <a href="{{ route('privasi') }}"
                           class="{{ request()->routeIs('privasi') ? 'active' : '' }}">
                            Privasi
                        </a>
                    @endif

                    @auth
                        @if (\Illuminate\Support\Facades\Route::has('dashboard'))
                            <a href="{{ route('dashboard') }}"
                               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                Dashboard
                            </a>
                        @endif

                        @if (\Illuminate\Support\Facades\Route::has('prediksi.riwayat'))
                            <a href="{{ route('prediksi.riwayat') }}"
                               class="{{ request()->routeIs('prediksi.riwayat') ? 'active' : '' }}">
                                Riwayat
                            </a>
                        @endif

                        <a href="{{ url('/kuis') }}"
                           class="{{ request()->is('kuis*') ? 'active' : '' }}">
                            Kuis Psikologi
                        </a>
                    @endauth

                </div>

                {{-- Tombol akun --}}
                <div class="nav-actions">

                    @auth
                        @if (\Illuminate\Support\Facades\Route::has('profile.edit'))
                            <a href="{{ route('profile.edit') }}"
                               class="btn btn-outline">
                                Profil
                            </a>
                        @endif

                        @if (\Illuminate\Support\Facades\Route::has('logout'))
                            <form method="POST"
                                  action="{{ route('logout') }}"
                                  style="margin: 0;">
                                @csrf

                                <button type="submit" class="btn btn-outline">
                                    Keluar
                                </button>
                            </form>
                        @endif
                    @else
                        @if (\Illuminate\Support\Facades\Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-outline">
                                Login
                            </a>
                        @endif

                        @if (\Illuminate\Support\Facades\Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-outline">
                                Daftar
                            </a>
                        @endif
                    @endauth

                    {{-- Tombol prediksi --}}
                    @if (\Illuminate\Support\Facades\Route::has('prediksi.create'))
                        <a href="{{ route('prediksi.create') }}"
                           class="btn btn-primary">
                            Mulai Prediksi
                        </a>
                    @elseif (\Illuminate\Support\Facades\Route::has('prediksi.index'))
                        <a href="{{ route('prediksi.index') }}"
                           class="btn btn-primary">
                            Mulai Prediksi
                        </a>
                    @elseif (\Illuminate\Support\Facades\Route::has('beranda'))
                        <a href="{{ route('beranda') }}"
                           class="btn btn-primary">
                            Mulai Prediksi
                        </a>
                    @else
                        <a href="{{ url('/') }}" class="btn btn-primary">
                            Mulai Prediksi
                        </a>
                    @endif

                </div>
            </div>
        </div>
    </nav>

    {{-- ===== KONTEN HALAMAN ===== --}}
    <main class="page-content">

        <div class="container" style="padding-top: 18px;">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Periksa kembali data yang kamu masukkan.</strong>
                    <ul style="margin: 8px 0 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        @yield('content')

    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="site-footer">
        <div class="footer-inner">

            <div>
                <div class="footer-brand">TenangKu</div>

                <p class="footer-description">
                    Kenali stres, pahami diri, dan jaga kesehatan mental.
                </p>

                <span>
                    &copy; {{ date('Y') }} TenangKu.
                    Semua hak dilindungi.
                </span>
            </div>

            <div class="footer-links">
                @if (\Illuminate\Support\Facades\Route::has('beranda'))
                    <a href="{{ route('beranda') }}">Beranda</a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('cara-kerja'))
                    <a href="{{ route('cara-kerja') }}">Cara Kerja</a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('privasi'))
                    <a href="{{ route('privasi') }}">Privasi</a>
                @endif
            </div>

        </div>
    </footer>

    {{-- ===== JAVASCRIPT ===== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const menuButton = document.getElementById('mobileMenuButton');
            const navRight = document.getElementById('navRight');

            if (menuButton && navRight) {
                menuButton.addEventListener('click', function () {
                    const isOpen = navRight.classList.toggle('is-open');

                    menuButton.setAttribute(
                        'aria-expanded',
                        isOpen ? 'true' : 'false'
                    );

                    menuButton.innerHTML = isOpen ? '&times;' : '&#9776;';
                });
            }
        });
    </script>

    @yield('scripts')

</body>
</html>
```