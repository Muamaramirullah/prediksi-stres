<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pilihan Kuis | TenangKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0f766e;
            --primary-dark: #094d47;
            --primary-deep: #032624;
            --primary-soft: #d9f2ee;
            --accent: #14b8a6;
            --mint: #5eead4;

            --bg-base: #d4e3e4;
            --surface: rgba(255, 255, 255, 0.92);
            --border: rgba(15, 118, 110, 0.16);

            --ink: #0b2229;
            --muted: #4b646c;
            --muted-light: #718890;

            --shadow-sm: 0 8px 22px rgba(6, 46, 44, 0.06);
            --shadow-lg: 0 22px 46px rgba(6, 46, 44, 0.14);
            --shadow-glow: 0 22px 48px rgba(3, 38, 36, 0.24);
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--ink);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            background-color: var(--bg-base);
            background-image:
                radial-gradient(circle at 10% 8%, rgba(13, 148, 136, 0.24) 0%, transparent 42%),
                radial-gradient(circle at 90% 12%, rgba(2, 132, 199, 0.18) 0%, transparent 45%),
                radial-gradient(circle at 82% 88%, rgba(15, 118, 110, 0.22) 0%, transparent 48%),
                radial-gradient(circle at 18% 85%, rgba(124, 58, 237, 0.09) 0%, transparent 42%),
                linear-gradient(145deg, #dce9ea 0%, #cddfe1 50%, #d7e5e8 100%);
            background-attachment: fixed;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image: radial-gradient(rgba(15, 118, 110, 0.14) 1px, transparent 1px);
            background-size: 28px 28px;
            pointer-events: none;
            z-index: 0;
        }

        /* Ambient Orbs */
        .bg-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(70px);
            opacity: 0.45;
            pointer-events: none;
            z-index: 0;
            animation: orbFloat 14s ease-in-out infinite alternate;
        }
        .bg-orb.one {
            width: 340px;
            height: 340px;
            background: #5eead4;
            top: -80px;
            right: -60px;
        }
        .bg-orb.two {
            width: 300px;
            height: 300px;
            background: #93c5fd;
            bottom: -70px;
            left: -60px;
            animation-delay: -6s;
        }

        @keyframes orbFloat {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-25px, 25px) scale(1.08); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes iconPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.06); }
        }

        .animate-in {
            animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .content {
            position: relative;
            z-index: 1;
            max-width: 1180px;
            margin: 0 auto;
            padding: 36px 24px 60px;
        }

        /* TOP NAVIGATION BAR */
        .top-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .nav-right-group {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nav-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid var(--border);
            color: var(--primary-dark);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 700;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(6, 46, 44, 0.05);
            cursor: pointer;
            transition: all 0.22s ease;
        }

        .nav-pill:hover {
            background: #ffffff;
            color: var(--primary);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(6, 46, 44, 0.10);
        }

        .nav-pill i { transition: transform 0.22s ease; }
        .nav-pill.back:hover i { transform: translateX(-3px); }
        .nav-pill.history:hover i { transform: rotate(-15deg); }

        /* HERO BANNER HEADER */
        .hero-header {
            position: relative;
            overflow: hidden;
            padding: 40px 44px;
            border-radius: 26px;
            color: #ffffff;
            margin-bottom: 24px;
            border: 1px solid rgba(94, 234, 212, 0.26);
            background:
                radial-gradient(circle at 88% 18%, rgba(45, 212, 191, 0.35), transparent 40%),
                radial-gradient(circle at 96% 92%, rgba(245, 158, 11, 0.16), transparent 42%),
                linear-gradient(125deg, #032624 0%, #084742 54%, #0f766e 100%);
            box-shadow: var(--shadow-glow);
        }

        .hero-header::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.12) 1px, transparent 1px);
            background-size: 22px 22px;
            pointer-events: none;
        }

        .hero-inner {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 30px;
            background: rgba(3, 38, 36, 0.55);
            border: 1px solid rgba(94, 234, 212, 0.35);
            color: #99f6e4;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            backdrop-filter: blur(6px);
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #2dd4bf;
            box-shadow: 0 0 10px #2dd4bf;
        }

        .main-title {
            font-size: clamp(26px, 3.2vw, 36px);
            font-weight: 800;
            margin: 14px 0 10px;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        .main-desc {
            color: rgba(236, 253, 245, 0.86);
            max-width: 640px;
            line-height: 1.75;
            font-size: 14.5px;
            margin: 0 0 20px;
        }

        .hero-highlights {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .highlight-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 13px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #ecfdf5;
            font-size: 12px;
            font-weight: 600;
            backdrop-filter: blur(6px);
        }

        .hero-visual {
            width: 152px;
            height: 152px;
            flex-shrink: 0;
            border-radius: 30px;
            display: grid;
            place-items: center;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.18), rgba(20, 184, 166, 0.12));
            border: 1px solid rgba(94, 234, 212, 0.30);
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.2), inset 0 1px 1px rgba(255, 255, 255, 0.35);
            animation: iconPulse 4s ease-in-out infinite;
        }

        .hero-visual i {
            font-size: 62px;
            color: #99f6e4;
        }

        /* BARU: ALUR PENGERJAAN SINGKAT (3 LANGKAH) */
        .steps-strip {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }

        .step-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid var(--border);
            backdrop-filter: blur(10px);
        }

        .step-num {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #0f766e, #14b8a6);
            color: #ffffff;
            font-size: 13px;
            font-weight: 800;
        }

        .step-text strong {
            display: block;
            font-size: 13px;
            font-weight: 800;
            color: #06292d;
            line-height: 1.25;
        }

        .step-text span {
            font-size: 11.8px;
            color: var(--muted);
        }

        /* BARU: FILTER & SEARCH TOOLBAR */
        .filter-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 24px;
            padding: 14px 18px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid var(--border);
            backdrop-filter: blur(12px);
            box-shadow: var(--shadow-sm);
        }

        .filter-tabs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .filter-tab {
            padding: 8px 15px;
            border-radius: 11px;
            border: 1px solid transparent;
            background: transparent;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .filter-tab:hover {
            color: var(--primary-dark);
            background: rgba(15, 118, 110, 0.08);
        }

        .filter-tab.active {
            background: linear-gradient(135deg, #0f766e, #0d9488);
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(15, 118, 110, 0.24);
        }

        .search-box {
            position: relative;
            min-width: 250px;
            flex: 0 1 290px;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted-light);
            font-size: 14px;
            pointer-events: none;
        }

        .search-input {
            width: 100%;
            height: 40px;
            padding: 0 14px 0 38px;
            border-radius: 11px;
            border: 1px solid rgba(15, 118, 110, 0.22);
            background: #ffffff;
            color: var(--ink);
            font-size: 13px;
            font-weight: 600;
            outline: none;
            transition: all 0.2s ease;
        }

        .search-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.18);
        }

        /* QUIZ GRID & CARDS */
        .quiz-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        .quiz-card {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 30px 28px 26px;
            min-height: 375px;
            backdrop-filter: blur(14px);
            box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255, 255, 255, 0.9);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                        box-shadow 0.3s ease,
                        border-color 0.3s ease,
                        background 0.3s ease;
        }

        .quiz-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0f766e, #2dd4bf);
            transition: height 0.25s ease;
        }
        .quiz-card.card-purple::before { background: linear-gradient(90deg, #6d28d9, #a78bfa); }
        .quiz-card.card-blue::before { background: linear-gradient(90deg, #1d4ed8, #60a5fa); }

        .quiz-card:hover {
            transform: translateY(-8px);
            background: #ffffff;
            border-color: rgba(15, 118, 110, 0.35);
            box-shadow: var(--shadow-lg);
        }
        .quiz-card.card-purple:hover { border-color: rgba(109, 40, 217, 0.35); }
        .quiz-card.card-blue:hover { border-color: rgba(29, 78, 216, 0.35); }

        .card-header-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .quiz-icon {
            width: 62px;
            height: 62px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 18px;
            font-size: 28px;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .quiz-card:hover .quiz-icon {
            transform: scale(1.08) rotate(-4deg);
        }

        .icon-teal {
            color: #0d665a;
            background: linear-gradient(135deg, #d9f2ee, #b8ebe3);
            box-shadow: 0 8px 18px rgba(15, 118, 110, 0.14);
        }
        .icon-purple {
            color: #6d28d9;
            background: linear-gradient(135deg, #ede9fe, #ddd6fe);
            box-shadow: 0 8px 18px rgba(109, 40, 217, 0.14);
        }
        .icon-blue {
            color: #1d4ed8;
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            box-shadow: 0 8px 18px rgba(29, 78, 216, 0.14);
        }

        .category-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            background: #e6f5f3;
            color: #0f766e;
        }
        .card-purple .category-badge { background: #f3e8ff; color: #6d28d9; }
        .card-blue .category-badge { background: #eff6ff; color: #1d4ed8; }

        .quiz-card h3 {
            font-size: 21px;
            font-weight: 800;
            color: #06292d;
            margin: 0 0 10px;
            line-height: 1.3;
            letter-spacing: -0.01em;
        }

        .quiz-card p {
            flex: 1;
            color: var(--muted);
            line-height: 1.7;
            font-size: 13.8px;
            margin: 0;
        }

        .meta-pills {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin: 20px 0 22px;
            padding-top: 16px;
            border-top: 1px dashed rgba(15, 118, 110, 0.18);
        }

        .meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 9px;
            background: #f1f6f7;
            color: var(--ink);
            font-size: 12.2px;
            font-weight: 600;
        }
        .meta-pill i { color: var(--primary); }
        .card-purple .meta-pill i { color: #6d28d9; }
        .card-blue .meta-pill i { color: #1d4ed8; }

        /* Tombol Mulai dengan Shimmer Effect */
        .btn-start {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 13px 18px;
            border-radius: 13px;
            text-decoration: none;
            background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(15, 118, 110, 0.24);
            transition: all 0.25s ease;
        }

        .btn-start::after {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.28), transparent);
            transform: skewX(-20deg);
            transition: left 0.55s ease;
        }

        .quiz-card:hover .btn-start::after {
            left: 140%;
        }

        .card-purple .btn-start {
            background: linear-gradient(135deg, #6d28d9 0%, #7c3aed 100%);
            box-shadow: 0 8px 20px rgba(109, 40, 217, 0.24);
        }

        .card-blue .btn-start {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
            box-shadow: 0 8px 20px rgba(29, 78, 216, 0.24);
        }

        .btn-start i { transition: transform 0.25s ease; }

        .btn-start:hover {
            color: #ffffff;
            filter: brightness(0.95);
            box-shadow: 0 12px 26px rgba(6, 46, 44, 0.28);
        }

        .btn-start:hover i { transform: translateX(4px); }

        /* Empty Search State */
        .empty-search {
            display: none;
            text-align: center;
            padding: 44px 20px;
            border-radius: 22px;
            background: var(--surface);
            border: 1px dashed rgba(15, 118, 110, 0.3);
        }

        /* INFO BOX & FOOTER */
        .info-box {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-top: 34px;
            padding: 20px 24px;
            border-radius: 16px;
            color: #063734;
            background: rgba(235, 250, 247, 0.88);
            border: 1px solid rgba(15, 118, 110, 0.22);
            border-left: 4px solid var(--primary);
            backdrop-filter: blur(10px);
            line-height: 1.7;
            font-size: 13.5px;
        }

        .info-box i {
            font-size: 20px;
            color: var(--primary);
            margin-top: 2px;
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 12.5px;
            font-weight: 500;
            margin-top: 34px;
            padding-top: 20px;
            border-top: 1px solid rgba(15, 118, 110, 0.16);
        }

        /* MODAL PANDUAN SKALA */
        .scale-modal {
            position: fixed;
            inset: 0;
            z-index: 200;
            display: none;
            place-items: center;
            padding: 20px;
            background: rgba(3, 30, 32, 0.62);
            backdrop-filter: blur(6px);
        }
        .scale-modal.open { display: grid; }
        .scale-box {
            width: 100%;
            max-width: 460px;
            padding: 28px;
            border-radius: 24px;
            background: #ffffff;
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.25);
            animation: fadeUp 0.28s ease both;
        }
        .scale-list {
            display: grid;
            gap: 8px;
            margin: 16px 0 20px;
        }
        .scale-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 12px;
            background: #f2f8f8;
            font-size: 13px;
            font-weight: 600;
        }
        .scale-score {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            background: var(--primary);
            color: #fff;
            font-weight: 800;
            font-size: 12.5px;
        }

        @media (max-width: 960px) {
            .quiz-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .steps-strip { grid-template-columns: 1fr; }
            .hero-visual { display: none; }
        }

        @media (max-width: 640px) {
            .content { padding: 24px 16px 42px; }
            .hero-header { padding: 28px 24px; border-radius: 20px; }
            .quiz-grid { grid-template-columns: 1fr; }
            .main-title { font-size: 26px; }
            .search-box { width: 100%; flex: 1 1 100%; }
        }
    </style>
</head>

<body>

<div class="bg-orb one"></div>
<div class="bg-orb two"></div>

<main class="content">

    {{-- TOP NAVIGATION --}}
    <div class="top-nav animate-in">
        <a href="{{ route('dashboard') }}" class="nav-pill back">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Dashboard
        </a>

        <div class="nav-right-group">
            <button type="button" class="nav-pill" id="openScaleModal">
                <i class="bi bi-question-circle"></i>
                Panduan Skala
            </button>

            @if(\Illuminate\Support\Facades\Route::has('kuis.riwayat'))
                <a href="{{ route('kuis.riwayat') }}" class="nav-pill history">
                    <i class="bi bi-clock-history"></i>
                    Riwayat Kuis
                </a>
            @endif
        </div>
    </div>

    {{-- HERO HEADER --}}
    <section class="hero-header animate-in" style="animation-delay: 0.05s;">
        <div class="hero-inner">
            <div>
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    TenangKu · Pemeriksaan Mandiri
                </div>

                <h1 class="main-title">Pilih Kuis yang Ingin Kamu Ikuti</h1>

                <p class="main-desc">
                    Pilih salah satu dari instrumen kuis psikologi berikut untuk mengenali
                    tekanan akademik, keseimbangan emosional, serta pola tidur dan kelelahan kamu secara terukur.
                </p>

                <div class="hero-highlights">
                    <span class="highlight-badge">
                        <i class="bi bi-shield-check"></i> Privasi Terjaga
                    </span>
                    <span class="highlight-badge">
                        <i class="bi bi-lightning-charge"></i> Hasil Instan & Terstruktur
                    </span>
                    <span class="highlight-badge">
                        <i class="bi bi-journal-medical"></i> Berbasis Skala Psikometri
                    </span>
                </div>
            </div>

            <div class="hero-visual" aria-hidden="true">
                <i class="bi bi-clipboard2-pulse"></i>
            </div>
        </div>
    </section>

    {{-- ALUR PENGERJAAN SINGKAT --}}
    <section class="steps-strip animate-in" style="animation-delay: 0.10s;">
        <div class="step-item">
            <div class="step-num">1</div>
            <div class="step-text">
                <strong>Pilih Instrumen Kuis</strong>
                <span>Sesuaikan dengan kondisi yang ingin dievaluasi</span>
            </div>
        </div>
        <div class="step-item">
            <div class="step-num">2</div>
            <div class="step-text">
                <strong>Jawab Secara Jujur</strong>
                <span>Berdasarkan perasaanmu dalam 1–2 minggu terakhir</span>
            </div>
        </div>
        <div class="step-item">
            <div class="step-num">3</div>
            <div class="step-text">
                <strong>Terima Skor & Saran</strong>
                <span>Lihat kategori tingkat stres dan rekomendasi praktis</span>
            </div>
        </div>
    </section>

    {{-- FILTER KATEGORI & PENCARIAN --}}
    @php
        $kategoriUnik = collect($kuis)->pluck('kategori')->unique()->values();
    @endphp
    <div class="filter-toolbar animate-in" style="animation-delay: 0.14s;">
        <div class="filter-tabs" id="quizCategoryTabs">
            <button type="button" class="filter-tab active" data-category="all">Semua Kuis ({{ count($kuis) }})</button>
            @foreach($kategoriUnik as $kat)
                <button type="button" class="filter-tab" data-category="{{ mb_strtolower($kat) }}">{{ $kat }}</button>
            @endforeach
        </div>

        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="quizSearchInput" class="search-input" placeholder="Cari judul atau topik kuis...">
        </div>
    </div>

    {{-- DAFTAR PILIHAN KUIS --}}
    <section class="quiz-grid" id="quizGrid">

        @foreach ($kuis as $jenis => $item)
            @php
                $delay = 0.16 + ($loop->index * 0.07);
                $warna = $item['warna'] ?? 'teal';
                $katLower = mb_strtolower($item['kategori']);
                $searchText = mb_strtolower($item['judul'] . ' ' . $item['kategori'] . ' ' . $item['deskripsi']);
            @endphp

            <article class="quiz-card card-{{ $warna }} animate-in"
                     style="animation-delay: {{ $delay }}s;"
                     data-category="{{ $katLower }}"
                     data-search="{{ $searchText }}">

                <div class="card-header-row">
                    <div class="quiz-icon icon-{{ $warna }}">
                        <i class="bi {{ $item['icon'] }}"></i>
                    </div>

                    <span class="category-badge">
                        {{ $item['kategori'] }}
                    </span>
                </div>

                <h3>{{ $item['judul'] }}</h3>

                <p>{{ $item['deskripsi'] }}</p>

                <div class="meta-pills">
                    <span class="meta-pill">
                        <i class="bi bi-list-check"></i>
                        {{ count($item['pertanyaan']) }} Pertanyaan
                    </span>
                    <span class="meta-pill">
                        <i class="bi bi-clock"></i>
                        {{ $item['durasi'] }}
                    </span>
                </div>

                <a href="{{ route('kuis.detail', ['jenis' => $jenis]) }}"
                   class="btn-start">
                    <span>Mulai Kuis</span>
                    <i class="bi bi-arrow-right"></i>
                </a>

            </article>

        @endforeach

    </section>

    {{-- EMPTY STATE JIKA PENCARIAN TIDAK DITEMUKAN --}}
    <div class="empty-search" id="emptySearchBox">
        <i class="bi bi-search" style="font-size:32px; color:var(--primary);"></i>
        <h4 style="margin:12px 0 6px; font-weight:800;">Kuis Tidak Ditemukan</h4>
        <p style="color:var(--muted); font-size:13.5px; margin-bottom:16px;">Coba gunakan kata kunci lain atau tampilkan semua kategori kuis.</p>
        <button type="button" class="nav-pill" id="resetQuizFilterBtn">Tampilkan Semua Kuis</button>
    </div>

    {{-- INFORMASI & DISCLAIMER --}}
    <div class="info-box animate-in" style="animation-delay: 0.36s;">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong>Catatan & Informasi Penting:</strong>
            Kuis ini dirancang sebagai sarana refleksi diri dan pemantauan awal kondisi mental mahasiswa,
            bukan merupakan alat diagnosis medis atau klinis. Jawablah setiap pertanyaan dengan jujur sesuai kondisi yang kamu rasakan akhir-akhir ini.
        </div>
    </div>

    <div class="footer animate-in" style="animation-delay: 0.42s;">
        © {{ date('Y') }} TenangKu · Sistem Prediksi & Pemantauan Tingkat Stres Mahasiswa
    </div>

</main>

{{-- MODAL PANDUAN SKALA PENGISIAN --}}
<div class="scale-modal" id="scaleModal" role="dialog" aria-modal="true" aria-labelledby="scaleModalTitle">
    <div class="scale-box">
        <span class="category-badge">Panduan Pengisian</span>
        <h3 id="scaleModalTitle" style="margin:12px 0 6px; font-size:19px; font-weight:800; color:#06292d;">Cara Menjawab Kuis Psikologi</h3>
        <p style="margin:0; font-size:13px; color:var(--muted); line-height:1.6;">
            Pilih angka yang paling menggambarkan seberapa sering kamu mengalami pernyataan pada soal dalam <strong>1–2 minggu terakhir</strong>:
        </p>

        <div class="scale-list">
            <div class="scale-item"><span class="scale-score">0</span> Tidak Pernah</div>
            <div class="scale-item"><span class="scale-score">1</span> Hampir Tidak Pernah / Jarang</div>
            <div class="scale-item"><span class="scale-score">2</span> Kadang-kadang</div>
            <div class="scale-item"><span class="scale-score">3</span> Cukup Sering</div>
            <div class="scale-item"><span class="scale-score">4</span> Sangat Sering</div>
        </div>

        <button type="button" class="btn-start" id="closeScaleModal">Mengerti, Tutup Panduan</button>
    </div>
</div>

<script>
(function () {
    // 1. Filter Kategori & Pencarian Kuis
    const tabs = document.querySelectorAll('.filter-tab');
    const searchInput = document.getElementById('quizSearchInput');
    const cards = document.querySelectorAll('.quiz-card');
    const emptyBox = document.getElementById('emptySearchBox');
    const resetBtn = document.getElementById('resetQuizFilterBtn');
    let activeCategory = 'all';

    function filterCards() {
        const keyword = (searchInput?.value || '').trim().toLowerCase();
        let visible = 0;

        cards.forEach(card => {
            const cat = card.getAttribute('data-category') || '';
            const text = card.getAttribute('data-search') || '';
            const matchCat = activeCategory === 'all' || cat === activeCategory;
            const matchText = !keyword || text.includes(keyword);

            const show = matchCat && matchText;
            card.style.display = show ? 'flex' : 'none';
            if (show) visible++;
        });

        if (emptyBox) {
            emptyBox.style.display = visible === 0 ? 'block' : 'none';
        }
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            activeCategory = tab.getAttribute('data-category') || 'all';
            filterCards();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', filterCards);
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            activeCategory = 'all';
            if (searchInput) searchInput.value = '';
            tabs.forEach(t => t.classList.toggle('active', t.getAttribute('data-category') === 'all'));
            filterCards();
        });
    }

    // 2. Modal Panduan Skala
    const scaleModal = document.getElementById('scaleModal');
    const openScaleBtn = document.getElementById('openScaleModal');
    const closeScaleBtn = document.getElementById('closeScaleModal');

    if (openScaleBtn && scaleModal && closeScaleBtn) {
        openScaleBtn.addEventListener('click', () => scaleModal.classList.add('open'));
        closeScaleBtn.addEventListener('click', () => scaleModal.classList.remove('open'));
        scaleModal.addEventListener('click', (e) => {
            if (e.target === scaleModal) scaleModal.classList.remove('open');
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') scaleModal.classList.remove('open');
        });
    }
})();
</script>

</body>
</html>