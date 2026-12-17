{{-- resources/views/user/rekomendasi.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $judulRekomendasi ?? 'Rekomendasi Kesejahteraan' }} | TenangKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
        button { font-family: inherit; }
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
            max-width: 1280px;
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

        /* CARD SECTION */
        .card {
            margin-top: 24px;
            padding: 28px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--surface);
            box-shadow: var(--shadow-sm);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 22px;
        }

        .card-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .header-icon {
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            border-radius: 13px;
            background: #ccfbf1;
            color: var(--primary-dark);
            flex-shrink: 0;
        }

        .card-header h3 {
            margin: 0 0 2px;
            font-size: 17px;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -0.2px;
        }

        .card-header p {
            margin: 0;
            color: var(--text-3);
            font-size: 13px;
        }

        /* STATUS BANNER PREDIKSI TERAKHIR */
        .status-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            padding: 18px 22px;
            border-radius: 16px;
            background: linear-gradient(135deg, #f0fdfa 0%, #f8fafc 100%);
            border: 1px solid var(--border-teal);
            margin-bottom: 24px;
        }

        .status-banner.empty-state {
            background: linear-gradient(135deg, #fffbeb 0%, #fefce8 100%);
            border-color: rgba(245, 158, 11, 0.3);
        }

        .status-info h4 {
            margin: 0 0 4px;
            font-size: 14.5px;
            font-weight: 800;
            color: var(--text);
        }

        .status-info p {
            margin: 0;
            font-size: 13px;
            color: var(--text-2);
            max-width: 680px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 15px;
            border-radius: 30px;
            font-size: 12.5px;
            font-weight: 800;
            white-space: nowrap;
        }
        .badge::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
        }
        .badge-low { color: var(--green); background: var(--green-bg); border: 1px solid rgba(21, 128, 61, 0.2); }
        .badge-medium { color: var(--amber); background: var(--amber-bg); border: 1px solid rgba(180, 83, 9, 0.2); }
        .badge-high { color: var(--red); background: var(--red-bg); border: 1px solid rgba(185, 28, 28, 0.2); }
        .badge-default { color: var(--primary-dark); background: #ccfbf1; border: 1px solid rgba(13, 148, 136, 0.25); }

        /* GRID REKOMENDASI */
        .rec-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .rec-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid var(--border);
            background: #f8fafc;
            transition: all .22s cubic-bezier(.16, 1, .3, 1);
        }

        .rec-item:hover {
            background: #ffffff;
            border-color: rgba(13, 148, 136, 0.35);
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .rec-num {
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: 10px;
            background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 800;
            box-shadow: 0 4px 10px rgba(13, 148, 136, 0.25);
        }

        .rec-body h4 {
            margin: 0 0 4px;
            font-size: 14px;
            font-weight: 800;
            color: var(--text);
        }

        .rec-body p {
            margin: 0;
            color: var(--text-2);
            font-size: 13.5px;
            line-height: 1.65;
            overflow-wrap: anywhere;
        }

        /* EMPTY BOX */
        .empty-box {
            padding: 36px 20px;
            text-align: center;
            border-radius: 16px;
            border: 1.5px dashed rgba(13, 148, 136, 0.28);
            background: #f8fafc;
        }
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
        .empty-box h4 { margin: 0 0 6px; font-size: 16px; font-weight: 800; color: var(--text); }
        .empty-box p { max-width: 460px; margin: 0 auto 18px; color: var(--text-3); font-size: 13px; }

        /* SUPPORT & DISCLAIMER */
        .support-grid {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 20px;
            margin-top: 24px;
        }

        .support-card {
            padding: 24px;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            background: var(--surface);
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }

        .support-icon {
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            border-radius: 13px;
            background: #dbeafe;
            color: #1d4ed8;
            flex-shrink: 0;
        }

        .support-card h3 {
            margin: 0 0 6px;
            font-size: 15.5px;
            font-weight: 800;
            color: var(--text);
        }

        .support-card p {
            margin: 0;
            font-size: 13px;
            color: var(--text-2);
            line-height: 1.7;
        }

        .note-card {
            padding: 22px 24px;
            border-radius: var(--radius);
            border: 1px solid rgba(13, 148, 136, 0.25);
            border-left: 4px solid var(--primary);
            background: #f0fdfa;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .note-icon { color: var(--primary-dark); margin-top: 2px; flex-shrink: 0; }
        .note-card h4 { margin: 0 0 4px; font-size: 14px; font-weight: 800; color: var(--primary-deep); }
        .note-card p { margin: 0; font-size: 12.5px; color: var(--text-2); line-height: 1.7; }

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
        @media (max-width: 1080px) {
            .rec-grid, .support-grid { grid-template-columns: 1fr; }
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
            .topbar .btn { display: none; }
            .card { padding: 20px; }
            .hero-actions { flex-direction: column; width: 100%; }
            .hero-actions .btn { width: 100%; }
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

    $prediksiTerakhir = $prediksiTerakhir ?? null;
    $judulRekomendasi = $judulRekomendasi ?? 'Rekomendasi Kesejahteraan Mahasiswa';

    $rekomendasi = $rekomendasi ?? [];
    if ($rekomendasi instanceof \Illuminate\Support\Collection) {
        $rekomendasi = $rekomendasi->all();
    } elseif ($rekomendasi instanceof \Illuminate\Pagination\AbstractPaginator) {
        $rekomendasi = $rekomendasi->items();
    } elseif (!is_array($rekomendasi)) {
        $rekomendasi = [];
    }

    $hasilTerakhir = $prediksiTerakhir->hasil_prediksi ?? null;
    $kategori = mb_strtolower(trim((string) $hasilTerakhir));

    $kelasKategori = match (true) {
        str_contains($kategori, 'rendah') || str_contains($kategori, 'ringan') || str_contains($kategori, 'stabil') => 'badge-low',
        str_contains($kategori, 'sedang') || str_contains($kategori, 'moderate') => 'badge-medium',
        str_contains($kategori, 'tinggi') || str_contains($kategori, 'berat') => 'badge-high',
        default => 'badge-default',
    };

    $tanggal = \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y');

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
            'heart' => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/>',
            'info' => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
            'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
            'bulb' => '<path d="M9 18h6"/><path d="M10 22h4"/><path d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8 6 6 0 0 0 6 8c0 1 .23 2.23 1.5 3.5A4.61 4.61 0 0 1 8.91 14"/>',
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
            <a href="{{ $routeUrl('statistik-stres') }}" class="{{ request()->routeIs('statistik-stres') ? 'active' : '' }}">
                {!! $icon('chart') !!} Statistik Stres
            </a>
            <a href="{{ $routeUrl('rekomendasi') }}" class="active">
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
                    <h2>Rekomendasi Kesejahteraan</h2>
                    <small>{!! $icon('calendar', 13) !!} {{ $tanggal }}</small>
                </div>
            </div>

            <div>
                <a href="{{ $routeUrl('dashboard.mahasiswa') }}" class="btn btn-outline">
                    {!! $icon('arrow-left', 15) !!} Kembali ke Dashboard
                </a>
            </div>
        </header>

        <main class="container">
            {{-- HERO HEADER --}}
            <section class="hero reveal">
                <div class="hero-content">
                    <span class="hero-chip">
                        <i></i> TENANGKU · PENDAMPING KESEJAHTERAAN
                    </span>

                    <h1>Rekomendasi untuk Kamu</h1>

                    <p>
                        Temukan langkah-langkah praktis yang dipersonalisasi untuk membantu menjaga
                        keseimbangan aktivitas akademik, kesehatan mental, dan kualitas istirahatmu sehari-hari.
                    </p>

                    <div class="hero-actions">
                        <a href="{{ $routeUrl('prediksi.index') }}" class="btn btn-white">
                            {!! $icon('activity', 16) !!} Mulai Prediksi Stres
                        </a>
                        <a href="{{ $routeUrl('kuis.index') }}" class="btn btn-ghost">
                            Kerjakan Kuis Psikologi {!! $icon('arrow', 15) !!}
                        </a>
                    </div>
                </div>

                <div class="hero-art" aria-hidden="true">
                    <svg width="76" height="76" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/>
                        <path d="M5 3v4"/><path d="M3 5h4"/>
                        <path d="M19 17v4"/><path d="M17 19h4"/>
                    </svg>
                </div>
            </section>

            {{-- REKOMENDASI UTAMA --}}
            <section class="card reveal delay-1">
                <div class="card-header">
                    <div class="card-header-left">
                        <div class="header-icon">{!! $icon('bulb', 22) !!}</div>
                        <div>
                            <h3>{{ $judulRekomendasi }}</h3>
                            <p>Saran tindakan berdasarkan hasil evaluasi & prediksi kondisi stres terakhirmu</p>
                        </div>
                    </div>

                    @if ($prediksiTerakhir && $hasilTerakhir)
                        <span class="badge {{ $kelasKategori }}">
                            Tingkat Stres {{ ucfirst($hasilTerakhir) }}
                        </span>
                    @endif
                </div>

                {{-- Status Ringkasan Prediksi --}}
                @if (!$prediksiTerakhir || !$hasilTerakhir)
                    <div class="status-banner empty-state">
                        <div class="status-info">
                            <h4>Belum Ada Hasil Prediksi Terakhir</h4>
                            <p>
                                Sistem belum memiliki riwayat prediksi untuk dipersonalisasi secara spesifik.
                                Namun, kamu tetap dapat menerapkan panduan kebiasaan sehat dasar di bawah ini untuk menjaga keseimbangan mental.
                            </p>
                        </div>
                        <a href="{{ $routeUrl('prediksi.index') }}" class="btn btn-primary">
                            Cek Tingkat Stres {!! $icon('arrow', 15) !!}
                        </a>
                    </div>
                @else
                    <div class="status-banner">
                        <div class="status-info">
                            <h4>Panduan Disesuaikan dengan Kondisi Terakhirmu</h4>
                            <p>
                                Berdasarkan hasil klasifikasi terakhir (<strong>{{ ucfirst($hasilTerakhir) }}</strong>),
                                terapkan langkah-langkah berikut secara bertahap untuk menjaga stabilitas emosional dan fokus belajarmu.
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Daftar Rekomendasi --}}
                @if (count($rekomendasi) > 0)
                    <div class="rec-grid">
                        @foreach ($rekomendasi as $saran)
                            @php
                                $judulItem = is_array($saran) ? ($saran['judul'] ?? 'Langkah ' . $loop->iteration) : 'Langkah ' . $loop->iteration;
                                $deskripsiItem = is_string($saran)
                                    ? $saran
                                    : (is_array($saran) ? ($saran['deskripsi'] ?? $saran['saran'] ?? 'Saran tidak tersedia.') : 'Saran tidak tersedia.');
                            @endphp
                            <article class="rec-item">
                                <div class="rec-num">{{ $loop->iteration }}</div>
                                <div class="rec-body">
                                    <h4>{{ $judulItem }}</h4>
                                    <p>{{ $deskripsiItem }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="empty-box">
                        <div class="empty-icon">{!! $icon('spark', 26) !!}</div>
                        <h4>Rekomendasi Belum Tersedia</h4>
                        <p>
                            Belum ada daftar rekomendasi spesifik dari sistem saat ini.
                            Lakukan prediksi stres atau selesaikan kuis psikologi untuk mendapatkan saran yang sesuai.
                        </p>
                        <a href="{{ $routeUrl('prediksi.index') }}" class="btn btn-primary">
                            Mulai Prediksi Sekarang
                        </a>
                    </div>
                @endif
            </section>

            {{-- DUKUNGAN LANJUTAN & DISCLAIMER --}}
            <div class="support-grid reveal delay-2">
                <section class="support-card">
                    <div class="support-icon">{!! $icon('heart', 22) !!}</div>
                    <div>
                        <h3>Butuh Dukungan Lebih Lanjut?</h3>
                        <p>
                            Jika stres terasa berat, berlangsung lama, atau mulai mengganggu aktivitas perkuliahan sehari-hari,
                            pertimbangkan untuk berbicara dengan konselor kampus, psikolog, atau tenaga profesional.
                            Meminta bantuan adalah langkah positif untuk merawat diri.
                        </p>
                    </div>
                </section>

                <aside class="note-card">
                    <div class="note-icon">{!! $icon('info', 22) !!}</div>
                    <div>
                        <h4>Catatan Penting</h4>
                        <p>
                            Rekomendasi dan hasil prediksi pada TenangKu merupakan informasi pendukung untuk meningkatkan
                            kesadaran diri, <strong>bukan diagnosis medis</strong> atau pengganti konsultasi dengan tenaga profesional.
                        </p>
                    </div>
                </aside>
            </div>

            <footer class="footer">
                © {{ date('Y') }} TenangKu · Sistem Prediksi & Pemantauan Tingkat Stres Mahasiswa
            </footer>
        </main>
    </div>
</div>

<script>
(function () {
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
})();
</script>
</body>
</html>