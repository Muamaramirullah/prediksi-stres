@extends('layouts.app')

@section('title', 'Cara Kerja | TenangKu')

@section('styles')
    .container {
        max-width: 1160px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* ===== HERO ===== */
    .page-hero {
        padding: 64px 0 56px;
        background: #f3f6f5;
        border-bottom: 1px solid #e3e8e7;
        text-align: center;
    }

    .eyebrow {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 999px;
        background: #dcecef;
        color: var(--primary);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
    }

    .page-hero h1 {
        margin: 18px 0 14px;
        font-size: 44px;
        font-weight: 800;
        letter-spacing: -1.5px;
        line-height: 1.1;
    }

    .page-hero p {
        max-width: 560px;
        margin: 0 auto;
        color: #4b5560;
        font-size: 16px;
        line-height: 1.7;
    }

    .quick-facts {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        margin-top: 28px;
    }

    .quick-facts span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border: 1px solid var(--border);
        border-radius: 999px;
        background: #ffffff;
        color: #3f5560;
        font-size: 13px;
        font-weight: 600;
    }

    .quick-facts svg {
        width: 16px;
        height: 16px;
        color: var(--primary);
    }

    /* ===== STEPPER ===== */
    .steps-section {
        padding: 56px 0 72px;
        background: #e4f0f2;
        border-bottom: 1px solid #d3e4e8;
    }

    .progress-head {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 26px;
    }

    .progress-label {
        min-width: 110px;
        color: var(--primary);
        font-size: 13px;
        font-weight: 700;
    }

    .progress-track {
        flex: 1;
        height: 6px;
        border-radius: 999px;
        background: #c9dfe4;
        overflow: hidden;
    }

    .progress-track b {
        display: block;
        width: 33.33%;
        height: 100%;
        border-radius: 999px;
        background: var(--primary);
        transition: width .35s ease;
    }

    .stepper {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .step-tab {
        position: relative;
        padding: 22px 24px 24px;
        border: 2px solid transparent;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 4px 16px rgba(15, 92, 110, .06);
        font: inherit;
        color: inherit;
        text-align: left;
        cursor: pointer;
        transition: transform .2s, box-shadow .2s, border-color .2s;
    }

    .step-tab:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(15, 92, 110, .12);
    }

    .step-tab:focus-visible {
        outline: 3px solid rgba(15, 92, 110, .35);
        outline-offset: 2px;
    }

    .step-tab.active {
        border-color: var(--primary);
        box-shadow: 0 14px 32px rgba(15, 92, 110, .16);
    }

    .tab-top {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .tab-num {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #c9dfe4;
        color: var(--primary);
        font-size: 14px;
        font-weight: 800;
        transition: .2s;
    }

    .step-tab.active .tab-num,
    .step-tab.done .tab-num {
        background: var(--primary);
        color: #ffffff;
    }

    .tab-line {
        flex: 1;
        height: 2px;
        border-radius: 2px;
        background: #d6e6ea;
    }

    .step-tab.active .tab-line {
        background: var(--primary);
    }

    .tab-icon {
        display: grid;
        place-items: center;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #dcecef;
        color: var(--primary);
    }

    .tab-icon svg {
        width: 18px;
        height: 18px;
    }

    .step-tab h3 {
        margin: 0 0 8px;
        font-size: 18px;
        font-weight: 700;
    }

    .step-tab p {
        margin: 0 0 14px;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.65;
    }

    .tab-more {
        color: var(--primary);
        font-size: 13px;
        font-weight: 700;
    }

    /* ===== PANEL DETAIL ===== */
    .step-panel {
        display: grid;
        grid-template-columns: 1.05fr .95fr;
        gap: 40px;
        align-items: center;
        margin-top: 24px;
        padding: 36px;
        border: 1px solid #d3e4e8;
        border-radius: 24px;
        background: #ffffff;
        animation: fadeUp .35s ease;
    }

    .step-panel[hidden] {
        display: none;
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .panel-kicker {
        color: var(--primary);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
    }

    .step-panel h2 {
        margin: 10px 0 12px;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -.6px;
    }

    .step-panel .lead {
        margin: 0 0 20px;
        color: #4b5560;
        font-size: 15px;
        line-height: 1.7;
    }

    .check-list {
        display: grid;
        gap: 12px;
        margin: 0 0 22px;
        padding: 0;
        list-style: none;
    }

    .check-list li {
        display: flex;
        gap: 12px;
        color: #33434b;
        font-size: 14px;
        line-height: 1.55;
    }

    .check-list svg {
        flex-shrink: 0;
        width: 18px;
        height: 18px;
        margin-top: 2px;
        color: var(--primary);
    }

    .tip {
        padding: 14px 16px;
        border-radius: 14px;
        background: #faf1d6;
        color: #6b4a00;
        font-size: 13px;
        line-height: 1.6;
    }

    .tip strong {
        color: #4a3000;
    }

    /* ilustrasi di panel */
    .visual {
        padding: 26px;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: #f3f6f5;
    }

    .visual-title {
        margin: 0 0 16px;
        color: #4b5560;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .6px;
        text-transform: uppercase;
    }

    .q-card {
        padding: 18px;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 6px 18px rgba(15, 92, 110, .08);
    }

    .q-card p {
        margin: 0 0 14px;
        font-size: 14px;
        font-weight: 600;
    }

    .scale {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 8px;
    }

    .scale span {
        display: grid;
        place-items: center;
        height: 38px;
        border: 1px solid var(--border);
        border-radius: 10px;
        color: #3f5560;
        font-size: 13px;
        font-weight: 700;
    }

    .scale span.on {
        border-color: var(--primary);
        background: var(--primary);
        color: #ffffff;
    }

    .scale-legend {
        display: flex;
        justify-content: space-between;
        margin-top: 10px;
        color: var(--muted);
        font-size: 11px;
    }

    .q-dots {
        display: flex;
        gap: 6px;
        margin-top: 16px;
    }

    .q-dots i {
        flex: 1;
        height: 5px;
        border-radius: 999px;
        background: #d6e6ea;
    }

    .q-dots i.on {
        background: var(--primary);
    }

    .flow {
        display: grid;
        gap: 10px;
    }

    .flow-node {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 16px;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 6px 18px rgba(15, 92, 110, .08);
        font-size: 14px;
        font-weight: 600;
    }

    .flow-node small {
        display: block;
        margin-top: 2px;
        color: var(--muted);
        font-size: 12px;
        font-weight: 500;
    }

    .flow-node .tab-icon {
        flex-shrink: 0;
    }

    .flow-node.accent {
        background: var(--primary);
        color: #ffffff;
    }

    .flow-node.accent small {
        color: #cfe5ea;
    }

    .flow-node.accent .tab-icon {
        background: rgba(255, 255, 255, .16);
        color: #ffffff;
    }

    .flow-arrow {
        display: grid;
        place-items: center;
        color: var(--primary);
    }

    .flow-arrow svg {
        width: 18px;
        height: 18px;
    }

    .mini-result {
        padding: 20px;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 6px 18px rgba(15, 92, 110, .08);
    }

    .mini-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 600;
    }

    .mini-badge {
        padding: 5px 12px;
        border-radius: 999px;
        background: #fbecc4;
        color: #6b4a00;
        font-size: 12px;
        font-weight: 700;
    }

    .mini-levels {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 6px;
        margin: 14px 0 18px;
    }

    .mini-levels i {
        height: 8px;
        border-radius: 999px;
    }

    .mini-levels .low { background: #d3efe9; }
    .mini-levels .mid { background: #f2b83d; }
    .mini-levels .high { background: #f4c0c0; }

    .mini-result h5 {
        margin: 0 0 10px;
        font-size: 13px;
        font-weight: 700;
    }

    .mini-result ul {
        display: grid;
        gap: 8px;
        margin: 0;
        padding: 0;
        list-style: none;
        color: #4b5560;
        font-size: 13px;
    }

    .mini-result li {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .mini-result li::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--primary);
    }

    /* navigasi langkah */
    .step-nav {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: 20px;
    }

    .step-nav .btn[disabled] {
        opacity: .4;
        cursor: not-allowed;
        transform: none;
    }

    /* ===== FAQ ===== */
    .faq {
        padding: 72px 0 24px;
    }

    .faq h2 {
        margin: 0 0 8px;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.7px;
    }

    .faq .sub {
        margin: 0 0 26px;
        color: var(--muted);
        font-size: 15px;
    }

    .faq-list {
        display: grid;
        gap: 12px;
        max-width: 820px;
    }

    .faq details {
        border: 1px solid var(--border);
        border-radius: 16px;
        background: #ffffff;
    }

    .faq summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 18px 22px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        list-style: none;
    }

    .faq summary::-webkit-details-marker {
        display: none;
    }

    .faq summary::after {
        content: "+";
        color: var(--primary);
        font-size: 22px;
        font-weight: 600;
        line-height: 1;
        transition: transform .2s;
    }

    .faq details[open] summary::after {
        transform: rotate(45deg);
    }

    .faq details p {
        margin: 0;
        padding: 0 22px 20px;
        color: #4b5560;
        font-size: 14px;
        line-height: 1.7;
    }

    /* ===== CTA ===== */
    .cta {
        padding: 40px 0 80px;
    }

    .cta-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 38px 44px;
        border-radius: 26px;
        background: var(--primary);
        color: #ffffff;
    }

    .cta-box h2 {
        margin: 0 0 8px;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.6px;
    }

    .cta-box p {
        margin: 0;
        color: #cfe5ea;
        font-size: 15px;
    }

    .btn-white {
        background: #ffffff;
        color: var(--primary);
    }

    .btn-white:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, .15);
    }

    .btn svg {
        width: 16px;
        height: 16px;
        margin-left: 8px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 960px) {
        .stepper {
            grid-template-columns: 1fr;
        }

        .step-panel {
            grid-template-columns: 1fr;
            padding: 26px;
            gap: 28px;
        }

        .page-hero h1 {
            font-size: 36px;
        }
    }

    @media (max-width: 600px) {
        .page-hero {
            padding: 44px 0 40px;
        }

        .page-hero h1 {
            font-size: 30px;
            letter-spacing: -1px;
        }

        .steps-section {
            padding: 40px 0 52px;
        }

        .cta-box {
            flex-direction: column;
            align-items: flex-start;
            padding: 30px 26px;
        }

        .cta-box h2 {
            font-size: 24px;
        }

        .step-panel h2 {
            font-size: 24px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .step-panel { animation: none; }
        .step-tab, .progress-track b { transition: none; }
    }
@endsection

@section('content')

    @php
        // Ganti nama route sesuai route form prediksi dan login di projectmu
        $mulaiPrediksi = Route::has('prediksi.create') ? route('prediksi.create') : '#';
        $halamanLogin = Route::has('login') ? route('login') : '#';
    @endphp

    {{-- HERO --}}
    <section class="page-hero">
        <div class="container">
            <span class="eyebrow">Panduan TenangKu</span>
            <h1>Bagaimana cara kerja TenangKu?</h1>
            <p>Kenali proses dari mengisi kuesioner, pengolahan jawaban oleh model machine learning, hingga memahami hasil dan saran yang diberikan.</p>

            <div class="quick-facts">
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    Sekitar 3 menit
                </span>
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    10 pertanyaan singkat
                </span>
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                    Hasil langsung
                </span>
            </div>
        </div>
    </section>

    {{-- STEPPER --}}
    <section id="langkah" class="steps-section">
        <div class="container">

            <div class="progress-head">
                <span class="progress-label" id="stepCount">Langkah 1 dari 3</span>
                <div class="progress-track"><b id="stepProgress"></b></div>
            </div>

            <div class="stepper" role="tablist" aria-label="Langkah cara kerja TenangKu">
                <button type="button" class="step-tab active" role="tab" id="tab-1" aria-selected="true" aria-controls="panel-1">
                    <div class="tab-top">
                        <span class="tab-num">1</span>
                        <span class="tab-line"></span>
                        <span class="tab-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h3"/></svg>
                        </span>
                    </div>
                    <h3>Isi kuesioner</h3>
                    <p>Jawab pertanyaan tentang tidur, kesehatan, beban kuliah, dan lingkunganmu dengan jujur.</p>
                    <span class="tab-more">Pelajari langkah ini →</span>
                </button>

                <button type="button" class="step-tab" role="tab" id="tab-2" aria-selected="false" aria-controls="panel-2" tabindex="-1">
                    <div class="tab-top">
                        <span class="tab-num">2</span>
                        <span class="tab-line"></span>
                        <span class="tab-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3"/></svg>
                        </span>
                    </div>
                    <h3>Model memproses</h3>
                    <p>Sistem mengolah jawabanmu menggunakan model machine learning yang telah dilatih.</p>
                    <span class="tab-more">Pelajari langkah ini →</span>
                </button>

                <button type="button" class="step-tab" role="tab" id="tab-3" aria-selected="false" aria-controls="panel-3" tabindex="-1">
                    <div class="tab-top">
                        <span class="tab-num">3</span>
                        <span class="tab-line"></span>
                        <span class="tab-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
                        </span>
                    </div>
                    <h3>Terima hasil &amp; saran</h3>
                    <p>Pahami kategori hasil, faktor yang perlu diperhatikan, dan saran tindak lanjut.</p>
                    <span class="tab-more">Pelajari langkah ini →</span>
                </button>
            </div>

            {{-- PANEL 1 --}}
            <div class="step-panel" role="tabpanel" id="panel-1" aria-labelledby="tab-1">
                <div>
                    <span class="panel-kicker">Langkah 1</span>
                    <h2>Isi kuesioner dengan jujur</h2>
                    <p class="lead">Kamu akan menjawab 10 pertanyaan singkat dengan skala 0–5. Tidak ada jawaban benar atau salah — pilih yang paling menggambarkan kondisimu sebulan terakhir.</p>

                    <ul class="check-list">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            Pertanyaan mencakup tidur, kesehatan fisik, beban akademik, lingkungan, dukungan sosial, dan karier.
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            Selesai dalam sekitar 3 menit, dengan penanda progres di setiap pertanyaan.
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            Jawabanmu hanya dipakai untuk prediksi dan riwayat pribadimu.
                        </li>
                    </ul>

                    <div class="tip"><strong>Tips:</strong> jawab sesuai kondisi sebenarnya, bukan kondisi yang kamu inginkan, agar hasilnya lebih akurat.</div>
                </div>

                <div class="visual" aria-hidden="true">
                    <p class="visual-title">Contoh pertanyaan</p>
                    <div class="q-card">
                        <p>Seberapa sering kamu sulit tidur dalam sebulan terakhir?</p>
                        <div class="scale">
                            <span>0</span><span>1</span><span>2</span><span class="on">3</span><span>4</span><span>5</span>
                        </div>
                        <div class="scale-legend"><span>Tidak pernah</span><span>Sangat sering</span></div>
                        <div class="q-dots">
                            <i class="on"></i><i class="on"></i><i class="on"></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PANEL 2 --}}
            <div class="step-panel" role="tabpanel" id="panel-2" aria-labelledby="tab-2" hidden>
                <div>
                    <span class="panel-kicker">Langkah 2</span>
                    <h2>Model machine learning memproses jawabanmu</h2>
                    <p class="lead">Setelah kuesioner dikirim, jawabanmu otomatis dianalisis oleh algoritma yang sudah dilatih untuk mengenali pola tingkat stres mahasiswa.</p>

                    <ul class="check-list">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            Pola jawabanmu dibandingkan dengan pola yang dipelajari model dari data pelatihan.
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            Model mengklasifikasikan hasil ke tiga kategori: rendah, sedang, atau tinggi.
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            Faktor yang paling berpengaruh ikut dihitung untuk setiap hasil.
                        </li>
                    </ul>

                    <div class="tip"><strong>Catatan:</strong> prosesnya berlangsung otomatis dan hasilnya tampil dalam hitungan detik.</div>
                </div>

                <div class="visual" aria-hidden="true">
                    <p class="visual-title">Alur pemrosesan</p>
                    <div class="flow">
                        <div class="flow-node">
                            <span class="tab-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h3"/></svg></span>
                            <span>Jawabanmu<small>10 pertanyaan, skala 0–5</small></span>
                        </div>
                        <div class="flow-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12l7 7 7-7"/></svg></div>
                        <div class="flow-node accent">
                            <span class="tab-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3"/></svg></span>
                            <span>Model machine learning<small>Mengenali pola dan mengklasifikasi</small></span>
                        </div>
                        <div class="flow-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12l7 7 7-7"/></svg></div>
                        <div class="flow-node">
                            <span class="tab-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></span>
                            <span>Tingkat stres<small>Rendah, sedang, atau tinggi</small></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PANEL 3 --}}
            <div class="step-panel" role="tabpanel" id="panel-3" aria-labelledby="tab-3" hidden>
                <div>
                    <span class="panel-kicker">Langkah 3</span>
                    <h2>Terima hasil dan saran tindak lanjut</h2>
                    <p class="lead">Kamu langsung melihat kategori tingkat stres, faktor yang paling memengaruhi, serta saran sederhana yang bisa mulai kamu lakukan hari ini.</p>

                    <ul class="check-list">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            Kategori hasil ditampilkan jelas dengan indikator warna.
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            Faktor yang perlu diperhatikan diurutkan dari yang paling berpengaruh.
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            Hasilmu tersimpan di halaman Riwayat untuk memantau perkembangan dari waktu ke waktu.
                        </li>
                    </ul>

                    <div class="tip"><strong>Penting:</strong> hasil bersifat indikatif dan bukan diagnosis. Jika merasa kewalahan, hubungi layanan konseling kampus atau tenaga profesional.</div>
                </div>

                <div class="visual" aria-hidden="true">
                    <p class="visual-title">Contoh hasil</p>
                    <div class="mini-result">
                        <div class="mini-head"><span>Tingkat stres</span><span class="mini-badge">Sedang</span></div>
                        <div class="mini-levels"><i class="low"></i><i class="mid"></i><i class="high"></i></div>
                        <h5>Saran untukmu</h5>
                        <ul>
                            <li>Jaga jam tidur yang lebih teratur</li>
                            <li>Bagi tugas besar menjadi bagian kecil</li>
                            <li>Ceritakan bebanmu ke orang terdekat</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="step-nav">
                <button type="button" class="btn btn-outline" id="prevStep">← Sebelumnya</button>
                <button type="button" class="btn btn-primary" id="nextStep">Berikutnya →</button>
            </div>

        </div>
    </section>

    {{-- FAQ --}}
    <section class="faq">
        <div class="container">
            <h2>Pertanyaan yang sering diajukan</h2>
            <p class="sub">Hal-hal yang biasanya ditanyakan sebelum mulai.</p>

            <div class="faq-list">
                <details>
                    <summary>Berapa lama waktu yang dibutuhkan?</summary>
                    <p>Mengisi kuesioner memakan waktu sekitar 3 menit. Hasil prediksi langsung muncul setelah kamu mengirim jawaban.</p>
                </details>
                <details>
                    <summary>Apakah hasil ini sama dengan diagnosis psikolog?</summary>
                    <p>Tidak. Hasil prediksi bersifat indikatif dan tidak menggantikan penilaian psikolog atau tenaga kesehatan. Gunakan sebagai gambaran awal untuk mengenali kondisimu.</p>
                </details>
                <details>
                    <summary>Apakah jawabanku aman?</summary>
                    <p>Jawabanmu hanya dipakai untuk menghasilkan prediksi dan riwayat pribadimu. Lihat halaman Privasi untuk penjelasan lengkapnya.</p>
                </details>
                <details>
                    <summary>Bisakah saya mengulang prediksi?</summary>
                    <p>Bisa. Kamu dapat mengisi kuesioner kapan saja, dan setiap hasil tersimpan di halaman Riwayat sehingga perubahannya bisa kamu pantau.</p>
                </details>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="cta">
        <div class="container">
            <div class="cta-box">
                <div>
                    <h2>Siap memulai?</h2>
                    @auth
                        <p>Kuesioner siap diisi kapan saja kamu mau.</p>
                    @else
                        <p>Mulai dengan masuk ke akunmu untuk mengakses kuesioner.</p>
                    @endauth
                </div>

                @auth
                    <a href="{{ $mulaiPrediksi }}" class="btn btn-white">Mulai Prediksi
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <a href="{{ $halamanLogin }}" class="btn btn-white">Masuk &amp; Mulai Prediksi
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <script>
        (function () {
            var tabs = Array.prototype.slice.call(document.querySelectorAll('.step-tab'));
            var panels = Array.prototype.slice.call(document.querySelectorAll('.step-panel'));
            var bar = document.getElementById('stepProgress');
            var label = document.getElementById('stepCount');
            var prev = document.getElementById('prevStep');
            var next = document.getElementById('nextStep');

            function show(i, focusTab) {
                tabs.forEach(function (tab, k) {
                    var on = k === i;
                    tab.classList.toggle('active', on);
                    tab.classList.toggle('done', k < i);
                    tab.setAttribute('aria-selected', on ? 'true' : 'false');
                    tab.tabIndex = on ? 0 : -1;
                });

                panels.forEach(function (panel, k) {
                    panel.hidden = k !== i;
                });

                bar.style.width = ((i + 1) / tabs.length * 100) + '%';
                label.textContent = 'Langkah ' + (i + 1) + ' dari ' + tabs.length;
                prev.disabled = i === 0;
                next.disabled = i === tabs.length - 1;
                current = i;

                if (focusTab) { tabs[i].focus(); }
            }

            var current = 0;

            tabs.forEach(function (tab, k) {
                tab.addEventListener('click', function () { show(k, false); });
                tab.addEventListener('keydown', function (e) {
                    if (e.key === 'ArrowRight') { e.preventDefault(); show(Math.min(k + 1, tabs.length - 1), true); }
                    if (e.key === 'ArrowLeft') { e.preventDefault(); show(Math.max(k - 1, 0), true); }
                });
            });

            prev.addEventListener('click', function () { show(Math.max(current - 1, 0), false); });
            next.addEventListener('click', function () { show(Math.min(current + 1, tabs.length - 1), false); });

            // Dukung tautan langsung, misalnya /cara-kerja#langkah-2
            var match = /^#langkah-(\d)$/.exec(window.location.hash);
            show(match && tabs[match[1] - 1] ? match[1] - 1 : 0, false);
        })();
    </script>

@endsection