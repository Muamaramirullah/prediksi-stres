@extends('layouts.app')

@section('title', 'Kebijakan Privasi | TenangKu')

@section('styles')
    .privacy-page {
        --p-teal: #0f5c6e;
        --p-teal-dark: #0a4756;
        --p-teal-light: #1a8199;
        --p-text: #102f33;
        --p-muted: #617982;
        --p-light: #f2f7f6;
        --p-tint: #e4f1f4;
        --p-tint-strong: #dceff0;
        --p-border: #e2ecea;
        color: var(--p-text);
        background: #ffffff;
        overflow-x: hidden;
    }

    .privacy-container {
        width: min(1040px, calc(100% - 48px));
        margin: 0 auto;
    }

    /* progres baca */
    .read-progress {
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1200;
        width: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--p-teal-light), var(--p-teal));
        transition: width .1s linear;
    }

    /* ===== HERO ===== */
    .privacy-hero {
        position: relative;
        padding: 72px 0 120px;
        background:
            radial-gradient(circle at 12% 18%, rgba(26, 129, 153, .16), transparent 42%),
            radial-gradient(circle at 92% 82%, rgba(15, 92, 110, .14), transparent 40%),
            linear-gradient(180deg, #f2f7f6 0%, #e4f1f4 100%);
        overflow: hidden;
    }

    .privacy-hero::before,
    .privacy-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .privacy-hero::before {
        top: -90px;
        right: -70px;
        width: 300px;
        height: 300px;
        border: 40px solid rgba(15, 92, 110, .06);
    }

    .privacy-hero::after {
        bottom: -110px;
        left: -80px;
        width: 260px;
        height: 260px;
        background: rgba(15, 92, 110, .06);
    }

    .privacy-hero-grid {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: 1.15fr .85fr;
        gap: 56px;
        align-items: center;
    }

    .privacy-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        padding: 8px 15px;
        border: 1px solid rgba(15, 92, 110, .15);
        border-radius: 999px;
        background: rgba(255, 255, 255, .8);
        color: var(--p-teal-dark);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .05em;
        backdrop-filter: blur(6px);
    }

    .privacy-eyebrow svg {
        width: 14px;
        height: 14px;
    }

    .privacy-hero h1 {
        margin: 0 0 16px;
        font-size: clamp(32px, 4.6vw, 52px);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -1.8px;
    }

    .privacy-hero h1 span {
        background: linear-gradient(90deg, var(--p-teal), var(--p-teal-light));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .privacy-description {
        max-width: 540px;
        margin: 0 0 26px;
        color: var(--p-muted);
        font-size: 16.5px;
        line-height: 1.8;
    }

    .privacy-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .privacy-meta span,
    .privacy-meta button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 15px;
        border: 1px solid var(--p-border);
        border-radius: 999px;
        background: #ffffff;
        color: #3f5962;
        font: inherit;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 4px 14px -8px rgba(15, 92, 110, .25);
    }

    .privacy-meta button {
        color: var(--p-teal);
        cursor: pointer;
        transition: .2s;
    }

    .privacy-meta button:hover {
        border-color: var(--p-teal);
        background: var(--p-tint);
        transform: translateY(-1px);
    }

    .privacy-meta svg {
        width: 15px;
        height: 15px;
        color: var(--p-teal);
    }

    /* kartu ringkasan hero */
    .hero-card {
        position: relative;
        padding: 28px;
        border: 1px solid rgba(255, 255, 255, .9);
        border-radius: 26px;
        background: rgba(255, 255, 255, .92);
        box-shadow: 0 30px 60px -30px rgba(15, 92, 110, .45);
    }

    .hero-card::before {
        content: "";
        position: absolute;
        inset: -1px;
        z-index: -1;
        border-radius: 27px;
        background: linear-gradient(135deg, rgba(26, 129, 153, .4), rgba(15, 92, 110, .05));
    }

    .hero-card-top {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 22px;
    }

    .shield {
        display: grid;
        place-items: center;
        flex: none;
        width: 54px;
        height: 54px;
        border-radius: 17px;
        background: linear-gradient(135deg, var(--p-teal-light), var(--p-teal-dark));
        color: #ffffff;
        box-shadow: 0 12px 22px -10px rgba(15, 92, 110, .7);
    }

    .shield svg {
        width: 27px;
        height: 27px;
    }

    .hero-card-top strong {
        display: block;
        font-size: 16px;
        font-weight: 800;
    }

    .hero-card-top small {
        color: var(--p-muted);
        font-size: 13px;
    }

    .hero-points {
        display: grid;
        gap: 12px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .hero-points li {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 15px;
        border-radius: 14px;
        background: var(--p-light);
        font-size: 14px;
        font-weight: 600;
        transition: .2s;
    }

    .hero-points li:hover {
        background: var(--p-tint);
        transform: translateX(3px);
    }

    .hero-points svg {
        flex: none;
        width: 18px;
        height: 18px;
        color: var(--p-teal);
    }

    /* ===== PRINSIP (menumpuk di atas hero) ===== */
    .privacy-principles {
        position: relative;
        z-index: 2;
        margin-top: -62px;
    }

    .privacy-principle-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .privacy-principle {
        padding: 26px;
        border: 1px solid var(--p-border);
        border-radius: 22px;
        background: #ffffff;
        box-shadow: 0 20px 44px -26px rgba(16, 47, 51, .28);
        transition: .25s;
    }

    .privacy-principle:hover {
        transform: translateY(-5px);
        border-color: #bcd9df;
        box-shadow: 0 26px 50px -24px rgba(15, 92, 110, .35);
    }

    .p-icon {
        display: grid;
        place-items: center;
        width: 48px;
        height: 48px;
        margin-bottom: 16px;
        border-radius: 15px;
        background: linear-gradient(135deg, var(--p-tint-strong), var(--p-tint));
        color: var(--p-teal-dark);
    }

    .p-icon svg {
        width: 23px;
        height: 23px;
    }

    .privacy-principle h3 {
        margin: 0 0 8px;
        font-size: 18px;
        font-weight: 800;
    }

    .privacy-principle p {
        margin: 0;
        color: #3f5962;
        font-size: 14px;
        line-height: 1.75;
    }

    /* ===== ISI KEBIJAKAN ===== */
    .privacy-policy {
        padding: 56px 0 84px;
    }

    .privacy-content {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    /* ringkasan singkat */
    .quick-summary {
        padding: 26px 28px;
        border: 1px solid #cfe3e8;
        border-radius: 22px;
        background: linear-gradient(135deg, var(--p-tint) 0%, #f2f9fa 100%);
    }

    .quick-summary h2 {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 16px;
        font-size: 17px;
        font-weight: 800;
    }

    .quick-summary h2 svg {
        width: 20px;
        height: 20px;
        color: var(--p-teal);
    }

    .quick-summary ul {
        display: grid;
        gap: 10px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .quick-summary li {
        display: flex;
        gap: 10px;
        color: #33484f;
        font-size: 14.5px;
        line-height: 1.65;
    }

    .quick-summary li svg {
        flex: none;
        width: 17px;
        height: 17px;
        margin-top: 3px;
        color: var(--p-teal);
    }

    /* kartu bagian */
    .privacy-card {
        padding: 34px;
        border: 1px solid var(--p-border);
        border-radius: 24px;
        background: #ffffff;
        box-shadow: 0 10px 34px -20px rgba(16, 47, 51, .18);
    }

    .card-head {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 14px;
    }

    .card-head h2 {
        margin: 0;
        font-size: 23px;
        font-weight: 800;
        line-height: 1.3;
        letter-spacing: -.4px;
    }

    .s-icon {
        display: grid;
        place-items: center;
        flex: none;
        width: 48px;
        height: 48px;
        border-radius: 15px;
        background: linear-gradient(135deg, var(--p-teal-light), var(--p-teal-dark));
        color: #ffffff;
        box-shadow: 0 10px 20px -10px rgba(15, 92, 110, .7);
    }

    .s-icon svg {
        width: 23px;
        height: 23px;
    }

    .card-lead {
        margin: 0 0 24px;
        color: #3f5962;
        font-size: 15px;
        line-height: 1.85;
    }

    /* kartu jenis data */
    .data-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .data-item {
        position: relative;
        display: flex;
        flex-direction: column;
        padding: 22px;
        border: 1px solid var(--p-border);
        border-radius: 20px;
        background: var(--p-light);
        transition: .25s;
    }

    .data-item:hover {
        transform: translateY(-4px);
        border-color: #bcd9df;
        background: #ffffff;
        box-shadow: 0 20px 38px -24px rgba(15, 92, 110, .4);
    }

    .data-num {
        position: absolute;
        top: 16px;
        right: 18px;
        color: rgba(15, 92, 110, .14);
        font-size: 34px;
        font-weight: 800;
        line-height: 1;
    }

    .data-item .d-icon {
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        margin-bottom: 16px;
        border-radius: 13px;
        background: #ffffff;
        color: var(--p-teal);
        box-shadow: 0 6px 14px -8px rgba(15, 92, 110, .4);
    }

    .data-item .d-icon svg {
        width: 21px;
        height: 21px;
    }

    .data-item h3 {
        margin: 0 0 12px;
        font-size: 17px;
        font-weight: 800;
    }

    .chips {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 14px;
    }

    .chips span {
        padding: 5px 10px;
        border-radius: 999px;
        background: var(--p-tint-strong);
        color: var(--p-teal-dark);
        font-size: 12px;
        font-weight: 700;
    }

    .data-item p {
        margin: auto 0 0;
        padding-top: 14px;
        border-top: 1px dashed #cfe0e0;
        color: #4d646c;
        font-size: 13.5px;
        line-height: 1.7;
    }

    .data-item p b {
        display: block;
        margin-bottom: 2px;
        color: var(--p-muted);
        font-size: 11px;
        letter-spacing: .6px;
        text-transform: uppercase;
    }

    /* kotak penekanan */
    .callout {
        display: flex;
        gap: 14px;
        margin-top: 22px;
        padding: 16px 18px;
        border: 1px solid #cfe3e8;
        border-radius: 16px;
        background: var(--p-tint);
        color: #2f4d56;
        font-size: 14px;
        line-height: 1.8;
    }

    .callout svg {
        flex: none;
        width: 20px;
        height: 20px;
        margin-top: 3px;
        color: var(--p-teal);
    }

    /* CTA */
    .privacy-cta {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 38px;
        border-radius: 26px;
        background: linear-gradient(135deg, var(--p-teal) 0%, var(--p-teal-dark) 100%);
        color: #ffffff;
        overflow: hidden;
    }

    .privacy-cta::before {
        content: "";
        position: absolute;
        top: -70px;
        right: -50px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
    }

    .privacy-cta > * {
        position: relative;
    }

    .privacy-cta h3 {
        margin: 0 0 7px;
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .privacy-cta p {
        margin: 0;
        color: #d4ebef;
        font-size: 15px;
        line-height: 1.75;
    }

    .privacy-cta-button {
        display: inline-flex;
        flex: none;
        align-items: center;
        justify-content: center;
        min-height: 48px;
        padding: 0 24px;
        border-radius: 13px;
        background: #ffffff;
        color: var(--p-teal-dark);
        font-size: 14px;
        font-weight: 800;
        white-space: nowrap;
        box-shadow: 0 14px 26px -14px rgba(0, 0, 0, .5);
        transition: .2s;
    }

    .privacy-cta-button:hover {
        background: var(--p-tint-strong);
        transform: translateY(-2px);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 960px) {
        .privacy-hero-grid {
            grid-template-columns: 1fr;
            gap: 32px;
        }

        .privacy-principle-grid,
        .data-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .privacy-container {
            width: calc(100% - 32px);
        }

        .privacy-hero {
            padding: 48px 0 110px;
        }

        .privacy-card {
            padding: 24px 18px;
        }

        .card-head h2 {
            font-size: 19px;
        }

        .s-icon {
            width: 42px;
            height: 42px;
        }

        .privacy-cta {
            flex-direction: column;
            align-items: flex-start;
            padding: 28px 22px;
        }

        .hero-card {
            padding: 22px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .privacy-principle,
        .data-item,
        .hero-points li,
        .privacy-cta-button,
        .privacy-meta button,
        .read-progress {
            transition: none;
        }
    }

    @media print {
        .navbar,
        .site-footer,
        .privacy-cta,
        .privacy-meta button,
        .read-progress {
            display: none !important;
        }

        .privacy-hero {
            padding: 24px 0;
            background: none;
        }

        .privacy-principles {
            margin-top: 0;
        }

        .privacy-card {
            break-inside: avoid;
            box-shadow: none;
        }
    }
@endsection

@section('content')

@php
    // Ganti nama route sesuai route di projectmu
    $mulaiPrediksi = Route::has('prediksi.index') ? route('prediksi.index') : '#';
    $halamanLogin = Route::has('login') ? route('login') : '#';
@endphp

<div class="read-progress" id="readProgress"></div>

<div class="privacy-page">

    {{-- HERO --}}
    <section class="privacy-hero">
        <div class="privacy-container privacy-hero-grid">
            <div>
                <div class="privacy-eyebrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6z"/></svg>
                    PRIVASI &amp; KEAMANAN DATA
                </div>

                <h1>Datamu dijaga, <span>penggunaannya jelas</span></h1>

                <p class="privacy-description">
                    Halaman ini menjelaskan data apa saja yang dikumpulkan TenangKu
                    agar kamu tahu persis apa yang tersimpan saat memakai aplikasi.
                </p>

                <div class="privacy-meta">
                    <span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                        Diperbarui: 13 Oktober 2026
                    </span>
                    <span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        Sekitar 1 menit membaca
                    </span>
                    <button type="button" id="printPolicy">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                        Cetak / simpan PDF
                    </button>
                </div>
            </div>

            <aside class="hero-card" aria-label="Ringkasan cepat privasi">
                <div class="hero-card-top">
                    <span class="shield">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6z"/><path d="m9 12 2 2 4-4"/></svg>
                    </span>
                    <div>
                        <strong>Ringkasan cepat</strong>
                        <small>Tiga hal yang perlu kamu tahu</small>
                    </div>
                </div>

                <ul class="hero-points">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        Hanya data yang dibutuhkan untuk prediksi
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        Tidak dijual dan tidak dipakai untuk iklan
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        Kamu bisa meminta koreksi atau penghapusan
                    </li>
                </ul>
            </aside>
        </div>
    </section>

    {{-- PRINSIP --}}
    <section class="privacy-principles">
        <div class="privacy-container">
            <div class="privacy-principle-grid">

                <article class="privacy-principle">
                    <div class="p-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5"/><path d="M4 11v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/></svg>
                    </div>
                    <h3>Data seperlunya</h3>
                    <p>Kami hanya meminta data yang dibutuhkan untuk menghasilkan prediksi dan menampilkan riwayatmu.</p>
                </article>

                <article class="privacy-principle">
                    <div class="p-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    </div>
                    <h3>Dijaga kerahasiaannya</h3>
                    <p>Akses ke akun dan riwayat dibatasi, dan kata sandi disimpan dalam bentuk terenkripsi, bukan teks biasa.</p>
                </article>

                <article class="privacy-principle">
                    <div class="p-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="m16 11 2 2 4-4"/></svg>
                    </div>
                    <h3>Kamu yang mengendalikan</h3>
                    <p>Kamu dapat meninjau riwayatmu dan meminta koreksi atau penghapusan data.</p>
                </article>

            </div>
        </div>
    </section>

    {{-- ISI KEBIJAKAN --}}
    <section class="privacy-policy">
        <div class="privacy-container">
            <div class="privacy-content">

                {{-- Ringkasan --}}
                <div class="quick-summary">
                    <h2>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                        Ringkasan singkat
                    </h2>
                    <ul>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            Kami menyimpan data akun, jawaban kuesioner, dan hasil prediksimu.
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            Data dipakai untuk prediksi dan riwayat pribadimu, bukan untuk dijual.
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            Hasil prediksi bersifat informatif dan bukan diagnosis.
                        </li>
                    </ul>
                </div>

                {{-- Data yang dikumpulkan --}}
                <section id="data" class="privacy-card">
                    <div class="card-head">
                        <span class="s-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5"/><path d="M4 11v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/></svg>
                        </span>
                        <h2>Data yang dikumpulkan</h2>
                    </div>

                    <p class="card-lead">TenangKu menyimpan informasi akun, jawaban kuesioner, dan hasil prediksi yang kamu hasilkan saat menggunakan aplikasi.</p>

                    <div class="data-grid">

                        <article class="data-item">
                            <span class="data-num">01</span>
                            <div class="d-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                            </div>
                            <h3>Data akun</h3>
                            <div class="chips">
                                <span>Nama</span>
                                <span>Email</span>
                            </div>
                            <p><b>Tujuan</b>Autentikasi akun serta pengelolaan riwayat pengguna.</p>
                        </article>

                        <article class="data-item">
                            <span class="data-num">02</span>
                            <div class="d-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h3"/></svg>
                            </div>
                            <h3>Jawaban kuesioner</h3>
                            <div class="chips">
                                <span>Usia</span>
                                <span>Jenis kelamin</span>
                                <span>Jam tidur</span>
                                <span>Jam belajar</span>
                                <span>Beban akademik</span>
                                <span>Tingkat kecemasan</span>
                            </div>
                            <p><b>Tujuan</b>Menjadi masukan bagi proses prediksi tingkat stres.</p>
                        </article>

                        <article class="data-item">
                            <span class="data-num">03</span>
                            <div class="d-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/></svg>
                            </div>
                            <h3>Hasil prediksi</h3>
                            <div class="chips">
                                <span>Kategori hasil</span>
                                <span>Skor keyakinan model</span>
                                <span>Waktu prediksi</span>
                            </div>
                            <p><b>Tujuan</b>Menampilkan hasil dan riwayat prediksi.</p>
                        </article>

                    </div>

                    <div class="callout">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
                        <div>Kami tidak meminta data yang tidak diperlukan untuk menghasilkan prediksi.</div>
                    </div>
                </section>

                {{-- CTA --}}
                <div class="privacy-cta">
                    <div>
                        <h3>Sudah paham?</h3>
                        <p>
                            @auth
                                Kuesioner siap diisi kapan saja kamu mau.
                            @else
                                Masuk ke akunmu untuk mengisi kuesioner dan melihat hasil prediksi.
                            @endauth
                        </p>
                    </div>

                    @auth
                        <a href="{{ $mulaiPrediksi }}" class="privacy-cta-button">Mulai Prediksi →</a>
                    @else
                        <a href="{{ $halamanLogin }}" class="privacy-cta-button">Masuk untuk Prediksi →</a>
                    @endauth
                </div>

            </div>
        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var progress = document.getElementById('readProgress');
    var printButton = document.getElementById('printPolicy');

    // Progres membaca
    function updateProgress() {
        var doc = document.documentElement;
        var max = doc.scrollHeight - doc.clientHeight;
        progress.style.width = (max > 0 ? (window.pageYOffset / max) * 100 : 0) + '%';
    }

    window.addEventListener('scroll', updateProgress, { passive: true });
    updateProgress();

    if (printButton) {
        printButton.addEventListener('click', function () { window.print(); });
    }
});
</script>

@endsection