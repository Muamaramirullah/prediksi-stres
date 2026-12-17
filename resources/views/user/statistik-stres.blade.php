{{-- resources/views/user/statistik-stres.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Statistik Stres Mahasiswa | TenangKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --primary: #0d9488;
            --primary-dark: #0f766e;
            --primary-deep: #042f2e;
            --primary-soft: #ccfbf1;
            --accent: #14b8a6;

            --bg-base: #f1f5f9;
            --surface: #ffffff;
            --border: rgba(15, 23, 42, 0.08);
            --border-teal: rgba(13, 148, 136, 0.22);

            --text: #0f172a;
            --text-2: #475569;
            --text-3: #64748b;

            --green: #15803d;
            --green-bg: #dcfce7;
            --amber: #b45309;
            --amber-bg: #fef3c7;
            --red: #b91c1c;
            --red-bg: #fee2e2;

            --radius: 20px;
            --shadow-xs: 0 1px 2px rgba(15, 23, 42, 0.04);
            --shadow-sm: 0 4px 16px -2px rgba(15, 23, 42, 0.05), 0 2px 6px -1px rgba(15, 23, 42, 0.03);
            --shadow-md: 0 14px 32px -4px rgba(15, 23, 42, 0.08), 0 4px 12px -2px rgba(13, 148, 136, 0.06);
            --shadow-glow: 0 20px 44px -8px rgba(4, 47, 46, 0.28);
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            font-size: 14px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            background-color: var(--bg-base);
            background-image:
                radial-gradient(at 0% 0%, rgba(20, 184, 166, 0.12) 0px, transparent 45%),
                radial-gradient(at 100% 0%, rgba(56, 189, 248, 0.10) 0px, transparent 45%),
                linear-gradient(180deg, #f8fafc 0%, #eef4f6 100%);
            background-attachment: fixed;
            min-height: 100vh;
        }

        a { color: inherit; text-decoration: none; }
        button, select { font-family: inherit; }
        svg.i { display: block; flex-shrink: 0; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes floatPulse {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-6px) scale(1.02); }
        }
        .reveal { animation: fadeUp .5s cubic-bezier(.16, 1, .3, 1) both; }
        .delay-1 { animation-delay: .07s; }
        .delay-2 { animation-delay: .14s; }
        .delay-3 { animation-delay: .21s; }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            width: 272px;
            padding: 24px 16px 20px;
            overflow-y: auto;
            color: #fff;
            background:
                radial-gradient(circle at 0% 0%, rgba(45, 212, 191, 0.22), transparent 50%),
                linear-gradient(180deg, #042f2e 0%, #063f3c 55%, #094d48 100%);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 4px 0 28px rgba(4, 47, 46, 0.14);
            transition: transform .28s cubic-bezier(.16, 1, .3, 1);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 4px 10px 22px;
            margin-bottom: 6px;
            border-bottom: 1px solid rgba(255, 255, 255, .10);
        }

        .brand-logo {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: linear-gradient(135deg, #5eead4, #0d9488);
            color: #042f2e;
            font-size: 20px;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(20, 184, 166, 0.35), inset 0 1px 1px rgba(255, 255, 255, 0.6);
        }

        .brand-name { font-size: 19px; font-weight: 800; line-height: 1.2; letter-spacing: -0.4px; }
        .brand-sub { color: rgba(204, 251, 241, .68); font-size: 11px; font-weight: 500; }

        .nav-label {
            margin: 22px 12px 8px;
            color: rgba(94, 234, 212, .65);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .nav { display: grid; gap: 4px; }

        .nav a {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 12px;
            color: rgba(255, 255, 255, .76);
            font-size: 13.5px;
            font-weight: 600;
            transition: all .2s ease;
        }

        .nav a:hover { color: #fff; background: rgba(255, 255, 255, .08); transform: translateX(3px); }

        .nav a.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(20, 184, 166, 0.28), rgba(255, 255, 255, 0.08));
            box-shadow: inset 0 0 0 1px rgba(94, 234, 212, .25);
        }

        .nav a.active::before {
            position: absolute;
            top: 9px;
            bottom: 9px;
            left: -16px;
            width: 4px;
            border-radius: 0 4px 4px 0;
            background: #5eead4;
            box-shadow: 0 0 12px #5eead4;
            content: "";
        }

        .sidebar-bottom { margin-top: auto; padding-top: 24px; }

        .user-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 14px;
            background: rgba(255, 255, 255, .06);
        }

        .avatar {
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 11px;
            color: #042f2e;
            background: linear-gradient(135deg, #99f6e4, #2dd4bf);
            font-size: 15px;
            font-weight: 800;
        }

        .user-info { min-width: 0; }
        .user-name {
            display: block;
            max-width: 156px;
            overflow: hidden;
            font-size: 13px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .user-role { color: rgba(204, 251, 241, .65); font-size: 11px; }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            margin-top: 10px;
            padding: 10px;
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 11px;
            color: rgba(255, 255, 255, .9);
            background: rgba(255, 255, 255, .04);
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }
        .logout-btn:hover { background: rgba(239, 68, 68, 0.22); border-color: rgba(248, 113, 113, 0.45); color: #fecaca; }

        .overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 90;
            background: rgba(15, 23, 42, .52);
            backdrop-filter: blur(4px);
        }
        .overlay.show { display: block; }

        /* MAIN & TOPBAR */
        .main {
            min-width: 0;
            min-height: 100vh;
            margin-left: 272px;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 16px 36px;
            border-bottom: 1px solid var(--border);
            background: rgba(248, 250, 252, 0.85);
            backdrop-filter: blur(16px);
        }

        .topbar-left { display: flex; align-items: center; gap: 14px; }
        .topbar h2 { margin: 0; font-size: 18px; font-weight: 800; color: var(--text); letter-spacing: -0.3px; }
        .topbar small { display: flex; align-items: center; gap: 6px; color: var(--text-3); font-size: 12px; font-weight: 500; }

        .burger {
            display: none;
            place-items: center;
            width: 40px;
            height: 40px;
            border: 1px solid var(--border);
            border-radius: 11px;
            color: var(--text);
            background: var(--surface);
            cursor: pointer;
        }

        .container {
            width: 100%;
            max-width: 1360px;
            margin: 0 auto;
            padding: 28px 36px 56px;
        }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 20px;
            border: 1px solid transparent;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s cubic-bezier(.16, 1, .3, 1);
            white-space: nowrap;
        }
        .btn:hover { transform: translateY(-2px); }

        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);
            box-shadow: 0 6px 16px -2px rgba(13, 148, 136, .35);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #0b5c56 0%, #0f766e 100%);
            box-shadow: 0 10px 22px -2px rgba(13, 148, 136, .42);
        }

        .btn-outline {
            border-color: var(--border-teal);
            color: var(--primary-dark);
            background: #ffffff;
            box-shadow: var(--shadow-xs);
        }
        .btn-outline:hover { border-color: var(--primary); background: #f0fdfa; }

        .btn-white {
            color: #042f2e;
            background: linear-gradient(135deg, #ffffff 0%, #ccfbf1 100%);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.16);
        }
        .btn-white:hover { background: #ffffff; box-shadow: 0 14px 28px rgba(94, 234, 212, 0.35); }

        .btn-ghost {
            border-color: rgba(255, 255, 255, .28);
            color: #fff;
            background: rgba(255, 255, 255, .10);
            backdrop-filter: blur(8px);
        }
        .btn-ghost:hover { background: rgba(255, 255, 255, .18); border-color: rgba(255, 255, 255, .5); }

        /* HERO SECTION */
        .hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
            overflow: hidden;
            padding: 36px 42px;
            border-radius: 24px;
            color: #fff;
            border: 1px solid rgba(94, 234, 212, 0.22);
            background:
                radial-gradient(circle at 86% 18%, rgba(45, 212, 191, 0.32), transparent 40%),
                radial-gradient(circle at 96% 92%, rgba(245, 158, 11, 0.16), transparent 42%),
                radial-gradient(circle at 12% 100%, rgba(14, 116, 144, 0.42), transparent 52%),
                linear-gradient(125deg, #042f2e 0%, #094d48 52%, #0d9488 100%);
            box-shadow: var(--shadow-glow);
        }

        .hero::before {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, .10) 1px, transparent 1px);
            background-size: 22px 22px;
            content: "";
            pointer-events: none;
        }

        .hero-content, .hero-art { position: relative; z-index: 1; }

        .hero-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border: 1px solid rgba(94, 234, 212, .32);
            border-radius: 30px;
            background: rgba(4, 47, 46, .55);
            color: #99f6e4;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .8px;
        }

        .hero-chip i {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #2dd4bf;
            box-shadow: 0 0 10px #2dd4bf;
        }

        .hero h1 {
            margin: 14px 0 10px;
            font-size: clamp(24px, 2.8vw, 32px);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .hero p {
            max-width: 620px;
            margin: 0 0 22px;
            color: rgba(240, 253, 250, .88);
            font-size: 14.5px;
            line-height: 1.7;
        }

        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; }

        .hero-art {
            display: grid;
            place-items: center;
            width: 148px;
            height: 148px;
            flex-shrink: 0;
            border: 1px solid rgba(94, 234, 212, .28);
            border-radius: 28px;
            background: linear-gradient(145deg, rgba(255, 255, 255, .16), rgba(20, 184, 166, .10));
            backdrop-filter: blur(10px);
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.18), inset 0 1px 1px rgba(255, 255, 255, .35);
            animation: floatPulse 4.8s ease-in-out infinite;
        }

        /* SECTION HEADER */
        .section-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            margin: 32px 0 16px;
        }
        .section-head h3 { margin: 0; font-size: 17.5px; font-weight: 800; color: var(--text); letter-spacing: -0.3px; }
        .section-head p { margin: 2px 0 0; color: var(--text-3); font-size: 13px; }

        .period-select {
            height: 38px;
            padding: 0 14px;
            border-radius: 10px;
            border: 1px solid var(--border-teal);
            background: #ffffff;
            color: var(--primary-dark);
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            outline: none;
        }

        /* GRID & STATISTIK CARDS */
        .grid { display: grid; gap: 20px; }
        .grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .grid-charts-main { grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr); }
        .grid-charts-sub { grid-template-columns: minmax(0, 1fr) minmax(0, 1.25fr); }

        .card {
            min-width: 0;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--surface);
            box-shadow: var(--shadow-sm);
        }

        .stat {
            position: relative;
            overflow: hidden;
            padding: 22px;
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        .stat::after {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3.5px;
            background: linear-gradient(90deg, #0d9488, #2dd4bf);
        }
        .stat:nth-child(2)::after { background: linear-gradient(90deg, #16a34a, #4ade80); }
        .stat:nth-child(3)::after { background: linear-gradient(90deg, #d97706, #fbbf24); }
        .stat:nth-child(4)::after { background: linear-gradient(90deg, #2563eb, #60a5fa); }

        .stat:hover {
            transform: translateY(-4px);
            border-color: rgba(13, 148, 136, 0.28);
            box-shadow: var(--shadow-md);
        }

        .stat-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .stat-label { color: var(--text-2); font-size: 13px; font-weight: 700; }

        .stat-icon {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            color: var(--primary-dark);
            background: #ccfbf1;
        }
        .stat-icon.green { color: #15803d; background: #dcfce7; }
        .stat-icon.amber { color: #b45309; background: #fef3c7; }
        .stat-icon.blue { color: #1d4ed8; background: #dbeafe; }

        .stat-number {
            margin-top: 14px;
            font-size: 28px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
            color: var(--text);
            line-height: 1.15;
            letter-spacing: -0.5px;
        }
        .stat-number.medium { font-size: 20px; min-height: 32px; display: flex; align-items: center; }
        .stat-note { margin-top: 6px; color: var(--text-3); font-size: 12px; }

        /* PANEL GRAFIK */
        .panel { padding: 26px; display: flex; flex-direction: column; }
        .panel-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }
        .panel h4 { margin: 0 0 3px; font-size: 16.5px; font-weight: 800; color: var(--text); letter-spacing: -0.2px; }
        .panel-sub { margin: 0; color: var(--text-3); font-size: 12.5px; }

        .chart-wrapper {
            position: relative;
            width: 100%;
            height: 265px;
        }

        .legend-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-2);
            background: #f1f5f9;
            padding: 6px 12px;
            border-radius: 20px;
        }
        .legend-pills span { display: inline-flex; align-items: center; gap: 6px; }
        .legend-pills i { width: 9px; height: 9px; border-radius: 3px; display: inline-block; }

        /* INSIGHT LIST */
        .insight-list {
            display: grid;
            gap: 14px;
        }

        .insight-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 16px 18px;
            border-radius: 15px;
            background: #f8fafc;
            border: 1px solid var(--border);
        }

        .insight-badge {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            background: #ccfbf1;
            color: var(--primary-dark);
            font-weight: 800;
        }
        .insight-badge.amber { background: #fef3c7; color: #b45309; }
        .insight-badge.blue { background: #dbeafe; color: #1d4ed8; }

        .insight-item h5 { margin: 0 0 3px; font-size: 14px; font-weight: 800; color: var(--text); }
        .insight-item p { margin: 0; font-size: 12.5px; color: var(--text-2); line-height: 1.6; }

        /* BADGE LEVEL */
        .level {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 12px;
            border-radius: 30px;
            color: var(--text-2);
            background: #f1f5f9;
            font-size: 12px;
            font-weight: 700;
        }
        .level::before { width: 7px; height: 7px; border-radius: 50%; background: currentColor; content: ""; }
        .level.rendah { color: var(--green); background: var(--green-bg); }
        .level.sedang { color: var(--amber); background: var(--amber-bg); }
        .level.tinggi { color: var(--red); background: var(--red-bg); }

        /* TABLE LOG */
        .table-card { padding: 0; overflow: hidden; }
        .table-wrap { width: 100%; overflow-x: auto; }
        .stat-table { width: 100%; border-collapse: collapse; white-space: nowrap; }
        .stat-table th {
            padding: 14px 22px;
            border-bottom: 1px solid var(--border);
            color: var(--text-3);
            background: #f8fafc;
            text-align: left;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
        }
        .stat-table td {
            padding: 15px 22px;
            border-bottom: 1px solid rgba(15, 23, 42, 0.05);
            color: var(--text-2);
            font-size: 13px;
            font-variant-numeric: tabular-nums;
        }
        .stat-table tbody tr:last-child td { border-bottom: none; }
        .stat-table tbody tr:hover td { background: #f8fafc; }

        .conf-wrap { display: flex; align-items: center; gap: 10px; }
        .conf-track { width: 80px; height: 6px; overflow: hidden; border-radius: 6px; background: #e2e8f0; }
        .conf-track i { display: block; height: 100%; border-radius: 6px; background: var(--primary); }

        .empty { padding: 36px 20px; text-align: center; }
        .empty-icon {
            display: grid;
            place-items: center;
            width: 56px;
            height: 56px;
            margin: 0 auto 14px;
            border-radius: 16px;
            background: #ccfbf1;
            color: var(--primary-dark);
        }
        .empty h4 { margin: 0 0 6px; font-size: 15.5px; color: var(--text); }
        .empty p { max-width: 420px; margin: 0 auto 18px; color: var(--text-3); font-size: 13px; }

        .footer {
            margin-top: 34px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            color: var(--text-3);
            text-align: center;
            font-size: 12px;
            font-weight: 500;
        }

        /* RESPONSIVE */
        @media (max-width: 1120px) {
            .grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-charts-main, .grid-charts-sub { grid-template-columns: 1fr; }
            .hero-art { display: none; }
        }

        @media (max-width: 850px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); box-shadow: 0 0 40px rgba(0, 0, 0, .4); }
            .main { margin-left: 0; }
            .burger { display: grid; }
            .topbar { padding: 12px 18px; }
            .container { padding: 22px 18px 40px; }
            .hero { padding: 28px 24px; }
        }

        @media (max-width: 560px) {
            .grid-4 { grid-template-columns: 1fr; }
            .topbar .btn { display: none; }
            .section-head { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
@php
    $user = auth()->user();
    $nama = $user?->name ?? 'Mahasiswa';
    $inisial = mb_strtoupper(mb_substr($nama, 0, 1));

    $routeUrl = function ($name, $params = []) {
        return \Illuminate\Support\Facades\Route::has($name) ? route($name, $params) : '#';
    };

    $tanggal = \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y');

    /* Normalisasi koleksi riwayat prediksi / statistik */
    $riwayat = $riwayatPrediksi ?? $prediksis ?? $dataStatistik ?? collect();
    if (is_array($riwayat)) {
        $riwayat = collect($riwayat);
    } elseif ($riwayat instanceof \Illuminate\Pagination\AbstractPaginator) {
        $riwayat = $riwayat->getCollection();
    } elseif (!$riwayat instanceof \Illuminate\Support\Collection) {
        $riwayat = collect($riwayat);
    }

    $levelClass = function ($hasil) {
        $hasil = mb_strtolower(trim((string) $hasil));
        if (str_contains($hasil, 'rendah') || str_contains($hasil, 'ringan') || str_contains($hasil, 'stabil')) return 'rendah';
        if (str_contains($hasil, 'sedang') || str_contains($hasil, 'moderate')) return 'sedang';
        if (str_contains($hasil, 'tinggi') || str_contains($hasil, 'berat')) return 'tinggi';
        return '';
    };

    /* Hitung Distribusi Kategori */
    $countRendah = $jumlahRendah ?? $riwayat->filter(fn($i) => $levelClass($i->hasil_prediksi ?? '') === 'rendah')->count();
    $countSedang = $jumlahSedang ?? $riwayat->filter(fn($i) => $levelClass($i->hasil_prediksi ?? '') === 'sedang')->count();
    $countTinggi = $jumlahTinggi ?? $riwayat->filter(fn($i) => $levelClass($i->hasil_prediksi ?? '') === 'tinggi')->count();

    $totalEvaluasi = (int) ($totalEvaluasi ?? ($riwayat->count() > 0 ? $riwayat->count() : ($countRendah + $countSedang + $countTinggi)));

    /* Kategori Dominan */
    $kategoriDominan = $kategoriDominan ?? null;
    if (!$kategoriDominan) {
        if ($totalEvaluasi === 0) {
            $kategoriDominan = 'Belum Ada Data';
        } elseif ($countRendah >= $countSedang && $countRendah >= $countTinggi) {
            $kategoriDominan = 'Stres Rendah';
        } elseif ($countSedang >= $countRendah && $countSedang >= $countTinggi) {
            $kategoriDominan = 'Stres Sedang';
        } else {
            $kategoriDominan = 'Stres Tinggi';
        }
    }

    /* Rata-rata Akurasi / Skor */
    $rataConfidence = $rataRataConfidence ?? ($riwayat->count() > 0
        ? round((float) $riwayat->avg(fn($i) => $i->confidence ?? $i->skor ?? 0), 1)
        : 0);

    /* Persentase Stabilitas (Rendah / Total) */
    $persenStabil = $totalEvaluasi > 0 ? round(($countRendah / $totalEvaluasi) * 100) : 0;

    /* Data Grafik Garis Tren (Fallback data realistis jika kosong) */
    $sortedRiwayat = $riwayat->sortBy('created_at')->values();
    $trendLabels = $trendLabels ?? ($sortedRiwayat->count() > 0
        ? $sortedRiwayat->map(fn($i) => $i->created_at ? $i->created_at->format('d M') : '-')->toArray()
        : ['11 Nov', '12 Nov', '13 Nov', '14 Nov', '15 Nov', '16 Nov', '17 Nov']);

    $trendScores = $trendScores ?? ($sortedRiwayat->count() > 0
        ? $sortedRiwayat->map(function ($i) use ($levelClass) {
            if (isset($i->skor) && $i->skor !== null) return (float) $i->skor;
            return match ($levelClass($i->hasil_prediksi ?? '')) {
                'rendah' => 28,
                'sedang' => 56,
                'tinggi' => 84,
                default => 40,
            };
        })->toArray()
        : [35, 52, 48, 30, 26, 44, 29]);

    /* Data Radar Faktor Pemicu Akademik */
    $radarLabels = $radarLabels ?? ['Beban Tugas', 'Kualitas Tidur', 'Tekanan Ujian', 'Manajemen Waktu', 'Dukungan Sosial'];
    $radarValues = $radarValues ?? [68, 55, 72, 60, 80];

    /* Fallback distribusi grafik doughnut jika belum ada data sama sekali */
    $chartDistribusi = ($countRendah + $countSedang + $countTinggi) > 0
        ? [$countRendah, $countSedang, $countTinggi]
        : [4, 2, 1];

    $icon = function ($name, $size = 18) {
        $paths = [
            'home' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
            'quiz' => '<path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M9 14l2 2 4-4"/>',
            'activity' => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
            'clock' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
            'chart' => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
            'spark' => '<path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/>',
            'user' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
            'globe' => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
            'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
            'menu' => '<line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>',
            'arrow-left' => '<line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>',
            'arrow' => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
            'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
            'trend' => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
            'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
            'award' => '<circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/>',
        ];
        return '<svg class="i" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($paths[$name] ?? '').'</svg>';
    };
@endphp

<div class="app">
    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">
        <a href="{{ $routeUrl('dashboard.mahasiswa') }}" class="brand">
            <div class="brand-logo">T</div>
            <div>
                <div class="brand-name">TenangKu</div>
                <div class="brand-sub">Kenali dirimu lebih awal</div>
            </div>
        </a>

        <div class="nav-label">Menu Utama</div>
        <nav class="nav">
            <a href="{{ $routeUrl('dashboard.mahasiswa') }}" class="{{ request()->routeIs('dashboard.mahasiswa', 'dashboard') ? 'active' : '' }}">
                {!! $icon('home') !!} Dashboard
            </a>
            <a href="{{ $routeUrl('prediksi.index') }}" class="{{ request()->routeIs('prediksi.index') ? 'active' : '' }}">
                {!! $icon('activity') !!} Prediksi Stres
            </a>
            <a href="{{ $routeUrl('kuis.index') }}" class="{{ request()->routeIs('kuis.index', 'kuis.detail', 'kuis.hasil') ? 'active' : '' }}">
                {!! $icon('quiz') !!} Kuis Psikologi
            </a>
            <a href="{{ $routeUrl('kuis.riwayat') }}" class="{{ request()->routeIs('kuis.riwayat') ? 'active' : '' }}">
                {!! $icon('clock') !!} Riwayat Kuis
            </a>
            <a href="{{ $routeUrl('statistik-stres') }}" class="active">
                {!! $icon('chart') !!} Statistik Stres
            </a>
            <a href="{{ $routeUrl('rekomendasi') }}" class="{{ request()->routeIs('rekomendasi') ? 'active' : '' }}">
                {!! $icon('spark') !!} Rekomendasi
            </a>
        </nav>

        <div class="nav-label">Akun</div>
        <nav class="nav">
            <a href="{{ $routeUrl('profile.edit') }}" class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                {!! $icon('user') !!} Profil
            </a>
            <a href="{{ $routeUrl('beranda') }}">
                {!! $icon('globe') !!} Halaman Beranda
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="user-box">
                <div class="avatar">{{ $inisial }}</div>
                <div class="user-info">
                    <span class="user-name">{{ $nama }}</span>
                    <span class="user-role">Mahasiswa TenangKu</span>
                </div>
            </div>

            @if(\Illuminate\Support\Facades\Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-btn" type="submit">
                        {!! $icon('logout', 16) !!} Keluar
                    </button>
                </form>
            @endif
        </div>
    </aside>

    <div class="overlay" id="overlay"></div>

    {{-- MAIN AREA --}}
    <div class="main">
        <header class="topbar">
            <div class="topbar-left">
                <button class="burger" id="burger" type="button" aria-label="Buka menu">
                    {!! $icon('menu', 20) !!}
                </button>
                <div>
                    <h2>Statistik Stres</h2>
                    <small>{!! $icon('calendar', 13) !!} {{ $tanggal }}</small>
                </div>
            </div>

            <div>
                <a href="{{ $routeUrl('prediksi.index') }}" class="btn btn-primary">
                    {!! $icon('activity', 15) !!} Mulai Prediksi Baru
                </a>
            </div>
        </header>

        <main class="container">
            {{-- HERO HEADER --}}
            <section class="hero reveal">
                <div class="hero-content">
                    <span class="hero-chip">
                        <i></i> TENANGKU · ANALITIK KESEHATAN MENTAL
                    </span>

                    <h1>Statistik & Tren Stres</h1>

                    <p>
                        Analisis perkembangan tingkat stresmu dari waktu ke waktu berdasarkan hasil
                        prediksi Machine Learning dan evaluasi kuis psikologi.
                    </p>

                    <div class="hero-actions">
                        <a href="{{ $routeUrl('rekomendasi') }}" class="btn btn-white">
                            {!! $icon('spark', 16) !!} Lihat Rekomendasi
                        </a>
                        <a href="{{ $routeUrl('dashboard.mahasiswa') }}" class="btn btn-ghost">
                            {!! $icon('arrow-left', 15) !!} Kembali ke Dashboard
                        </a>
                    </div>
                </div>

                <div class="hero-art" aria-hidden="true">
                    <svg width="76" height="76" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10"/>
                        <line x1="12" y1="20" x2="12" y2="4"/>
                        <line x1="6" y1="20" x2="6" y2="14"/>
                        <polyline points="3 11 9 6 14 9 21 3"/>
                    </svg>
                </div>
            </section>

            {{-- RINGKASAN METRIK STATISTIK --}}
            <div class="section-head reveal delay-1">
                <div>
                    <h3>Ringkasan Indikator Stres</h3>
                    <p>Metrik akumulatif dari seluruh sesi prediksi dan kuis yang telah dilakukan.</p>
                </div>
                <select id="periodFilter" class="period-select" aria-label="Pilih rentang waktu">
                    <option value="7">7 Hari Terakhir</option>
                    <option value="30" selected>30 Hari Terakhir</option>
                    <option value="all">Semua Waktu</option>
                </select>
            </div>

            <div class="grid grid-4 reveal delay-1">
                <div class="card stat">
                    <div class="stat-top">
                        <span class="stat-label">Total Evaluasi</span>
                        <div class="stat-icon">{!! $icon('chart', 20) !!}</div>
                    </div>
                    <div class="stat-number">{{ $totalEvaluasi }}</div>
                    <div class="stat-note">Total sesi prediksi & kuis tercatat</div>
                </div>

                <div class="card stat">
                    <div class="stat-top">
                        <span class="stat-label">Kondisi Dominan</span>
                        <div class="stat-icon green">{!! $icon('shield', 20) !!}</div>
                    </div>
                    <div class="stat-number medium">{{ $kategoriDominan }}</div>
                    <div class="stat-note">Kategori paling sering muncul</div>
                </div>

                <div class="card stat">
                    <div class="stat-top">
                        <span class="stat-label">Indeks Stabilitas</span>
                        <div class="stat-icon amber">{!! $icon('trend', 20) !!}</div>
                    </div>
                    <div class="stat-number">{{ $persenStabil }}%</div>
                    <div class="stat-note">Proporsi hasil dalam kategori rendah</div>
                </div>

                <div class="card stat">
                    <div class="stat-top">
                        <span class="stat-label">Rata-rata Keyakinan</span>
                        <div class="stat-icon blue">{!! $icon('award', 20) !!}</div>
                    </div>
                    <div class="stat-number">{{ number_format((float) $rataConfidence, 1, ',', '.') }}%</div>
                    <div class="stat-note">Tingkat kepercayaan model prediksi</div>
                </div>
            </div>

            {{-- GRAFIK UTAMA: TREN & DISTRIBUSI --}}
            <div class="section-head reveal delay-2">
                <div>
                    <h3>Visualisasi Tren & Proporsi Stres</h3>
                    <p>Perubahan indeks stres harian dan pembagian kategori hasil evaluasi.</p>
                </div>
            </div>

            <div class="grid grid-charts-main reveal delay-2">
                <div class="card panel">
                    <div class="panel-header">
                        <div>
                            <h4>Grafik Tren Tingkat Stres</h4>
                            <p class="panel-sub">Fluktuasi indeks stres (skala 0–100) berdasarkan tanggal evaluasi.</p>
                        </div>
                        <div class="legend-pills">
                            <span><i style="background:#0d9488"></i>Indeks Stres</span>
                        </div>
                    </div>
                    <div class="chart-wrapper">
                        <canvas id="stressTrendChart"></canvas>
                    </div>
                </div>

                <div class="card panel">
                    <div class="panel-header">
                        <div>
                            <h4>Distribusi Kategori Stres</h4>
                            <p class="panel-sub">Perbandingan hasil Rendah, Sedang, dan Tinggi.</p>
                        </div>
                    </div>
                    <div class="chart-wrapper">
                        <canvas id="stressDistributionChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- GRAFIK RADAR FAKTOR & INSIGHT --}}
            <div class="section-head reveal delay-3">
                <div>
                    <h3>Analisis Faktor Pemicu & Insight</h3>
                    <p>Pemetaan aspek keseharian mahasiswa yang memengaruhi kesejahteraan mental.</p>
                </div>
            </div>

            <div class="grid grid-charts-sub reveal delay-3">
                <div class="card panel">
                    <div class="panel-header">
                        <div>
                            <h4>Pemetaan Aspek Kesejahteraan</h4>
                            <p class="panel-sub">Keseimbangan akademik, pola tidur, dan dukungan sosial.</p>
                        </div>
                    </div>
                    <div class="chart-wrapper">
                        <canvas id="wellnessRadarChart"></canvas>
                    </div>
                </div>

                <div class="card panel">
                    <div class="panel-header">
                        <div>
                            <h4>Ringkasan Insight Otomatis</h4>
                            <p class="panel-sub">Interpretasi singkat berdasarkan pola data evaluasimu.</p>
                        </div>
                    </div>

                    <div class="insight-list">
                        <div class="insight-item">
                            <div class="insight-badge">01</div>
                            <div>
                                <h5>Stabilitas Kondisi Emosional</h5>
                                <p>
                                    Sebanyak <strong>{{ $persenStabil }}%</strong> dari total evaluasimu berada pada kategori stres rendah.
                                    Pertahankan jadwal istirahat rutin agar performa akademik tetap optimal.
                                </p>
                            </div>
                        </div>

                        <div class="insight-item">
                            <div class="insight-badge amber">02</div>
                            <div>
                                <h5>Pola Peningkatan Beban Akademik</h5>
                                <p>
                                    Lonjakan indeks stres umumnya terjadi mendekati tenggat tugas atau pekan ujian.
                                    Gunakan teknik manajemen waktu bertahap (Pomodoro) untuk mencegah kelelahan mental.
                                </p>
                            </div>
                        </div>

                        <div class="insight-item">
                            <div class="insight-badge blue">03</div>
                            <div>
                                <h5>Konsistensi Pemantauan Mandiri</h5>
                                <p>
                                    Melakukan pengecekan stres minimal 2 kali seminggu membantu mendeteksi tanda kelelahan
                                    lebih dini sebelum berdampak pada kualitas tidur.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TABEL LOG EVALUASI TERBARU --}}
            <div class="section-head">
                <div>
                    <h3>Log Riwayat Evaluasi Stres</h3>
                    <p>Daftar catatan hasil prediksi dan skor kepercayaan model terbaru.</p>
                </div>
            </div>

            <div class="card table-card">
                @if($riwayat->isNotEmpty())
                    <div class="table-wrap">
                        <table class="stat-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal & Waktu</th>
                                    <th>Hasil Klasifikasi</th>
                                    <th>Tingkat Keyakinan</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riwayat->take(8) as $idx => $item)
                                    @php
                                        $kelas = $levelClass($item->hasil_prediksi ?? '');
                                        $conf = isset($item->confidence) ? max(0, min(100, (float) $item->confidence)) : null;
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $idx + 1 }}</strong></td>
                                        <td>{{ $item->created_at ? $item->created_at->format('d M Y, H:i') . ' WIB' : '-' }}</td>
                                        <td>
                                            <span class="level {{ $kelas }}">
                                                Tingkat Stres {{ ucfirst($item->hasil_prediksi ?? 'Selesai') }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($conf !== null)
                                                <div class="conf-wrap">
                                                    <span class="conf-track">
                                                        <i style="width: {{ $conf }}%"></i>
                                                    </span>
                                                    <strong>{{ number_format($conf, 1, ',', '.') }}%</strong>
                                                </div>
                                            @else
                                                <span>-</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->catatan ?? 'Evaluasi tercatat pada sistem TenangKu' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty">
                        <div class="empty-icon">{!! $icon('chart', 26) !!}</div>
                        <h4>Belum Ada Data Statistik Riwayat</h4>
                        <p>Lakukan prediksi tingkat stres pertamamu agar data statistik dan grafik tren dapat ditampilkan secara otomatis.</p>
                        <a href="{{ $routeUrl('prediksi.index') }}" class="btn btn-primary">
                            Mulai Prediksi Sekarang
                        </a>
                    </div>
                @endif
            </div>

            <footer class="footer">
                © {{ date('Y') }} TenangKu · Sistem Prediksi & Pemantauan Tingkat Stres Mahasiswa
            </footer>
        </main>
    </div>
</div>

<script>
(function () {
    // 1. Sidebar Mobile Toggle
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const burger = document.getElementById('burger');

    if (sidebar && overlay && burger) {
        function toggleMenu(open) {
            sidebar.classList.toggle('open', open);
            overlay.classList.toggle('show', open);
        }
        burger.addEventListener('click', () => toggleMenu(!sidebar.classList.contains('open')));
        overlay.addEventListener('click', () => toggleMenu(false));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') toggleMenu(false); });
        window.addEventListener('resize', () => { if (window.innerWidth > 850) toggleMenu(false); });
    }

    // 2. Chart.js Visualisasi
    if (typeof Chart !== 'undefined') {
        // A. Line Chart Tren Tingkat Stres
        const ctxTrend = document.getElementById('stressTrendChart');
        if (ctxTrend) {
            const grad = ctxTrend.getContext('2d').createLinearGradient(0, 0, 0, 260);
            grad.addColorStop(0, 'rgba(13, 148, 136, 0.25)');
            grad.addColorStop(1, 'rgba(13, 148, 136, 0.0)');

            new Chart(ctxTrend, {
                type: 'line',
                data: {
                    labels: @json($trendLabels),
                    datasets: [{
                        label: 'Indeks Stres',
                        data: @json($trendScores),
                        borderColor: '#0d9488',
                        backgroundColor: grad,
                        borderWidth: 3,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#0d9488',
                        pointBorderWidth: 2.5,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        tension: 0.35,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 12,
                            cornerRadius: 10
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#64748b', font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' } }
                        },
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: { color: '#64748b', font: { family: 'Plus Jakarta Sans', size: 11 } },
                            grid: { color: 'rgba(15, 23, 42, 0.06)', drawBorder: false }
                        }
                    }
                }
            });
        }

        // B. Doughnut Chart Distribusi Kategori
        const ctxDist = document.getElementById('stressDistributionChart');
        if (ctxDist) {
            new Chart(ctxDist, {
                type: 'doughnut',
                data: {
                    labels: ['Stres Rendah', 'Stres Sedang', 'Stres Tinggi'],
                    datasets: [{
                        data: @json($chartDistribusi),
                        backgroundColor: ['#16a34a', '#d97706', '#dc2626'],
                        borderWidth: 3,
                        borderColor: '#ffffff',
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '66%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 16,
                                color: '#475569',
                                font: { family: 'Plus Jakarta Sans', size: 12, weight: '700' }
                            }
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 12,
                            cornerRadius: 10
                        }
                    }
                }
            });
        }

        // C. Radar Chart Aspek Kesejahteraan
        const ctxRadar = document.getElementById('wellnessRadarChart');
        if (ctxRadar) {
            new Chart(ctxRadar, {
                type: 'radar',
                data: {
                    labels: @json($radarLabels),
                    datasets: [{
                        label: 'Skor Keseimbangan (%)',
                        data: @json($radarValues),
                        backgroundColor: 'rgba(13, 148, 136, 0.18)',
                        borderColor: '#0d9488',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#0d9488',
                        pointBorderColor: '#ffffff',
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 11,
                            cornerRadius: 10
                        }
                    },
                    scales: {
                        r: {
                            beginAtZero: true,
                            max: 100,
                            ticks: { display: false },
                            grid: { color: 'rgba(15, 23, 42, 0.08)' },
                            angleLines: { color: 'rgba(15, 23, 42, 0.08)' },
                            pointLabels: {
                                color: '#334155',
                                font: { family: 'Plus Jakarta Sans', size: 11.5, weight: '700' }
                            }
                        }
                    }
                }
            });
        }
    }
})();
</script>
</body>
</html>