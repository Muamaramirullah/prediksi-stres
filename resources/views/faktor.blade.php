@extends('layouts.app')

@section('title', 'Faktor Analisis | TenangKu')

@section('styles')
    .faktor-page {
        --f-teal: #0f5c6e;
        --f-teal-dark: #0a4756;
        --f-teal-light: #1a8199;
        --f-dark: #102f33;
        --f-muted: #617982;
        --f-light: #f2f7f6;
        --f-tint: #e4f1f4;
        --f-tint-strong: #dceff0;
        --f-border: #e2ecea;
        color: var(--f-dark);
        overflow-x: hidden;
    }

    .container-custom {
        width: min(1160px, calc(100% - 48px));
        margin: 0 auto;
    }

    /* ===== HERO ===== */
    .faktor-page .page-hero {
        position: relative;
        padding: 72px 0 116px;
        background:
            radial-gradient(circle at 10% 15%, rgba(26, 129, 153, .17), transparent 42%),
            radial-gradient(circle at 92% 85%, rgba(15, 92, 110, .14), transparent 40%),
            linear-gradient(180deg, #f2f7f6 0%, #e4f1f4 100%);
        overflow: hidden;
    }

    .faktor-page .page-hero::before {
        content: "";
        position: absolute;
        top: -100px;
        right: -80px;
        width: 330px;
        height: 330px;
        border: 44px solid rgba(15, 92, 110, .06);
        border-radius: 50%;
    }

    .faktor-page .page-hero::after {
        content: "";
        position: absolute;
        bottom: -120px;
        left: -90px;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: rgba(15, 92, 110, .06);
    }

    .hero-inner {
        position: relative;
        z-index: 1;
    }

    .faktor-page .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 15px;
        margin-bottom: 20px;
        border: 1px solid rgba(15, 92, 110, .15);
        border-radius: 999px;
        background: rgba(255, 255, 255, .8);
        color: var(--f-teal-dark);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .05em;
        backdrop-filter: blur(6px);
    }

    .faktor-page .page-hero h1 {
        max-width: 820px;
        margin: 0 0 16px;
        font-size: clamp(32px, 4.8vw, 54px);
        font-weight: 800;
        line-height: 1.08;
        letter-spacing: -1.9px;
    }

    .faktor-page .page-hero h1 span {
        background: linear-gradient(90deg, var(--f-teal), var(--f-teal-light));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .faktor-page .hero-description {
        max-width: 680px;
        margin: 0;
        color: var(--f-muted);
        font-size: 17px;
        line-height: 1.8;
    }

    .hero-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 28px;
    }

    .hero-chips span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 15px;
        border: 1px solid var(--f-border);
        border-radius: 999px;
        background: #ffffff;
        color: #3f5962;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 4px 14px -8px rgba(15, 92, 110, .25);
    }

    .hero-chips svg {
        width: 16px;
        height: 16px;
        color: var(--f-teal);
    }

    /* ===== STATISTIK (menumpuk di atas hero) ===== */
    .stat-strip {
        position: relative;
        z-index: 2;
        margin-top: -58px;
    }

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 20px 22px;
        border: 1px solid var(--f-border);
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 20px 44px -26px rgba(16, 47, 51, .3);
    }

    .stat-card .s-ic {
        display: grid;
        place-items: center;
        flex: none;
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--f-teal-light), var(--f-teal-dark));
        color: #ffffff;
    }

    .stat-card .s-ic svg {
        width: 22px;
        height: 22px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .stat-card strong {
        display: block;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -.5px;
    }

    .stat-card small {
        display: block;
        margin-top: 3px;
        color: var(--f-muted);
        font-size: 12.5px;
        font-weight: 600;
    }

    /* ===== HUB (daftar + detail) ===== */
    .faktor-hub {
        padding: 64px 0 24px;
        background: #ffffff;
    }

    .hub-head {
        margin-bottom: 32px;
    }

    .hub-head .kicker {
        display: inline-block;
        margin-bottom: 10px;
        color: var(--f-teal);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .hub-head h2 {
        margin: 0 0 10px;
        font-size: clamp(26px, 3.2vw, 36px);
        font-weight: 800;
        letter-spacing: -1px;
    }

    .hub-head p {
        max-width: 660px;
        margin: 0;
        color: var(--f-muted);
        font-size: 16px;
        line-height: 1.75;
    }

    .hub-grid {
        display: grid;
        grid-template-columns: 340px minmax(0, 1fr);
        gap: 28px;
        align-items: start;
    }

    /* daftar faktor (kiri) */
    .factor-list {
        position: sticky;
        top: 84px;
        display: grid;
        gap: 9px;
        max-height: calc(100vh - 108px);
        padding: 4px 6px 4px 2px;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #c3d8dc transparent;
    }

    .factor-tab {
        --ac: #0f5c6e;
        --ac-tint: #e4f1f4;
        position: relative;
        display: grid;
        grid-template-columns: auto 1fr auto;
        align-items: center;
        gap: 14px;
        width: 100%;
        padding: 13px 16px;
        border: 1px solid var(--f-border);
        border-radius: 16px;
        background: #f8faf9;
        color: var(--f-dark);
        font: inherit;
        text-align: left;
        cursor: pointer;
        transition: background .2s, border-color .2s, box-shadow .2s, transform .2s;
    }

    .factor-tab:hover {
        border-color: var(--ac);
        background: #ffffff;
        transform: translateX(2px);
    }

    .factor-tab:focus-visible {
        outline: 3px solid rgba(15, 92, 110, .35);
        outline-offset: 2px;
    }

    .factor-tab.active {
        border-color: var(--ac);
        background: #ffffff;
        box-shadow: 0 12px 28px -14px var(--ac);
    }

    .factor-tab.active::before {
        content: "";
        position: absolute;
        top: 14px;
        bottom: 14px;
        left: -1px;
        width: 4px;
        border-radius: 0 4px 4px 0;
        background: var(--ac);
    }

    .tab-icon {
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: var(--ac-tint);
        color: var(--ac);
        transition: .2s;
    }

    .tab-icon svg {
        width: 22px;
        height: 22px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .factor-tab.active .tab-icon {
        background: var(--ac);
        color: #ffffff;
    }

    .tab-text strong {
        display: block;
        font-size: 14.5px;
        font-weight: 800;
        line-height: 1.3;
    }

    .tab-text small {
        display: block;
        margin-top: 3px;
        color: var(--f-muted);
        font-size: 12.5px;
        line-height: 1.5;
    }

    .tab-num {
        color: #b4c6ca;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .factor-tab.active .tab-num {
        color: var(--ac);
    }

    /* panel detail (kanan) */
    .factor-panel {
        --ac: #0f5c6e;
        --ac-tint: #e4f1f4;
        overflow: hidden;
        border: 1px solid #d5e5e8;
        border-radius: 26px;
        background: #ffffff;
        box-shadow: 0 24px 50px -30px rgba(16, 47, 51, .4);
        animation: panelIn .3s ease;
    }

    .factor-panel[hidden] {
        display: none;
    }

    @keyframes panelIn {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: none; }
    }

    .panel-progress {
        height: 5px;
        background: var(--ac-tint);
    }

    .panel-progress i {
        display: block;
        height: 100%;
        border-radius: 0 5px 5px 0;
        background: var(--ac);
    }

    .panel-top {
        position: relative;
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 32px 36px;
        border-bottom: 1px solid var(--f-border);
        background: linear-gradient(135deg, var(--ac-tint) 0%, #ffffff 85%);
        overflow: hidden;
    }

    .panel-top::after {
        content: "";
        position: absolute;
        top: -60px;
        right: -40px;
        width: 190px;
        height: 190px;
        border-radius: 50%;
        background: var(--ac);
        opacity: .07;
    }

    .panel-icon {
        position: relative;
        z-index: 1;
        flex: none;
        display: grid;
        place-items: center;
        width: 64px;
        height: 64px;
        border-radius: 19px;
        background: var(--ac);
        color: #ffffff;
        box-shadow: 0 14px 24px -12px var(--ac);
    }

    .panel-icon svg {
        width: 31px;
        height: 31px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .panel-heading {
        position: relative;
        z-index: 1;
    }

    .panel-kicker {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        color: var(--ac);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .8px;
        text-transform: uppercase;
    }

    .panel-tag {
        padding: 3px 11px;
        border: 1px solid var(--ac-tint);
        border-radius: 999px;
        background: #ffffff;
        color: var(--ac);
        font-size: 11px;
        letter-spacing: .3px;
        text-transform: none;
    }

    .panel-top h3 {
        margin: 6px 0 0;
        font-size: 29px;
        font-weight: 800;
        letter-spacing: -.7px;
    }

    .panel-body {
        padding: 32px 36px 10px;
    }

    .panel-lead {
        max-width: 740px;
        margin: 0 0 26px;
        color: #3f5962;
        font-size: 16px;
        line-height: 1.9;
    }

    .block-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 15px;
        font-size: 15px;
        font-weight: 800;
    }

    .block-title i {
        display: grid;
        place-items: center;
        width: 28px;
        height: 28px;
        border-radius: 9px;
        background: var(--ac-tint);
        color: var(--ac);
        font-style: normal;
    }

    .block-title svg {
        width: 15px;
        height: 15px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2.2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .assess-box {
        margin-bottom: 18px;
        padding: 24px;
        border: 1px solid var(--f-border);
        border-radius: 20px;
        background: var(--f-light);
    }

    .assess-list {
        display: grid;
        gap: 12px;
        margin: 0;
        padding: 0;
        list-style: none;
        counter-reset: assess;
    }

    .assess-list li {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 13px 15px;
        border-radius: 14px;
        background: #ffffff;
        color: #33484f;
        font-size: 14.5px;
        line-height: 1.6;
        counter-increment: assess;
    }

    .assess-list li::before {
        content: counter(assess);
        flex: none;
        display: grid;
        place-items: center;
        width: 26px;
        height: 26px;
        border-radius: 9px;
        background: var(--ac);
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
    }

    .two-col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .info-box {
        padding: 24px;
        border: 1px solid var(--f-border);
        border-radius: 20px;
    }

    .info-box.warm {
        border-color: #efdca0;
        background: #fdf6dd;
    }

    .info-box.cool {
        border-color: #cfe3e8;
        background: var(--f-tint);
    }

    .info-box ul {
        display: grid;
        gap: 11px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .info-box li {
        position: relative;
        padding-left: 20px;
        color: #3d4f55;
        font-size: 14px;
        line-height: 1.65;
    }

    .info-box li::before {
        content: "";
        position: absolute;
        top: 8px;
        left: 0;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--f-teal);
    }

    .info-box.warm li::before {
        background: #d99a1f;
    }

    .info-box.warm .block-title i {
        background: #f8e7ae;
        color: #8a5a00;
    }

    .info-box.cool .block-title i {
        background: #ffffff;
        color: var(--f-teal);
    }

    .panel-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 22px 36px 28px;
    }

    .panel-foot .count {
        color: var(--f-muted);
        font-size: 13px;
        font-weight: 700;
    }

    .nav-btns {
        display: flex;
        gap: 10px;
    }

    .nav-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 0 20px;
        border: 1px solid var(--f-border);
        border-radius: 12px;
        background: #ffffff;
        color: var(--f-teal-dark);
        font: inherit;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .nav-btn:hover:not([disabled]) {
        border-color: var(--f-teal);
        background: var(--f-tint);
    }

    .nav-btn.primary {
        border-color: var(--f-teal);
        background: var(--f-teal);
        color: #ffffff;
    }

    .nav-btn.primary:hover:not([disabled]) {
        background: var(--f-teal-dark);
    }

    .nav-btn[disabled] {
        opacity: .4;
        cursor: not-allowed;
    }

    .panel-note {
        margin: 0;
        padding: 16px 36px;
        border-top: 1px solid var(--f-border);
        background: #fafcfb;
        color: #5d747b;
        font-size: 12.5px;
        line-height: 1.7;
    }

    /* ===== CATATAN & CTA ===== */
    .faktor-bottom {
        padding: 40px 0 88px;
        background: #ffffff;
    }

    .info-strip {
        display: flex;
        gap: 14px;
        padding: 18px 22px;
        border: 1px solid #ebd28a;
        border-radius: 16px;
        background: #fbefcb;
        color: #5b3a06;
        font-size: 14px;
        line-height: 1.75;
    }

    .info-strip svg {
        flex: none;
        width: 20px;
        height: 20px;
        margin-top: 3px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .bottom-cta {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        margin-top: 28px;
        padding: 42px 44px;
        border-radius: 28px;
        background: linear-gradient(135deg, var(--f-teal) 0%, var(--f-teal-dark) 100%);
        color: #ffffff;
        overflow: hidden;
    }

    .bottom-cta::before {
        content: "";
        position: absolute;
        top: -80px;
        right: -50px;
        width: 250px;
        height: 250px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
    }

    .bottom-cta > * {
        position: relative;
    }

    .bottom-cta h3 {
        margin: 0 0 7px;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -.6px;
    }

    .bottom-cta p {
        margin: 0;
        color: #d4ebef;
        font-size: 15px;
        line-height: 1.7;
    }

    .factor-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 48px;
        padding: 12px 26px;
        border-radius: 13px;
        background: #ffffff;
        color: var(--f-teal-dark);
        font-size: 14px;
        font-weight: 800;
        white-space: nowrap;
        box-shadow: 0 14px 26px -14px rgba(0, 0, 0, .5);
        transition: .2s;
    }

    .factor-btn:hover {
        background: var(--f-tint-strong);
        transform: translateY(-2px);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1000px) {
        .stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 960px) {
        .hub-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .factor-list {
            position: static;
            display: flex;
            gap: 10px;
            max-height: none;
            margin: 0 -24px;
            padding: 4px 24px 10px;
            overflow-x: auto;
            overflow-y: hidden;
            scroll-snap-type: x proximity;
            -webkit-overflow-scrolling: touch;
        }

        .factor-tab {
            flex: none;
            grid-template-columns: auto auto;
            width: auto;
            gap: 10px;
            padding: 10px 16px 10px 10px;
            border-radius: 999px;
            scroll-snap-align: start;
        }

        .factor-tab.active::before {
            display: none;
        }

        .factor-tab:hover {
            transform: none;
        }

        .tab-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
        }

        .tab-icon svg {
            width: 18px;
            height: 18px;
        }

        .tab-text small,
        .tab-num {
            display: none;
        }

        .tab-text strong {
            white-space: nowrap;
        }
    }

    @media (max-width: 700px) {
        .two-col {
            grid-template-columns: 1fr;
        }

        .panel-top,
        .panel-body,
        .panel-foot,
        .panel-note {
            padding-left: 22px;
            padding-right: 22px;
        }

        .panel-top {
            padding-top: 26px;
            padding-bottom: 26px;
        }

        .panel-top h3 {
            font-size: 23px;
        }

        .panel-icon {
            width: 54px;
            height: 54px;
            border-radius: 16px;
        }

        .bottom-cta {
            flex-direction: column;
            align-items: flex-start;
            padding: 30px 24px;
        }
    }

    @media (max-width: 600px) {
        .container-custom {
            width: calc(100% - 32px);
        }

        .factor-list {
            margin: 0 -16px;
            padding: 4px 16px 10px;
        }

        .faktor-page .page-hero {
            padding: 48px 0 108px;
        }

        .stat-grid {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .stat-card {
            flex-direction: column;
            align-items: flex-start;
            padding: 16px;
        }

        .faktor-hub {
            padding-top: 44px;
        }

        .panel-foot {
            flex-direction: column;
            align-items: stretch;
        }

        .panel-foot .count {
            text-align: center;
        }

        .nav-btns .nav-btn {
            flex: 1;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .factor-panel { animation: none; }
        .factor-tab, .factor-btn, .nav-btn { transition: none; }
    }
@endsection

@section('content')

@php
    // Ganti nama route sesuai route di projectmu
    $mulaiPrediksi = Route::has('prediksi.index') ? route('prediksi.index') : '#';
    $halamanLogin = Route::has('login') ? route('login') : '#';

    $faktor = [
        [
            'key' => 'tidur',
            'title' => 'Kualitas tidur',
            'tag' => 'Kebiasaan harian',
            'short' => 'Pola dan kualitas istirahat selama sebulan terakhir.',
            'color' => '#4f5fd1',
            'tint' => '#e8eafb',
            'lead' => 'Durasi, keteraturan, dan kualitas tidur berkaitan dengan konsentrasi, suasana hati, serta kemampuan menghadapi tekanan perkuliahan. Tidur yang terganggu dan rasa tertekan sering saling memengaruhi, sehingga pola tidur penting dilihat bersama konteks lainnya.',
            'assess' => [
                'Seberapa sering kamu sulit tidur atau terbangun di malam hari.',
                'Apakah waktu tidurmu cukup dan teratur.',
                'Seberapa segar kamu saat bangun di pagi hari.',
            ],
            'signs' => [
                'Sulit berkonsentrasi saat kuliah.',
                'Mudah mengantuk di siang hari.',
                'Suasana hati lebih mudah berubah.',
            ],
            'tips' => [
                'Tidur dan bangun di jam yang sama setiap hari.',
                'Kurangi layar ponsel sekitar 30 menit sebelum tidur.',
                'Batasi kafein di sore dan malam hari.',
            ],
            'icon' => '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>',
        ],
        [
            'key' => 'akademik',
            'title' => 'Beban akademik',
            'tag' => 'Perkuliahan',
            'short' => 'Beban studi, kekhawatiran prestasi, dan hubungan dengan dosen.',
            'color' => '#0f5c6e',
            'tint' => '#e4f1f4',
            'lead' => 'Tugas yang menumpuk, jadwal ujian, tuntutan nilai, tenggat waktu, dan kesulitan memahami materi dapat menjadi sumber tekanan selama menjalani perkuliahan. Cara seseorang menyikapi beban tersebut juga berbeda-beda.',
            'assess' => [
                'Seberapa berat beban tugas dan jadwal kuliahmu.',
                'Seberapa besar kekhawatiranmu terhadap nilai dan prestasi.',
                'Seberapa nyaman kamu berkomunikasi dengan dosen.',
            ],
            'signs' => [
                'Menunda tugas karena merasa kewalahan.',
                'Cemas berlebihan menjelang ujian.',
                'Merasa tidak pernah cukup baik.',
            ],
            'tips' => [
                'Pecah tugas besar menjadi langkah-langkah kecil.',
                'Susun prioritas mingguan dengan jadwal yang realistis.',
                'Bertanya ke dosen atau teman saat materi terasa sulit.',
            ],
            'icon' => '<path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2z"/><path d="M4 19V5"/>',
        ],
        [
            'key' => 'keuangan',
            'title' => 'Kondisi keuangan',
            'tag' => 'Ekonomi pribadi',
            'short' => 'Uang saku, biaya kuliah, dan kekhawatiran soal pengeluaran.',
            'color' => '#c07a0a',
            'tint' => '#fbf0d9',
            'lead' => 'Biaya kuliah, uang saku, ongkos hidup, hingga kebutuhan mendadak dapat menjadi beban pikiran bagi mahasiswa. Kekhawatiran soal uang kadang memengaruhi konsentrasi belajar, pola makan, bahkan keputusan untuk ikut kegiatan kampus. Kondisi tiap orang berbeda, dan tidak ada ukuran yang benar atau salah.',
            'assess' => [
                'Seberapa cukup uang saku atau penghasilanmu untuk kebutuhan bulanan.',
                'Seberapa sering kamu khawatir soal biaya kuliah atau pengeluaran.',
                'Apakah kamu bekerja paruh waktu di sela jadwal kuliah.',
            ],
            'signs' => [
                'Sering cemas saat memikirkan pengeluaran.',
                'Mengurangi makan atau melewatkan kegiatan karena biaya.',
                'Sulit fokus kuliah karena memikirkan keuangan.',
            ],
            'tips' => [
                'Catat pemasukan dan pengeluaran, sesederhana apa pun.',
                'Pisahkan kebutuhan pokok dari keinginan sebelum membelanjakan uang.',
                'Tanyakan program beasiswa atau keringanan biaya ke pihak kampus.',
            ],
            'icon' => '<rect x="2" y="6" width="20" height="13" rx="2"/><circle cx="12" cy="12.5" r="2.8"/><path d="M6 10v5M18 10v5"/>',
        ],
        [
            'key' => 'waktu',
            'title' => 'Manajemen waktu',
            'tag' => 'Keseimbangan hidup',
            'short' => 'Membagi waktu antara kuliah, organisasi, kerja, dan istirahat.',
            'color' => '#16845f',
            'tint' => '#e0f4ec',
            'lead' => 'Jadwal kuliah, organisasi, pekerjaan sampingan, dan waktu pribadi sering berebut tempat dalam satu hari yang sama. Ketika waktu istirahat dan waktu untuk diri sendiri terus berkurang, rasa lelah dan tertekan lebih mudah menumpuk.',
            'assess' => [
                'Berapa jam per hari yang kamu gunakan untuk belajar.',
                'Apakah kamu punya waktu luang untuk hobi atau beristirahat.',
                'Seberapa sering kamu mengerjakan tugas mendekati tenggat.',
            ],
            'signs' => [
                'Merasa waktu selalu kurang untuk semua hal.',
                'Sering begadang demi mengejar tugas.',
                'Tidak lagi punya waktu untuk kegiatan yang disukai.',
            ],
            'tips' => [
                'Gunakan kalender atau catatan untuk melihat beban seminggu ke depan.',
                'Sisihkan waktu istirahat dan hobi seperti menjadwalkan kuliah.',
                'Belajar berkata tidak pada komitmen yang melebihi kapasitas.',
            ],
            'icon' => '<circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 2"/><path d="M9 2h6"/>',
        ],
        [
            'key' => 'emosi',
            'title' => 'Kondisi emosi',
            'tag' => 'Suasana hati',
            'short' => 'Kecemasan, suasana hati, dan cara mengelola perasaan.',
            'color' => '#c2447a',
            'tint' => '#fbe6ef',
            'lead' => 'Rasa cemas, sedih, mudah tersinggung, atau sulit tenang adalah pengalaman yang dapat dialami siapa saja, terutama saat tekanan meningkat. Memperhatikan perasaan sejak awal membantu kamu mengenali kapan perlu beristirahat atau mencari dukungan.',
            'assess' => [
                'Seberapa sering kamu merasa cemas atau gelisah.',
                'Seberapa mudah suasana hatimu berubah dalam sehari.',
                'Seberapa sulit kamu menenangkan diri saat tertekan.',
            ],
            'signs' => [
                'Perasaan cemas yang muncul tanpa sebab yang jelas.',
                'Mudah marah atau menangis.',
                'Kehilangan minat pada hal yang biasanya menyenangkan.',
            ],
            'tips' => [
                'Coba latihan napas pelan selama beberapa menit.',
                'Tuliskan perasaanmu dalam jurnal singkat.',
                'Bicarakan dengan konselor jika perasaan itu terasa menetap.',
            ],
            'icon' => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/>',
        ],
        [
            'key' => 'fisik',
            'title' => 'Kesehatan fisik',
            'tag' => 'Kondisi tubuh',
            'short' => 'Keluhan fisik seperti kelelahan atau sakit kepala.',
            'color' => '#d1503f',
            'tint' => '#fbe7e3',
            'lead' => 'Kelelahan, sakit kepala, dan keluhan fisik lain dapat muncul bersamaan dengan rasa tertekan. Keluhan tersebut punya banyak kemungkinan penyebab dan tidak otomatis berarti seseorang sedang stres, sehingga perlu dipahami secara hati-hati.',
            'assess' => [
                'Seberapa sering kamu mengalami sakit kepala.',
                'Apakah kamu sering merasa lelah tanpa sebab yang jelas.',
                'Apakah ada keluhan tubuh lain yang mengganggu aktivitasmu.',
            ],
            'signs' => [
                'Sakit kepala atau otot tegang yang berulang.',
                'Mudah lelah meski sudah beristirahat.',
                'Nafsu makan yang berubah dari biasanya.',
            ],
            'tips' => [
                'Bergerak ringan, misalnya jalan kaki 15–20 menit.',
                'Minum air putih dan makan secara teratur.',
                'Periksakan ke tenaga kesehatan jika keluhan menetap.',
            ],
            'icon' => '<path d="M3 12h4l2.5-6 4 12 2.5-6H21"/>',
        ],
        [
            'key' => 'lingkungan',
            'title' => 'Lingkungan & rasa aman',
            'tag' => 'Tempat tinggal & belajar',
            'short' => 'Kenyamanan dan rasa aman di tempat tinggal maupun tempat belajar.',
            'color' => '#2b8a9e',
            'tint' => '#e0f2f6',
            'lead' => 'Kenyamanan tempat tinggal, suasana belajar, kondisi lingkungan kampus, dan rasa aman memengaruhi kenyamanan mahasiswa dalam menjalani aktivitas sehari-hari. Lingkungan yang mendukung membantu seseorang lebih mudah fokus dan beristirahat.',
            'assess' => [
                'Seberapa nyaman tempat tinggal dan tempat belajarmu.',
                'Seberapa bising lingkungan di sekitarmu.',
                'Apakah kamu merasa aman saat beraktivitas.',
            ],
            'signs' => [
                'Sulit fokus karena suasana sekitar.',
                'Merasa tidak tenang di tempat tinggal.',
                'Enggan berada di lingkungan kampus.',
            ],
            'tips' => [
                'Cari sudut belajar yang tenang dan nyaman.',
                'Gunakan penyumbat telinga atau musik instrumental.',
                'Sampaikan kendala ke pihak kampus atau pengelola tempat tinggal bila perlu.',
            ],
            'icon' => '<path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6z"/>',
        ],
        [
            'key' => 'sosial',
            'title' => 'Dukungan sosial',
            'tag' => 'Hubungan',
            'short' => 'Dukungan dari orang terdekat dan tekanan dari teman sebaya.',
            'color' => '#7a52c7',
            'tint' => '#eee8fa',
            'lead' => 'Hubungan dengan keluarga, teman, dan orang yang dipercaya dapat membuat mahasiswa merasa didukung saat menghadapi masalah akademik maupun pribadi. Sebaliknya, konflik atau tekanan sosial dapat menjadi beban bagi sebagian orang.',
            'assess' => [
                'Apakah ada orang yang bisa kamu ajak bercerita.',
                'Seberapa besar dukungan dari keluarga dan teman.',
                'Apakah kamu merasa tertekan oleh teman sebaya.',
            ],
            'signs' => [
                'Menarik diri dari pergaulan.',
                'Merasa sendirian menghadapi masalah.',
                'Sering membandingkan diri dengan teman.',
            ],
            'tips' => [
                'Hubungi satu orang yang kamu percaya.',
                'Ikut kegiatan kecil yang kamu sukai.',
                'Belajar menyampaikan batasanmu dengan sopan.',
            ],
            'icon' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><circle cx="17" cy="9" r="2.5"/><path d="M17.5 14.2A5 5 0 0 1 22 19"/>',
        ],
        [
            'key' => 'gawai',
            'title' => 'Gawai & media sosial',
            'tag' => 'Kebiasaan digital',
            'short' => 'Durasi layar, media sosial, dan kebiasaan membandingkan diri.',
            'color' => '#d4691f',
            'tint' => '#fbeadb',
            'lead' => 'Ponsel dan media sosial membantu belajar dan terhubung dengan teman, tetapi pemakaian yang berlebihan dapat menyita waktu tidur dan konsentrasi. Melihat unggahan orang lain juga bisa memicu kebiasaan membandingkan diri dan rasa tertinggal.',
            'assess' => [
                'Berapa lama kamu menggunakan gawai dalam sehari di luar keperluan kuliah.',
                'Seberapa sering kamu merasa cemas setelah melihat media sosial.',
                'Apakah gawai membuatmu menunda tugas atau tidur larut.',
            ],
            'signs' => [
                'Sulit lepas dari ponsel meski sudah ingin berhenti.',
                'Merasa tertinggal setelah melihat unggahan orang lain.',
                'Waktu tidur berkurang karena menggulir layar.',
            ],
            'tips' => [
                'Atur batas waktu pemakaian aplikasi tertentu.',
                'Matikan notifikasi yang tidak penting saat belajar.',
                'Ikuti akun yang memberi inspirasi, bukan tekanan.',
            ],
            'icon' => '<rect x="7" y="2" width="10" height="20" rx="2.5"/><path d="M11 18h2"/>',
        ],
        [
            'key' => 'gayahidup',
            'title' => 'Pola makan & aktivitas',
            'tag' => 'Gaya hidup',
            'short' => 'Kebiasaan makan, olahraga, dan kegiatan menyegarkan diri.',
            'color' => '#5a8f1f',
            'tint' => '#eaf4da',
            'lead' => 'Makan yang teratur dan bergerak secara rutin membantu tubuh tetap bertenaga. Saat tugas menumpuk, dua kebiasaan ini sering tergeser, padahal keduanya ikut menopang konsentrasi dan suasana hati.',
            'assess' => [
                'Seberapa teratur kamu makan setiap hari.',
                'Seberapa sering kamu berolahraga atau bergerak aktif.',
                'Apakah kamu punya kegiatan yang membuatmu merasa segar.',
            ],
            'signs' => [
                'Sering melewatkan makan atau makan tidak teratur.',
                'Lebih banyak duduk daripada bergerak.',
                'Merasa lesu sepanjang hari.',
            ],
            'tips' => [
                'Siapkan camilan sederhana di tas untuk hari yang padat.',
                'Selipkan peregangan di sela waktu belajar.',
                'Pilih satu aktivitas ringan yang kamu nikmati.',
            ],
            'icon' => '<path d="M12 21c-4.5 0-7-3-7-7 0-3.5 2.5-5.5 4-7.5C10 5.2 11 3.5 12 3c1 .5 2 2.2 3 3.5 1.5 2 4 4 4 7.5 0 4-2.5 7-7 7z"/><path d="M12 21v-7"/>',
        ],
        [
            'key' => 'karier',
            'title' => 'Prospek karier',
            'tag' => 'Masa depan',
            'short' => 'Kecemasan terhadap masa depan setelah lulus.',
            'color' => '#2a6fb5',
            'tint' => '#e2eef9',
            'lead' => 'Ketidakpastian pekerjaan, persiapan memasuki dunia kerja, dan kekhawatiran mengenai masa depan dapat menjadi sumber pikiran dan tekanan bagi sebagian mahasiswa, terutama menjelang tahun-tahun akhir perkuliahan.',
            'assess' => [
                'Seberapa cemas kamu memikirkan pekerjaan setelah lulus.',
                'Seberapa yakin kamu terhadap rencana kariermu.',
                'Apakah kamu merasa siap memasuki dunia kerja.',
            ],
            'signs' => [
                'Pikiran tentang masa depan sulit dihentikan.',
                'Membandingkan pencapaian dengan orang lain.',
                'Ragu terhadap pilihan jurusan atau jalur karier.',
            ],
            'tips' => [
                'Tulis rencana kecil untuk 3–6 bulan ke depan.',
                'Ikuti magang, organisasi, atau pelatihan singkat.',
                'Diskusikan arah karier dengan dosen, senior, atau pusat karier kampus.',
            ],
            'icon' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/>',
        ],
    ];

    $total = count($faktor);
@endphp

<div class="faktor-page">

    {{-- HERO --}}
    <section class="page-hero">
        <div class="container-custom hero-inner">
            <div class="eyebrow">✦ MEMAHAMI FAKTOR STRES MAHASISWA</div>

            <h1>Faktor yang dapat memengaruhi <span>tingkat stres</span></h1>

            <p class="hero-description">
                Kenali {{ $total }} kelompok faktor yang berkaitan dengan kondisi mahasiswa,
                dari tidur dan akademik sampai keuangan. Pilih salah satu faktor untuk membaca
                penjelasan, tanda yang perlu diperhatikan, dan langkah kecil yang bisa kamu coba.
            </p>

            <div class="hero-chips">
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2z"/><path d="M4 19V5"/></svg>
                    Bersifat edukatif
                </span>
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h3"/></svg>
                    Dasar isi kuesioner
                </span>
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6z"/></svg>
                    Bukan diagnosis
                </span>
            </div>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="stat-strip">
        <div class="container-custom">
            <div class="stat-grid">
                <div class="stat-card">
                    <span class="s-ic"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span>
                    <div><strong>{{ $total }}</strong><small>Kelompok faktor</small></div>
                </div>
                <div class="stat-card">
                    <span class="s-ic"><svg viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h3"/></svg></span>
                    <div><strong>{{ collect($faktor)->sum(fn ($f) => count($f['assess'])) }}</strong><small>Hal yang ditanyakan</small></div>
                </div>
                <div class="stat-card">
                    <span class="s-ic"><svg viewBox="0 0 24 24"><path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/></svg></span>
                    <div><strong>{{ collect($faktor)->sum(fn ($f) => count($f['signs'])) }}</strong><small>Tanda untuk dikenali</small></div>
                </div>
                <div class="stat-card">
                    <span class="s-ic"><svg viewBox="0 0 24 24"><path d="M9 18h6M10 22h4"/><path d="M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.2 1 2V17h6v-.3c0-.8.4-1.5 1-2A7 7 0 0 0 12 2z"/></svg></span>
                    <div><strong>{{ collect($faktor)->sum(fn ($f) => count($f['tips'])) }}</strong><small>Langkah kecil</small></div>
                </div>
            </div>
        </div>
    </section>

    {{-- DAFTAR + DETAIL --}}
    <section class="faktor-hub">
        <div class="container-custom">

            <div class="hub-head">
                <span class="kicker">Jelajahi faktor</span>
                <h2>Faktor yang dianalisis</h2>
                <p>
                    Setiap mahasiswa punya pengalaman yang berbeda. Faktor-faktor berikut
                    adalah gambaran umum yang membantu kamu mengenali apa saja yang dapat
                    berkaitan dengan tingkat stres.
                </p>
            </div>

            <div class="hub-grid">

                {{-- daftar faktor --}}
                <div class="factor-list" role="tablist" aria-orientation="vertical" aria-label="Daftar faktor">
                    @foreach ($faktor as $i => $f)
                        <button type="button"
                            class="factor-tab {{ $i === 0 ? 'active' : '' }}"
                            style="--ac: {{ $f['color'] }}; --ac-tint: {{ $f['tint'] }};"
                            role="tab"
                            id="tab-{{ $f['key'] }}"
                            data-key="{{ $f['key'] }}"
                            aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                            aria-controls="panel-{{ $f['key'] }}"
                            tabindex="{{ $i === 0 ? '0' : '-1' }}">
                            <span class="tab-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">{!! $f['icon'] !!}</svg>
                            </span>
                            <span class="tab-text">
                                <strong>{{ $f['title'] }}</strong>
                                <small>{{ $f['short'] }}</small>
                            </span>
                            <span class="tab-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        </button>
                    @endforeach
                </div>

                {{-- panel detail --}}
                <div class="panels">
                    @foreach ($faktor as $i => $f)
                        <article class="factor-panel"
                            style="--ac: {{ $f['color'] }}; --ac-tint: {{ $f['tint'] }};"
                            role="tabpanel"
                            id="panel-{{ $f['key'] }}"
                            aria-labelledby="tab-{{ $f['key'] }}"
                            {{ $i === 0 ? '' : 'hidden' }}>

                            <div class="panel-progress" aria-hidden="true">
                                <i style="width: {{ round((($i + 1) / $total) * 100) }}%"></i>
                            </div>

                            <header class="panel-top">
                                <span class="panel-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">{!! $f['icon'] !!}</svg>
                                </span>
                                <div class="panel-heading">
                                    <div class="panel-kicker">
                                        Faktor {{ $i + 1 }} dari {{ $total }}
                                        @if (!empty($f['tag']))
                                            <span class="panel-tag">{{ $f['tag'] }}</span>
                                        @endif
                                    </div>
                                    <h3>{{ $f['title'] }}</h3>
                                </div>
                            </header>

                            <div class="panel-body">
                                <p class="panel-lead">{{ $f['lead'] }}</p>

                                <div class="assess-box">
                                    <h4 class="block-title">
                                        <i><svg viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h3"/></svg></i>
                                        Hal yang ditanyakan di kuesioner
                                    </h4>
                                    <ol class="assess-list">
                                        @foreach ($f['assess'] as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ol>
                                </div>

                                <div class="two-col">
                                    <div class="info-box warm">
                                        <h4 class="block-title">
                                            <i><svg viewBox="0 0 24 24"><path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/></svg></i>
                                            Tanda yang perlu diperhatikan
                                        </h4>
                                        <ul>
                                            @foreach ($f['signs'] as $item)
                                                <li>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <div class="info-box cool">
                                        <h4 class="block-title">
                                            <i><svg viewBox="0 0 24 24"><path d="M9 18h6M10 22h4"/><path d="M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.2 1 2V17h6v-.3c0-.8.4-1.5 1-2A7 7 0 0 0 12 2z"/></svg></i>
                                            Langkah kecil yang bisa dicoba
                                        </h4>
                                        <ul>
                                            @foreach ($f['tips'] as $item)
                                                <li>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <footer class="panel-foot">
                                <span class="count">{{ $i + 1 }} / {{ $total }}</span>
                                <div class="nav-btns">
                                    <button type="button" class="nav-btn js-prev" {{ $i === 0 ? 'disabled' : '' }}>← Sebelumnya</button>
                                    <button type="button" class="nav-btn primary js-next" {{ $i === $total - 1 ? 'disabled' : '' }}>Berikutnya →</button>
                                </div>
                            </footer>

                            <p class="panel-note">
                                Informasi ini bersifat edukatif dan bukan diagnosis kesehatan.
                                Hasil prediksi tidak menggantikan penilaian tenaga profesional.
                            </p>
                        </article>
                    @endforeach
                </div>

            </div>
        </div>
    </section>

    {{-- CATATAN & CTA --}}
    <section class="faktor-bottom">
        <div class="container-custom">

            <div class="info-strip">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
                <div>
                    <strong>Catatan:</strong>
                    Penjelasan di halaman ini adalah informasi umum untuk membantu kamu memahami
                    kondisi diri. Jika kamu merasa kewalahan, jangan ragu menghubungi layanan
                    konseling kampus atau tenaga profesional.
                </div>
            </div>

            <div class="bottom-cta">
                <div>
                    <h3>Ingin tahu kondisimu?</h3>
                    <p>
                        @auth
                            Isi kuesioner singkat dan lihat hasil prediksimu sekarang.
                        @else
                            Masuk ke akunmu untuk mengisi kuesioner dan melihat hasil prediksi.
                        @endauth
                    </p>
                </div>

                @auth
                    <a href="{{ $mulaiPrediksi }}" class="factor-btn">Mulai Prediksi →</a>
                @else
                    <a href="{{ $halamanLogin }}" class="factor-btn">Masuk &amp; Mulai Prediksi →</a>
                @endauth
            </div>

        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var tabs = Array.prototype.slice.call(document.querySelectorAll('.factor-tab'));
    var panels = Array.prototype.slice.call(document.querySelectorAll('.factor-panel'));
    var current = 0;

    function isMobile() {
        return window.matchMedia('(max-width: 960px)').matches;
    }

    function show(index, options) {
        options = options || {};
        current = index;

        tabs.forEach(function (tab, k) {
            var on = k === index;
            tab.classList.toggle('active', on);
            tab.setAttribute('aria-selected', on ? 'true' : 'false');
            tab.tabIndex = on ? 0 : -1;
        });

        panels.forEach(function (panel, k) {
            panel.hidden = k !== index;
        });

        if (options.focusTab) {
            tabs[index].focus();
        }

        // Pastikan tab aktif terlihat di daftar (horizontal di mobile, vertikal di desktop)
        tabs[index].scrollIntoView({
            behavior: 'smooth',
            inline: isMobile() ? 'center' : 'nearest',
            block: 'nearest'
        });

        if (options.scrollToPanel && isMobile()) {
            var top = panels[index].getBoundingClientRect().top + window.pageYOffset - 130;
            window.scrollTo({ top: top, behavior: 'smooth' });
        }

        if (options.updateHash !== false && window.history && history.replaceState) {
            history.replaceState(null, '', '#' + tabs[index].dataset.key);
        }
    }

    tabs.forEach(function (tab, k) {
        tab.addEventListener('click', function () {
            show(k, { scrollToPanel: true });
        });

        tab.addEventListener('keydown', function (e) {
            var next = null;

            if (e.key === 'ArrowDown' || e.key === 'ArrowRight') {
                next = Math.min(k + 1, tabs.length - 1);
            } else if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') {
                next = Math.max(k - 1, 0);
            } else if (e.key === 'Home') {
                next = 0;
            } else if (e.key === 'End') {
                next = tabs.length - 1;
            }

            if (next !== null) {
                e.preventDefault();
                show(next, { focusTab: true });
            }
        });
    });

    document.querySelectorAll('.js-prev').forEach(function (button) {
        button.addEventListener('click', function () {
            show(Math.max(current - 1, 0), { scrollToPanel: true });
        });
    });

    document.querySelectorAll('.js-next').forEach(function (button) {
        button.addEventListener('click', function () {
            show(Math.min(current + 1, tabs.length - 1), { scrollToPanel: true });
        });
    });

    // Dukung tautan langsung, misalnya /faktor#keuangan
    var key = window.location.hash.replace('#', '');
    var start = tabs.findIndex(function (tab) { return tab.dataset.key === key; });

    if (start > 0) {
        show(start, { updateHash: false });
    }
});
</script>

@endsection