
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Pengguna | TenangKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: #f3f7f8;
            color: #1b2f3b;
            font-size: 14px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        a { text-decoration: none; color: inherit; }
        h1, h2, h3, h4, p { margin: 0; }

        svg.i {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        /* LAYOUT */
        .app { display: flex; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 272px;
            display: flex;
            flex-direction: column;
            padding: 24px 16px 20px;
            background: linear-gradient(180deg, #0a4f4a 0%, #0d6b64 60%, #0f766e 100%);
            color: #fff;
            z-index: 60;
            overflow-y: auto;
            transition: transform .28s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 10px 22px;
            margin-bottom: 8px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: #fff;
            color: #0f766e;
        }

        .brand-name { font-size: 19px; font-weight: 800; letter-spacing: -.4px; }
        .brand-sub { font-size: 10.5px; color: rgba(255,255,255,.6); margin-top: -2px; }

        .nav-label {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: rgba(255,255,255,.45);
            padding: 18px 12px 8px;
        }

        .nav {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 13px;
            font-size: 13.5px;
            font-weight: 600;
            color: rgba(255,255,255,.78);
            transition: background .18s, color .18s;
        }

        .nav a:hover { background: rgba(255,255,255,.09); color: #fff; }

        .nav a.active {
            background: #fff;
            color: #0f766e;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(0,0,0,.15);
        }

        .sidebar-bottom { margin-top: auto; padding-top: 18px; }

        .user-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 15px;
            background: rgba(255,255,255,.09);
            border: 1px solid rgba(255,255,255,.1);
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: #fff;
            color: #0f766e;
            font-weight: 800;
            font-size: 17px;
            flex-shrink: 0;
        }

        .user-box strong {
            display: block;
            font-size: 13px;
            line-height: 1.3;
            max-width: 140px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-box span { font-size: 11px; color: rgba(255,255,255,.6); }

        .logout-btn {
            width: 100%;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,.22);
            background: transparent;
            color: #fff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .logout-btn:hover { background: rgba(255,255,255,.12); }

        .overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(10,30,36,.5);
            z-index: 50;
        }

        /* MAIN */
        .main { flex: 1; min-width: 0; margin-left: 272px; }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 40;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 16px 32px;
            background: rgba(243,247,248,.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e3eaed;
        }

        .topbar-left { display: flex; align-items: center; gap: 14px; }
        .topbar h2 { font-size: 18px; font-weight: 800; letter-spacing: -.3px; }
        .topbar small { display: block; font-size: 12px; color: #7d8d96; }

        .burger {
            display: none;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 1px solid #e0e8eb;
            background: #fff;
            color: #1b2f3b;
            place-items: center;
            cursor: pointer;
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 28px 32px 56px;
        }

        /* BUTTON */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 12px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform .18s, box-shadow .18s, background .18s;
        }

        .btn:hover { transform: translateY(-2px); }
        .btn-primary { background: #0f766e; color: #fff; box-shadow: 0 8px 18px rgba(15,118,110,.25); }
        .btn-primary:hover { background: #0c625b; }
        .btn-white { background: #fff; color: #0f766e; }
        .btn-ghost { color: #fff; border-color: rgba(255,255,255,.5); }
        .btn-ghost:hover { background: rgba(255,255,255,.13); }
        .btn-line { background: #fff; color: #1b2f3b; border-color: #dfe8eb; }
        .btn-line:hover { border-color: #9fd6cd; color: #0f766e; }

        /* HERO */
        .hero {
            position: relative;
            overflow: hidden;
            padding: 40px;
            border-radius: 26px;
            color: #fff;
            background: linear-gradient(120deg, #0a4f4a 0%, #0f766e 50%, #17a398 100%);
            box-shadow: 0 18px 40px rgba(15,118,110,.22);
        }

        .hero::before, .hero::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.08);
            pointer-events: none;
        }

        .hero::before { width: 300px; height: 300px; right: -80px; top: -120px; }
        .hero::after { width: 190px; height: 190px; right: 150px; bottom: -110px; }
        .hero > * { position: relative; z-index: 1; }

        .hero-chip {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .7px;
            background: rgba(255,255,255,.16);
            border: 1px solid rgba(255,255,255,.22);
        }

        .hero h1 {
            font-size: clamp(26px,4vw,36px);
            font-weight: 800;
            letter-spacing: -.9px;
            margin: 16px 0 10px;
            color: #fff;
        }

        .hero p {
            max-width: 560px;
            font-size: 14.5px;
            line-height: 1.85;
            color: rgba(255,255,255,.9);
            margin-bottom: 26px;
        }

        .hero-actions { display: flex; flex-wrap: wrap; gap: 10px; }

        /* SECTION */
        .sec-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            margin: 36px 0 16px;
        }

        .sec-head h3 { font-size: 18px; font-weight: 800; letter-spacing: -.3px; }
        .sec-head p { font-size: 12.5px; color: #7d8d96; margin-top: 3px; }
        .sec-head > a { font-size: 12.5px; font-weight: 800; color: #0f766e; white-space: nowrap; }
        .sec-head > a:hover { text-decoration: underline; }

        /* GRID & CARD */
        .grid { display: grid; gap: 18px; }
        .g4 { grid-template-columns: repeat(4,minmax(0,1fr)); }
        .g3 { grid-template-columns: repeat(3,minmax(0,1fr)); }
        .g-split { grid-template-columns: minmax(0,5fr) minmax(0,7fr); }

        .card {
            background: #fff;
            border: 1px solid #e6edf0;
            border-radius: 20px;
            box-shadow: 0 6px 22px rgba(27,47,59,.05);
        }

        /* STAT */
        .stat { padding: 22px; min-width: 0; }
        .stat-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .stat-label { font-size: 12.5px; font-weight: 700; color: #6c7d87; }
        .stat-ico { width: 44px; height: 44px; border-radius: 13px; display: grid; place-items: center; flex-shrink: 0; }
        .c-teal { background: #e0f5f1; color: #0f766e; }
        .c-blue { background: #e6eeff; color: #3b63d6; }
        .c-pink { background: #ffe8ee; color: #d6456b; }
        .c-orange { background: #fff0dc; color: #d9780a; }

        .stat-num {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -.8px;
            margin: 18px 0 3px;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .stat-num.sm {
            font-size: 18px;
            letter-spacing: -.2px;
            margin: 22px 0 8px;
            min-height: 36px;
            display: flex;
            align-items: center;
        }

        .stat-note { font-size: 11.5px; color: #94a3ab; }

        .level {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            background: #edf1f3;
            color: #5b6c76;
        }

        .level.rendah { background: #dff5e8; color: #17803f; }
        .level.sedang { background: #fff2d6; color: #a56a00; }
        .level.tinggi { background: #ffe2e2; color: #c0392b; }

        /* LATEST & CHART */
        .panel { padding: 26px; height: 100%; min-width: 0; }
        .latest-row { display: flex; align-items: center; gap: 18px; }

        .latest-ico {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: #e0f5f1;
            color: #0f766e;
            flex-shrink: 0;
        }

        .latest-row h4 { font-size: 15.5px; font-weight: 800; }
        .latest-row small { display: block; color: #7d8d96; font-size: 12px; margin: 2px 0 10px; }
        .panel-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 24px; }
        .chart-box { position: relative; height: 270px; }

        .empty { text-align: center; padding: 26px 10px; }
        .empty .ico {
            width: 70px;
            height: 70px;
            margin: 0 auto 16px;
            border-radius: 22px;
            display: grid;
            place-items: center;
            background: #e0f5f1;
            color: #0f766e;
        }

        .empty .ico svg.i { width: 30px; height: 30px; }
        .empty h4 { font-size: 15.5px; font-weight: 800; }
        .empty p { font-size: 12.5px; color: #7d8d96; line-height: 1.8; max-width: 380px; margin: 8px auto 20px; }

        /* RIWAYAT PREDIKSI */
        .history-panel { padding: 24px; overflow: hidden; }
        .history-table-wrap { width: 100%; overflow-x: auto; margin-top: 8px; }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            white-space: nowrap;
        }

        .history-table th {
            padding: 14px 16px;
            background: #f3f8f8;
            color: #6c7d87;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .history-table th:first-child { border-radius: 10px 0 0 10px; }
        .history-table th:last-child { border-radius: 0 10px 10px 0; }

        .history-table td {
            padding: 16px;
            border-bottom: 1px solid #edf1f3;
            font-size: 12.5px;
            color: #435761;
        }

        .history-table tbody tr:hover { background: #f8fbfb; }
        .history-table tbody tr:last-child td { border-bottom: none; }
        .history-date { font-weight: 700; color: #1b2f3b; }
        .history-time { display: block; margin-top: 3px; font-size: 11px; color: #94a3ab; }
        .confidence { font-weight: 800; color: #0f766e; }

        .history-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid #edf1f3;
        }

        .history-footer p { font-size: 12px; color: #7d8d96; }

        /* FEATURE */
        .feature {
            display: block;
            padding: 24px;
            height: 100%;
            transition: transform .25s, box-shadow .25s, border-color .25s;
        }

        .feature:hover { transform: translateY(-5px); border-color: #a9ddd4; box-shadow: 0 16px 34px rgba(27,47,59,.09); }
        .feature .ico { width: 52px; height: 52px; border-radius: 15px; display: grid; place-items: center; margin-bottom: 18px; }
        .feature h4 { font-size: 15.5px; font-weight: 800; margin-bottom: 8px; }
        .feature p { font-size: 12.5px; color: #7d8d96; line-height: 1.8; margin-bottom: 16px; }
        .feature .go { font-size: 12.5px; font-weight: 800; color: #0f766e; }

        /* TIPS */
        .tip { display: flex; gap: 14px; padding: 20px; height: 100%; align-items: flex-start; }
        .tip .ico { width: 44px; height: 44px; border-radius: 13px; display: grid; place-items: center; flex-shrink: 0; }
        .tip h4 { font-size: 14px; font-weight: 800; margin-bottom: 3px; }
        .tip p { font-size: 12.5px; color: #7d8d96; line-height: 1.7; }

        /* DISCLAIMER */
        .note {
            display: flex;
            gap: 16px;
            align-items: flex-start;
            margin-top: 32px;
            padding: 22px 24px;
            border-radius: 20px;
            background: #eef9f6;
            border: 1px solid #d6ece6;
        }

        .note .ico {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            background: #fff;
            color: #0f766e;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .note h4 { font-size: 14.5px; font-weight: 800; margin-bottom: 5px; }
        .note p { font-size: 12.5px; line-height: 1.8; color: #5d7a74; }
        .footer { text-align: center; font-size: 12px; color: #98a6ad; margin-top: 34px; }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .g4 { grid-template-columns: repeat(2,minmax(0,1fr)); }
            .g-split { grid-template-columns: 1fr; }
        }

        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); box-shadow: 0 0 60px rgba(0,0,0,.35); }
            .overlay.show { display: block; }
            .main { margin-left: 0; }
            .burger { display: grid; }
            .topbar { padding: 14px 20px; }
            .container { padding: 22px 20px 48px; }
            .g3 { grid-template-columns: 1fr; }
        }

        @media (max-width: 575px) {
            .g4 { grid-template-columns: 1fr; }
            .hero { padding: 28px 22px; border-radius: 22px; }
            .topbar .btn { display: none; }
            .panel { padding: 20px; }
            .chart-box { height: 220px; }
            .latest-row { flex-direction: column; align-items: flex-start; }
            .history-panel { padding: 16px; }
            .history-table th, .history-table td { padding: 12px; }
            .history-footer { align-items: flex-start; flex-direction: column; }
            .sec-head { align-items: flex-start; }
            .note { padding: 18px; }
        }
    </style>
</head>

<body>
@php
    $user = auth()->user();
    $nama = $user->name ?? 'Teman';
    $inisial = strtoupper(mb_substr($nama, 0, 1));

    // Mencegah error bila route fitur tambahan belum dibuat.
    $go = fn ($name) => \Illuminate\Support\Facades\Route::has($name)
        ? route($name)
        : '#';

    $svg = fn ($p) => '<svg class="i" viewBox="0 0 24 24" aria-hidden="true">' . $p . '</svg>';

    $ic = [
        'home' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'quiz' => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>',
        'result' => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
        'history' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'stat' => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
        'bulb' => '<path d="M9 18h6"/><path d="M10 22h4"/><path d="M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.2 1 2V17h6v-.3c0-.8.4-1.5 1-2A7 7 0 0 0 12 2z"/>',
        'user' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'settings' => '<line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
        'menu' => '<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>',
        'pulse' => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
        'book' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
        'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
        'heart' => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
        'check' => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
        'moon' => '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>',
        'layers' => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
        'chat' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
    ];

    $groups = [
        'Menu Utama' => [
            ['key' => 'home', 'label' => 'Beranda', 'route' => 'dashboard', 'match' => ['dashboard', 'dashboard.*', 'user.dashboard']],
            ['key' => 'quiz', 'label' => 'Quiz Prediksi Stres', 'route' => 'prediksi.index', 'match' => ['prediksi.index', 'prediksi.store']],
            ['key' => 'result', 'label' => 'Hasil Prediksi', 'route' => 'prediksi.hasil', 'match' => ['prediksi.hasil']],
            ['key' => 'history', 'label' => 'Riwayat Quiz', 'route' => 'prediksi.riwayat', 'match' => ['prediksi.riwayat']],
            ['key' => 'stat', 'label' => 'Statistik Stres', 'route' => 'statistik.index', 'match' => ['statistik.*']],
            ['key' => 'bulb', 'label' => 'Rekomendasi', 'route' => 'rekomendasi.index', 'match' => ['rekomendasi.*']],
        ],
        'Akun' => [
            ['key' => 'user', 'label' => 'Profil', 'route' => 'profil.index', 'match' => ['profil.*']],
            ['key' => 'settings', 'label' => 'Pengaturan', 'route' => 'pengaturan.index', 'match' => ['pengaturan.*']],
        ],
    ];

    $activeKey = 'home';

    foreach ($groups as $items) {
        foreach ($items as $m) {
            if ($m['key'] !== 'home' && request()->routeIs(...$m['match'])) {
                $activeKey = $m['key'];
            }
        }
    }

    $levelClass = function ($teks) {
        $t = strtolower((string) $teks);

        if (str_contains($t, 'rendah') || str_contains($t, 'ringan')) {
            return 'rendah';
        }

        if (str_contains($t, 'sedang')) {
            return 'sedang';
        }

        if (str_contains($t, 'tinggi') || str_contains($t, 'berat')) {
            return 'tinggi';
        }

        return '';
    };

    $terakhir = $prediksiTerakhir ?? null;
    $totalPrediksi = $totalPrediksi ?? 0;

    // Mendukung collection atau array agar view lebih tahan terhadap
    // perbedaan cara controller mengirimkan data.
    $riwayatPrediksi = $riwayatPrediksi ?? collect();

    if (is_array($riwayatPrediksi)) {
        $riwayatPrediksi = collect($riwayatPrediksi);
    }

    $grafikLabel = $grafikLabel ?? [];
    $grafikNilai = $grafikNilai ?? [];

    $tanggal = \Carbon\Carbon::now()
        ->locale('id')
        ->translatedFormat('l, d F Y');
@endphp

<div class="app">

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar" aria-label="Menu dashboard">
        <a href="{{ $go('dashboard') }}" class="brand">
            <div class="brand-logo">{!! $svg($ic['pulse']) !!}</div>
            <div>
                <div class="brand-name">TenangKu</div>
                <div class="brand-sub">Ruang peduli diri</div>
            </div>
        </a>

        @foreach ($groups as $judul => $items)
            <div class="nav-label">{{ $judul }}</div>

            <ul class="nav">
                @foreach ($items as $m)
                    @php $aktif = $activeKey === $m['key']; @endphp
                    <li>
                        <a href="{{ $go($m['route']) }}"
                           class="{{ $aktif ? 'active' : '' }}"
                           @if($aktif) aria-current="page" @endif>
                            {!! $svg($ic[$m['key']]) !!}
                            <span>{{ $m['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endforeach

        <div class="sidebar-bottom">
            <div class="user-box">
                <div class="avatar">{{ $inisial }}</div>
                <div>
                    <strong>{{ $nama }}</strong>
                    <span>Pengguna TenangKu</span>
                </div>
            </div>

            @if (\Illuminate\Support\Facades\Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        {!! $svg($ic['logout']) !!} Keluar
                    </button>
                </form>
            @endif
        </div>
    </aside>

    <div class="overlay" id="overlay"></div>

    {{-- MAIN --}}
    <div class="main">
        <header class="topbar">
            <div class="topbar-left">
                <button class="burger" id="burger" type="button" aria-label="Buka menu">
                    {!! $svg($ic['menu']) !!}
                </button>

                <div>
                    <h2>Dashboard</h2>
                    <small>{{ $tanggal }}</small>
                </div>
            </div>

            <a href="{{ $go('prediksi.index') }}" class="btn btn-primary">
                {!! $svg($ic['quiz']) !!} Mulai Prediksi
            </a>
        </header>

        <main class="container">

            {{-- HERO --}}
            <section class="hero">
                <span class="hero-chip">TENANGKU · RUANG PEDULI DIRI</span>

                <h1>Halo, {{ $nama }}! 👋</h1>

                <p>
                    Selamat datang di ruang pribadimu. Kenali kondisi dirimu,
                    pahami faktor yang memengaruhi stres, dan mulai bangun
                    kebiasaan yang lebih sehat secara bertahap.
                </p>

                <div class="hero-actions">
                    <a href="{{ $go('prediksi.index') }}" class="btn btn-white">
                        {!! $svg($ic['quiz']) !!} Mulai Quiz Prediksi
                    </a>

                    <a href="{{ $go('prediksi.riwayat') }}" class="btn btn-ghost">
                        {!! $svg($ic['history']) !!} Riwayat Quiz
                    </a>
                </div>
            </section>

            {{-- RINGKASAN --}}
            <div class="sec-head">
                <div>
                    <h3>Ringkasan Aktivitas</h3>
                    <p>Gambaran singkat aktivitasmu di TenangKu.</p>
                </div>
            </div>

            <div class="grid g4">
                <div class="card stat">
                    <div class="stat-top">
                        <span class="stat-label">Total Quiz</span>
                        <div class="stat-ico c-teal">{!! $svg($ic['result']) !!}</div>
                    </div>

                    <div class="stat-num">{{ $totalPrediksi }}</div>
                    <div class="stat-note">Prediksi yang tercatat di akunmu</div>
                </div>

                <div class="card stat">
                    <div class="stat-top">
                        <span class="stat-label">Quiz Terakhir</span>
                        <div class="stat-ico c-blue">{!! $svg($ic['calendar']) !!}</div>
                    </div>

                    <div class="stat-num sm">
                        {{ $terakhir && $terakhir->created_at
                            ? $terakhir->created_at->format('d M Y')
                            : 'Belum ada' }}
                    </div>

                    <div class="stat-note">Tanggal prediksi terakhirmu</div>
                </div>

                <div class="card stat">
                    <div class="stat-top">
                        <span class="stat-label">Tingkat Stres Terakhir</span>
                        <div class="stat-ico c-pink">{!! $svg($ic['heart']) !!}</div>
                    </div>

                    <div class="stat-num sm">
                        @if($terakhir && $terakhir->hasil_prediksi)
                            <span class="level {{ $levelClass($terakhir->hasil_prediksi) }}">
                                {{ $terakhir->hasil_prediksi }}
                            </span>
                        @else
                            <span class="level">Belum tersedia</span>
                        @endif
                    </div>

                    <div class="stat-note">Berdasarkan prediksi terbaru</div>
                </div>

                <div class="card stat">
                    <div class="stat-top">
                        <span class="stat-label">Status Akun</span>
                        <div class="stat-ico c-orange">{!! $svg($ic['check']) !!}</div>
                    </div>

                    <div class="stat-num sm">Aktif</div>
                    <div class="stat-note">Kamu sudah masuk ke akun TenangKu</div>
                </div>
            </div>

            {{-- HASIL TERBARU DAN GRAFIK --}}
            <div class="sec-head">
                <div>
                    <h3>Perkembangan Stres</h3>
                    <p>Hasil terbaru dan tren prediksimu.</p>
                </div>

                @if(\Illuminate\Support\Facades\Route::has('statistik.index'))
                    <a href="{{ route('statistik.index') }}">Statistik lengkap →</a>
                @endif
            </div>

            <div class="grid g-split">
                <div class="card panel">
                    @if($terakhir)
                        <div class="latest-row">
                            <div class="latest-ico">{!! $svg($ic['result']) !!}</div>

                            <div>
                                <h4>Prediksi Tingkat Stres</h4>

                                <small>
                                    Dibuat pada
                                    {{ $terakhir->created_at
                                        ? $terakhir->created_at->format('d M Y, H:i')
                                        : '-' }}
                                </small>

                                @if($terakhir->hasil_prediksi)
                                    <span class="level {{ $levelClass($terakhir->hasil_prediksi) }}">
                                        {{ $terakhir->hasil_prediksi }}
                                    </span>
                                @else
                                    <span class="level">Hasil belum tersedia</span>
                                @endif

                                @if($terakhir->confidence !== null)
                                    <small style="margin-top: 10px;">
                                        Confidence:
                                        <strong>
                                            {{ number_format((float) $terakhir->confidence, 2, ',', '.') }}%
                                        </strong>
                                    </small>
                                @endif
                            </div>
                        </div>

                        <div class="panel-actions">
                            @if(\Illuminate\Support\Facades\Route::has('prediksi.riwayat'))
                                <a href="{{ route('prediksi.riwayat') }}" class="btn btn-primary">
                                    Lihat Riwayat
                                </a>
                            @endif

                            @if(\Illuminate\Support\Facades\Route::has('rekomendasi.index'))
                                <a href="{{ route('rekomendasi.index') }}" class="btn btn-line">
                                    {!! $svg($ic['bulb']) !!} Rekomendasi
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="empty">
                            <div class="ico">{!! $svg($ic['quiz']) !!}</div>
                            <h4>Belum Ada Riwayat Quiz</h4>

                            <p>
                                Kamu belum memiliki catatan prediksi.
                                Mulai dengan mengisi quiz agar aktivitasmu
                                tercatat di sini.
                            </p>

                            <a href="{{ $go('prediksi.index') }}" class="btn btn-primary">
                                + Buat Quiz Pertama
                            </a>
                        </div>
                    @endif
                </div>

                <div class="card panel">
                    @if(count($grafikNilai) > 0)
                        <div class="chart-box">
                            <canvas id="stressChart"></canvas>
                        </div>
                    @else
                        <div class="empty">
                            <div class="ico">{!! $svg($ic['stat']) !!}</div>
                            <h4>Grafik Belum Tersedia</h4>

                            <p>
                                Grafik tren akan muncul setelah ada hasil
                                prediksi yang dapat divisualisasikan.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- RIWAYAT PREDIKSI TERBARU --}}
            <div class="sec-head">
                <div>
                    <h3>Riwayat Prediksi Terbaru</h3>
                    <p>Catatan hasil prediksi yang pernah kamu lakukan.</p>
                </div>

                @if(\Illuminate\Support\Facades\Route::has('prediksi.riwayat'))
                    <a href="{{ route('prediksi.riwayat') }}">Lihat semua riwayat →</a>
                @endif
            </div>

            <div class="card history-panel">
                @if($riwayatPrediksi->isNotEmpty())
                    <div class="history-table-wrap">
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Tanggal Prediksi</th>
                                    <th>Hasil Prediksi</th>
                                    <th>Confidence</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($riwayatPrediksi as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            <span class="history-date">
                                                {{ $item->created_at
                                                    ? $item->created_at->format('d M Y')
                                                    : '-' }}
                                            </span>

                                            <span class="history-time">
                                                {{ $item->created_at
                                                    ? $item->created_at->format('H:i')
                                                    : '' }}
                                            </span>
                                        </td>

                                        <td>
                                            @if($item->hasil_prediksi)
                                                <span class="level {{ $levelClass($item->hasil_prediksi) }}">
                                                    {{ $item->hasil_prediksi }}
                                                </span>
                                            @else
                                                <span class="level">Belum tersedia</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($item->confidence !== null)
                                                <span class="confidence">
                                                    {{ number_format((float) $item->confidence, 2, ',', '.') }}%
                                                </span>
                                            @else
                                                <span style="color:#94a3ab;">
                                                    Belum tersedia
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="history-footer">
                        <p>
                            Menampilkan {{ $riwayatPrediksi->count() }}
                            riwayat terbaru.
                        </p>

                        @if(\Illuminate\Support\Facades\Route::has('prediksi.riwayat'))
                            <a href="{{ route('prediksi.riwayat') }}" class="btn btn-line">
                                Lihat Semua Riwayat
                            </a>
                        @endif
                    </div>
                @else
                    <div class="empty">
                        <div class="ico">{!! $svg($ic['history']) !!}</div>
                        <h4>Belum Ada Riwayat Prediksi</h4>

                        <p>
                            Riwayat prediksi akan muncul di sini setelah
                            kamu mengirimkan data melalui formulir prediksi.
                        </p>

                        <a href="{{ $go('prediksi.index') }}" class="btn btn-primary">
                            + Mulai Prediksi
                        </a>
                    </div>
                @endif
            </div>

            {{-- JELAJAHI TENANGKU --}}
            <div class="sec-head">
                <div>
                    <h3>Jelajahi TenangKu</h3>
                    <p>Pilih fitur yang ingin kamu gunakan.</p>
                </div>
            </div>

            <div class="grid g3">
                <a href="{{ $go('prediksi.index') }}" class="card feature">
                    <div class="ico c-teal">{!! $svg($ic['quiz']) !!}</div>
                    <h4>Quiz Prediksi Stres</h4>
                    <p>
                        Isi informasi yang diperlukan untuk mendapatkan
                        estimasi tingkat stres berdasarkan model yang tersedia.
                    </p>
                    <span class="go">Mulai sekarang →</span>
                </a>

                @if(\Illuminate\Support\Facades\Route::has('rekomendasi.index'))
                    <a href="{{ route('rekomendasi.index') }}" class="card feature">
                        <div class="ico c-orange">{!! $svg($ic['bulb']) !!}</div>
                        <h4>Rekomendasi</h4>
                        <p>
                            Dapatkan saran kebiasaan sehat yang disesuaikan
                            dengan hasil prediksi terakhirmu.
                        </p>
                        <span class="go">Lihat saran →</span>
                    </a>
                @endif

                <a href="{{ $go('cara-kerja') }}" class="card feature">
                    <div class="ico c-blue">{!! $svg($ic['book']) !!}</div>
                    <h4>Kenali Sistem</h4>
                    <p>
                        Pelajari cara kerja sistem, informasi yang digunakan,
                        dan hal yang perlu dipahami sebelum prediksi.
                    </p>
                    <span class="go">Pelajari lebih lanjut →</span>
                </a>
            </div>

            {{-- TIPS --}}
            <div class="sec-head">
                <div>
                    <h3>Tips Menjaga Diri</h3>
                    <p>Langkah kecil yang bisa kamu mulai hari ini.</p>
                </div>
            </div>

            <div class="grid g3">
                <div class="card tip">
                    <div class="ico c-blue">{!! $svg($ic['moon']) !!}</div>
                    <div>
                        <h4>Cukup Istirahat</h4>
                        <p>Usahakan tidur teratur agar tubuh dan pikiran bisa pulih.</p>
                    </div>
                </div>

                <div class="card tip">
                    <div class="ico c-teal">{!! $svg($ic['layers']) !!}</div>
                    <div>
                        <h4>Atur Waktu</h4>
                        <p>Bagi tugas menjadi bagian kecil supaya terasa lebih ringan.</p>
                    </div>
                </div>

                <div class="card tip">
                    <div class="ico c-pink">{!! $svg($ic['chat']) !!}</div>
                    <div>
                        <h4>Bercerita</h4>
                        <p>Ceritakan beban pikiranmu kepada orang yang kamu percaya.</p>
                    </div>
                </div>
            </div>

            {{-- DISCLAIMER --}}
            <div class="note">
                <div class="ico">{!! $svg($ic['shield']) !!}</div>

                <div>
                    <h4>Jangan Lupa Jaga Dirimu</h4>
                    <p>
                        Hasil prediksi pada aplikasi ini merupakan informasi
                        pendukung, bukan diagnosis medis atau pengganti konsultasi
                        profesional. Jika kamu merasa sangat tertekan, pertimbangkan
                        untuk berbicara dengan psikolog atau tenaga kesehatan.
                    </p>
                </div>
            </div>

            <div class="footer">
                © {{ date('Y') }} TenangKu · Ruang peduli diri
            </div>
        </main>
    </div>
</div>

<script>
(function () {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const burger = document.getElementById('burger');

    if (!sidebar || !overlay || !burger) return;

    function toggle(open) {
        sidebar.classList.toggle('open', open);
        overlay.classList.toggle('show', open);
        burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    burger.setAttribute('aria-expanded', 'false');

    burger.addEventListener('click', function () {
        toggle(!sidebar.classList.contains('open'));
    });

    overlay.addEventListener('click', function () {
        toggle(false);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') toggle(false);
    });
})();
</script>

@if(count($grafikNilai) > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const el = document.getElementById('stressChart');

    if (!el || typeof Chart === 'undefined') return;

    const ctx = el.getContext('2d');
    const grad = ctx.createLinearGradient(0, 0, 0, 270);

    grad.addColorStop(0, 'rgba(23,163,152,.32)');
    grad.addColorStop(1, 'rgba(23,163,152,0)');

    new Chart(ctx, {
        type: 'line',

        data: {
            labels: @json($grafikLabel),
            datasets: [{
                label: 'Kategori stres (1–3)',
                data: @json($grafikNilai),
                borderColor: '#0f766e',
                backgroundColor: grad,
                fill: true,
                tension: .38,
                borderWidth: 3,
                pointRadius: 4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#0f766e',
                pointBorderWidth: 2
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            const labels = {
                                1: 'Rendah',
                                2: 'Sedang',
                                3: 'Tinggi'
                            };

                            return 'Kategori: ' + (labels[context.raw] || 'Tidak diketahui');
                        }
                    }
                }
            },

            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        color: '#8a99a2',
                        font: { size: 11 }
                    }
                },

                y: {
                    min: 0,
                    max: 3,
                    ticks: {
                        stepSize: 1,
                        color: '#8a99a2',
                        callback: function (value) {
                            const labels = {
                                1: 'Rendah',
                                2: 'Sedang',
                                3: 'Tinggi'
                            };

                            return labels[value] || '';
                        }
                    },
                    grid: { color: '#edf2f4' }
                }
            }
        }
    });
})();
</script>
@endif

</body>
</html>
