
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Analytics Dashboard | MindSpace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #7658f5;
            --primary-light: #f4f0ff;
            --text: #172033;
            --muted: #7b8798;
            --border: #edf0f5;
            --background: #f8f9fc;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 248px;
            background: #fff;
            border-right: 1px solid var(--border);
            padding: 28px 16px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 8px;
            margin-bottom: 48px;
            color: var(--primary);
            font-size: 23px;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: -1px;
        }

        .brand-icon { font-size: 29px; }

        .nav-label {
            padding: 0 12px;
            margin-bottom: 12px;
            color: #a1aaba;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 7px;
            padding: 14px 13px;
            border-radius: 12px;
            color: #6e7b8d;
            text-decoration: none;
            font-weight: 600;
            transition: .2s;
        }

        .side-link:hover {
            background: #f7f5ff;
            color: var(--primary);
        }

        .side-link.active {
            color: var(--primary);
            background: var(--primary-light);
        }

        .side-icon {
            width: 22px;
            text-align: center;
            font-size: 18px;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid var(--border);
            padding-top: 20px;
        }

        .version {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 20px;
            background: #f1f3f8;
            color: #929db0;
            font-size: 10px;
            font-weight: 800;
        }

        .main {
            margin-left: 248px;
            min-height: 100vh;
            padding: 32px 38px 50px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: clamp(25px, 3vw, 36px);
            font-weight: 800;
            letter-spacing: -1.5px;
            margin: 0 0 8px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 15px;
            margin: 0;
        }

        .btn-soft, .btn-purple {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border-radius: 12px;
            padding: 13px 17px;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-soft {
            background: #fff;
            color: #273246;
            border: 1px solid #e8ebf1;
        }

        .btn-purple {
            color: #fff;
            border: 0;
            background: linear-gradient(110deg, #9660ef, #417af4);
            box-shadow: 0 5px 14px #7658f52b;
            cursor: pointer;
        }

        .btn-purple:hover { color: #fff; opacity: .92; }

        .welcome {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 16px 19px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .welcome strong { font-size: 13px; }

        .welcome small {
            display: block;
            color: var(--muted);
            margin-top: 5px;
        }

        .status-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            background: #29c58b;
            border-radius: 50%;
            margin-right: 7px;
        }

        .notice {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            background: #e5f7ef;
            border: 1px solid #d2f0e2;
            border-left: 4px solid #28c786;
            color: #344c45;
            padding: 17px 20px;
            border-radius: 14px;
            margin-bottom: 28px;
        }

        .notice-icon { color: #20b77b; font-size: 19px; }

        .notice strong {
            display: block;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .notice p {
            color: #688078;
            margin: 0;
            font-size: 12px;
            line-height: 1.6;
        }

        .section-label {
            color: #9aa4b3;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.2px;
            margin: 0 0 14px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            min-height: 172px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 19px;
            padding: 23px;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px #1a2b480a;
        }

        .stat-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #778598;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
            line-height: 1.5;
        }

        .stat-value {
            margin-top: 15px;
            font-size: clamp(29px, 3vw, 39px);
            font-weight: 800;
            letter-spacing: -1.8px;
            line-height: 1.1;
        }

        .stat-note {
            color: #9aa5b4;
            font-size: 11px;
            margin-top: 9px;
        }

        .stat-decoration {
            position: absolute;
            right: 15px;
            bottom: -20px;
            font-size: 72px;
            opacity: .045;
        }

        .red { color: #ed555b; }
        .blue { color: #18a4df; }
        .purple { color: #8b61ee; }
        .green { color: #14b88a; }

        .panel {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 19px;
            padding: 24px;
            margin-bottom: 28px;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .panel-title {
            font-size: 16px;
            font-weight: 800;
            margin: 0;
        }

        .panel-description {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            margin: 8px 0 0;
        }

        .count-pill {
            display: inline-block;
            min-width: 27px;
            padding: 4px 9px;
            margin-left: 8px;
            border-radius: 20px;
            color: #7d65dc;
            background: #f2eeff;
            font-size: 11px;
            text-align: center;
        }

        .btn-expand {
            border: 1px solid #e8ebf1;
            background: #fff;
            padding: 10px 13px;
            border-radius: 10px;
            font-weight: 700;
            color: #374151;
            font-size: 12px;
            cursor: pointer;
        }

        .empty-state {
            border: 1px dashed #e0e5ed;
            background: #fbfcfe;
            border-radius: 13px;
            padding: 28px 15px;
            text-align: center;
        }

        .empty-icon {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .empty-state strong {
            display: block;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 12px;
            margin: 0 auto;
            max-width: 450px;
            line-height: 1.7;
        }

        .insights-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 36px 0 18px;
        }

        .insights-heading h2 {
            font-size: 20px;
            font-weight: 800;
            margin: 0;
        }

        .insights-heading span {
            color: var(--muted);
            font-size: 12px;
        }

        .chart-panel {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr);
            gap: 25px;
            align-items: center;
        }

        .chart-copy h3 {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .chart-copy p {
            color: #7d8797;
            font-size: 12px;
            line-height: 1.9;
        }

        .takeaway {
            border-left: 4px solid #24a9e4;
            background: #e3f5ff;
            color: #617a90;
            border-radius: 9px;
            padding: 15px;
            font-size: 12px;
            line-height: 1.8;
        }

        .chart-placeholder {
            min-height: 240px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            border-radius: 13px;
            background: #f8f9fc;
            border: 1px dashed #dce2ec;
            padding: 25px;
        }

        .chart-placeholder .chart-icon {
            font-size: 35px;
            margin-bottom: 12px;
        }

        .chart-placeholder strong {
            font-size: 13px;
            margin-bottom: 7px;
        }

        .chart-placeholder p {
            max-width: 320px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            margin: 0;
        }

        .footer {
            color: #a0a9b7;
            text-align: center;
            font-size: 11px;
            padding-top: 10px;
        }

        .mobile-top {
            display: none;
        }

        @media (max-width: 1200px) {
            .main { padding: 28px 25px; }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 760px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 15px;
                border-right: 0;
                border-bottom: 1px solid var(--border);
            }

            .brand { margin: 0 0 14px; }
            .sidebar nav { display: flex; flex-wrap: wrap; gap: 5px; }
            .nav-label, .sidebar-bottom { display: none; }
            .side-link { padding: 9px 10px; margin: 0; font-size: 12px; }
            .side-icon { width: auto; }
            .main { margin-left: 0; padding: 24px 15px; }
            .topbar { align-items: flex-start; flex-direction: column; }
            .topbar-actions { display: flex; width: 100%; }
            .topbar-actions > * { flex: 1; }
            .stats-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
            .stat-card { padding: 16px; min-height: 155px; }
            .stat-label { font-size: 9px; }
            .stat-value { font-size: 29px; }
            .panel { padding: 17px; }
            .chart-panel { grid-template-columns: 1fr; }
        }

        @media (max-width: 420px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <a href="{{ route('dashboard') }}" class="brand">
        <span class="brand-icon">🧠</span>
        <span>MindSpace</span>
    </a>

    <div class="nav-label">MENU UTAMA</div>

    <nav>
        <a href="{{ route('dashboard') }}" class="side-link">
            <span class="side-icon">⌂</span>
            Home
        </a>

        <a href="{{ route('dashboard') }}" class="side-link active">
            <span class="side-icon">◴</span>
            Dashboard
        </a>

        <a href="{{ route('prediksi.index') }}" class="side-link">
            <span class="side-icon">☷</span>
            Form Prediksi
        </a>

        <a href="#results" class="side-link">
            <span class="side-icon">▤</span>
            Results
        </a>

        <a href="#evaluation" class="side-link">
            <span class="side-icon">◎</span>
            Evaluation
        </a>

        <a href="#compare" class="side-link">
            <span class="side-icon">⑂</span>
            Compare
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="d-flex justify-content-between align-items-center">
            <span class="version">V1.0 · MINDSPACE</span>
            <span style="font-size:21px" aria-hidden="true">☼</span>
        </div>
        <div class="small text-secondary mt-3">
            Login sebagai<br>
            <strong>{{ auth()->user()->name }}</strong>
        </div>
    </div>
</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h1 class="page-title">Analytics Dashboard</h1>
            <p class="page-subtitle">
                Dashboard analisis tingkat stres mahasiswa.
            </p>
        </div>

        <div class="topbar-actions d-flex gap-2">
            <a href="#dataset" class="btn-soft">
                <span>✎</span> Edit Dataset
            </a>

            <a href="#dataset" class="btn-purple">
                <span>＋</span> Upload New
            </a>
        </div>
    </header>

    <section class="welcome">
        <div>
            <strong>
                <span class="status-dot"></span>
                Sistem MindSpace aktif
            </strong>
            <small>Selamat datang, {{ auth()->user()->name }}. Kelola analisis melalui dashboard ini.</small>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-soft">Keluar ↗</button>
        </form>
    </section>

    <section class="notice">
        <span class="notice-icon">ⓘ</span>
        <div>
            <strong>Dataset belum dianalisis</strong>
            <p>
                Unggah dataset mahasiswa yang sesuai sebelum menampilkan
                statistik dan grafik analisis. Angka analitik akan ditampilkan
                setelah data dan model Machine Learning terhubung.
            </p>
        </div>
    </section>

    <div class="section-label">RINGKASAN ANALITIK</div>

    <section class="stats-grid">
        <article class="stat-card">
            <div class="stat-label"><span class="red">♨</span> AVG STRESS SCORE</div>
            <div class="stat-value red">—</div>
            <div class="stat-note">Menunggu data tersedia</div>
            <div class="stat-decoration">♨</div>
        </article>

        <article class="stat-card">
            <div class="stat-label"><span class="blue">⌁</span> MEDIAN / STDDEV</div>
            <div class="stat-value blue">—</div>
            <div class="stat-note">Median dan standar deviasi</div>
            <div class="stat-decoration">▥</div>
        </article>

        <article class="stat-card">
            <div class="stat-label"><span class="purple">ⓘ</span> HIGH-RISK STUDENTS</div>
            <div class="stat-value purple">—</div>
            <div class="stat-note">Menunggu hasil model</div>
            <div class="stat-decoration">!</div>
        </article>

        <article class="stat-card">
            <div class="stat-label"><span class="green">☻</span> AVG SENTIMENT</div>
            <div class="stat-value green">—</div>
            <div class="stat-note">Menunggu data sentimen</div>
            <div class="stat-decoration">☻</div>
        </article>
    </section>

    <section class="panel" id="dataset">
        <div class="panel-heading">
            <h2 class="panel-title">
                ▤ &nbsp; Student Records
                <span class="count-pill">0</span>
            </h2>

            <button type="button" class="btn-expand"
                onclick="document.getElementById('records-content').classList.toggle('d-none'); this.textContent = this.textContent.includes('Expand') ? 'Collapse ↑' : 'Expand All ﹀';">
                Expand All ﹀
            </button>
        </div>

        <div id="records-content">
            <div class="empty-state">
                <div class="empty-icon">📂</div>
                <strong>Belum ada data mahasiswa</strong>
                <p>
                    Bagian ini akan menampilkan catatan mahasiswa setelah
                    dataset diunggah dan diproses.
                </p>
            </div>
        </div>
    </section>

    <div class="insights-heading">
        <span style="font-size:22px">▥</span>
        <h2>Visual Insights</h2>
        <span>(Analisis visual)</span>
    </div>

    <section class="panel chart-panel">
        <div class="chart-copy">
            <h3>▥ &nbsp; Distribusi Tingkat Stres</h3>

            <p>
                Grafik ini nantinya menunjukkan distribusi skor tingkat stres
                dalam dataset mahasiswa. Setiap batang akan mewakili rentang
                skor sesuai dengan struktur data yang digunakan.
            </p>

            <div class="takeaway">
                <strong>💡 Insight akan tersedia di sini</strong>
                <div class="mt-1">
                    Setelah dataset dan model Machine Learning tersedia,
                    sistem dapat menampilkan ringkasan analisis berdasarkan
                    data yang benar-benar diproses.
                </div>
            </div>
        </div>

        <div class="chart-placeholder">
            <div class="chart-icon">📊</div>
            <strong>Grafik belum tersedia</strong>
            <p>
                Unggah dataset terlebih dahulu agar grafik distribusi
                dan ringkasan analitik dapat dihitung.
            </p>
        </div>
    </section>

    <section class="panel" id="evaluation">
        <div class="panel-heading">
            <h2 class="panel-title">◎ &nbsp; Model Evaluation</h2>
            <span class="version">BELUM TERHUBUNG</span>
        </div>

        <div class="empty-state">
            <div class="empty-icon">🤖</div>
            <strong>Evaluasi model belum tersedia</strong>
            <p>
                Metrik seperti accuracy, precision, recall, dan F1-score
                akan ditampilkan setelah model Machine Learning selesai
                dibuat dan diintegrasikan.
            </p>
        </div>
    </section>

    <section class="panel" id="compare">
        <div class="panel-heading">
            <h2 class="panel-title">⑂ &nbsp; Compare Results</h2>
        </div>

        <div class="empty-state">
            <div class="empty-icon">📈</div>
            <strong>Perbandingan belum tersedia</strong>
            <p>
                Perbandingan hasil analisis akan diaktifkan setelah tersedia
                data dan hasil prediksi yang dapat dibandingkan.
            </p>
        </div>
    </section>

    <div id="results"></div>

    <footer class="footer">
        MindSpace · Sistem Analitik Tingkat Stres Mahasiswa
        <br>
        Hasil analisis bukan pengganti penilaian profesional kesehatan mental.
    </footer>

</main>

</body>
</html>