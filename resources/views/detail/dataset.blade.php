<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Dataset | MindStat</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

    <script>
        (function () {
            let theme = null;
            try { theme = localStorage.getItem('mindstat-theme'); } catch (e) {}
            if (theme !== 'dark' && theme !== 'light') theme = 'light';
            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.classList.add('js');
        })();
    </script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* =========================
           VARIABEL TEMA
           Semua warna halaman diambil dari sini,
           jadi tidak ada lagi warna yang ditulis langsung.
        ========================= */

        :root {
            --primary: #0f5c6e;
            --primary-hover: #0a404d;
            --title: #0f5c6e;
            --secondary: #8fded3;
            --muted: #6b7280;
            --text: #1f2937;
            --border: #e3e8e7;
            --surface: #ffffff;
            --white: #ffffff;
            --nav-bg: rgba(255,255,255,.9);

            /* tambahan untuk konten halaman */
            --bg: #ffffff;
            --card-bg: #ffffff;
            --card-border: #e3e8e7;
            --accent: #0f5c6e;
            --note-bg: #e6f4f2;
            --note-border: #bfe0dc;
            --note-text: #0f5c6e;
            --footer-text: #6b7280;
            --card-shadow: 0 6px 24px rgba(15,92,110,.07);
        }

        :root[data-theme="dark"] {
            color-scheme: dark;
            --primary: #167a91;
            --primary-hover: #1c93ae;
            --title: #8fe0ee;
            --muted: #9fb2b8;
            --text: #e5eef0;
            --border: #223a42;
            --surface: #102128;
            --nav-bg: rgba(11,22,26,.92);

            --bg: #081321;
            --card-bg: #101f32;
            --card-border: #233b53;
            --accent: #42d6d0;
            --note-bg: #102b38;
            --note-border: #20515a;
            --note-text: #c4e9e8;
            --footer-text: #71859e;
            --card-shadow: none;
        }

        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        body {
            position: relative;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(620px 320px at 12% 18%, rgba(170, 196, 192, 0.32), transparent 70%),
                radial-gradient(700px 360px at 88% 85%, rgba(170, 196, 192, 0.28), transparent 70%),
                var(--bg);
            background-attachment: fixed;
            color: var(--text);
            line-height: 1.7;
            overflow-x: hidden;
            transition: background .4s ease, color .4s ease;
        }

        a {
            text-decoration: none;
        }

        /* Pola titik-titik halus di latar halaman */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background-image: radial-gradient(circle, rgba(15, 118, 110, 0.55) 1.2px, transparent 1.7px);
            background-size: 22px 22px;
        }

        :root[data-theme="dark"] body {
            background:
                radial-gradient(620px 320px at 12% 18%, rgba(22, 122, 145, 0.16), transparent 70%),
                radial-gradient(700px 360px at 88% 85%, rgba(22, 122, 145, 0.12), transparent 70%),
                var(--bg);
            background-attachment: fixed;
        }

        :root[data-theme="dark"] body::before {
            background-image: radial-gradient(circle, rgba(143, 224, 238, 0.30) 1.2px, transparent 1.7px);
        }

        /* =========================
           NAVBAR MINDSTAT
        ========================= */

        .navbar {
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 1000;
            background: var(--nav-bg);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 16px 0;
            transition: background .4s ease, border-color .4s ease;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 32px;
        }

        .navbar-container {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 24px;
        }

        .navbar .logo {
            font-size: 22px;
            font-weight: 800;
            color: var(--title);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar .logo {
            letter-spacing: -0.3px;
            gap: 10px;
        }

        .navbar .logo-mark {
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: var(--primary);
            color: #ffffff;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(15, 92, 110, 0.25);
        }

        .navbar .logo-mark svg {
            width: 22px;
            height: 22px;
            flex-shrink: 0;
        }

        .nav-links {
            display: flex;
            gap: 28px;
            align-items: center;
            justify-content: center;
        }

        .nav-links a {
            color: var(--text);
            font-size: 14px;
            font-weight: 600;
            transition: color .2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--title);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .nav-clock {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 42px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: var(--surface);
            line-height: 1.15;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .nav-clock-date {
            font-size: 10px;
            font-weight: 600;
            color: var(--muted);
        }

        .nav-clock-time {
            font-size: 15px;
            font-weight: 800;
            color: var(--title);
        }

        .nav-clock-time .sec {
            color: var(--primary);
        }

        :root[data-theme="dark"] .nav-clock-time .sec {
            color: var(--secondary);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
            border-radius: 999px;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 15px rgba(15,92,110,.2);
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .nav-login {
            height: 42px;
            padding: 0 24px;
            font-size: 14px;
            white-space: nowrap;
        }

        .nav-actions a.nav-login {
            color: white;
        }

        .theme-toggle,
        .nav-toggle {
            width: 42px;
            height: 42px;
            padding: 0;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--title);
            cursor: pointer;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            transition: all .3s ease;
        }

        .theme-toggle:hover {
            transform: rotate(18deg) scale(1.08);
            border-color: var(--secondary);
        }

        .theme-toggle svg,
        .nav-toggle svg {
            width: 20px;
            height: 20px;
        }

        .theme-toggle .icon-sun {
            display: none;
        }

        :root[data-theme="dark"] .theme-toggle .icon-sun {
            display: block;
        }

        :root[data-theme="dark"] .theme-toggle .icon-moon {
            display: none;
        }

        .nav-toggle {
            display: none;
        }

        .nav-toggle .icon-close {
            display: none;
        }

        .nav-toggle.open .icon-close {
            display: block;
        }

        .nav-toggle.open .icon-burger {
            display: none;
        }

        .mobile-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 20px 30px rgba(0,0,0,.12);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all .3s ease;
        }

        .mobile-menu.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .mobile-menu ul {
            list-style: none;
            margin: 0;
            padding: 10px 24px 18px;
        }

        .mobile-menu li {
            border-bottom: 1px solid var(--border);
        }

        .mobile-menu li:last-child {
            border-bottom: none;
        }

        .mobile-menu a {
            display: block;
            padding: 15px 4px;
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
            transition: color .2s, padding-left .2s;
        }

        .mobile-menu a:hover,
        .mobile-menu a.active {
            color: var(--title);
            padding-left: 10px;
        }

        /* =========================
           KONTEN HALAMAN FAKTOR
        ========================= */

        .content-container {
            max-width: 1150px;
            margin: auto;
            padding: 92px 24px 65px;
        }

        /* =========================
           HERO FOTO (SESUAI DESAIN)
        ========================= */

        .hero-wrap {
            position: relative;
            isolation: isolate;
            margin-top: 0;
            margin-bottom: 40px;
        }

        .faktor-hero {
            position: relative;
            z-index: 2;
            width: 78%;
            max-width: 940px;
            min-height: 355px;
            margin: 0 auto;
            padding: 42px 42px 38px;
            border-radius: 28px;
            overflow: hidden;
            color: #ffffff;
            background: #0b161a;
            box-shadow: 0 26px 60px rgba(15, 60, 70, 0.28);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .faktor-hero-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
        }

        .faktor-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: 1;
            background:
                linear-gradient(180deg, rgba(10, 40, 48, 0.70) 0%, rgba(10, 40, 48, 0.46) 48%, rgba(10, 40, 48, 0.78) 100%);
        }

        .faktor-hero > *:not(.faktor-hero-bg) {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            align-self: flex-start;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(15, 40, 45, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #bff5ec;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            -webkit-backdrop-filter: blur(6px);
            backdrop-filter: blur(6px);
        }

        .hero-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #7de8d8;
            flex-shrink: 0;
        }

        .hero-main {
            margin: 18px 0 26px;
        }

        .faktor-hero h1 {
            margin: 0 0 12px;
            font-size: clamp(25px, 3.6vw, 38px);
            font-weight: 800;
            line-height: 1.18;
            letter-spacing: -0.8px;
            color: #ffffff;
            text-shadow: 0 2px 18px rgba(0, 0, 0, 0.3);
        }

        .faktor-hero h1 em {
            font-style: normal;
            color: #7de8d8;
        }

        .faktor-hero .hero-desc {
            max-width: 520px;
            margin: 0;
            font-size: 15px;
            font-weight: 500;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.92);
            text-shadow: 0 1px 10px rgba(0, 0, 0, 0.3);
        }

        .hero-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .stat-tile {
            padding: 14px 16px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.18);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
        }

        .stat-tile strong {
            display: block;
            font-size: 20px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.3px;
        }

        .stat-tile span {
            display: block;
            margin-top: 3px;
            font-size: 11px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
        }

        .st-mint strong { color: #7de8d8; }
        .st-gold strong { color: #fcd34d; }
        .st-coral strong { color: #fdab9a; }
        .st-cyan strong { color: #67e8f9; }

        /* Hiasan di belakang hero */
        .hero-deco {
            position: absolute;
            z-index: 0;
            pointer-events: none;
        }

        .hero-deco.leaf {
            width: 340px;
            height: 340px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='rgb(45,110,230)' fill-opacity='.34'%3E%3Cellipse cx='72' cy='150' rx='16' ry='34' transform='rotate(-50 72 150)'/%3E%3Cellipse cx='128' cy='140' rx='16' ry='34' transform='rotate(50 128 140)'/%3E%3Cellipse cx='70' cy='98' rx='15' ry='32' transform='rotate(-45 70 98)'/%3E%3Cellipse cx='131' cy='90' rx='15' ry='32' transform='rotate(45 131 90)'/%3E%3Cellipse cx='80' cy='52' rx='12' ry='26' transform='rotate(-35 80 52)'/%3E%3Cellipse cx='122' cy='46' rx='12' ry='26' transform='rotate(35 122 46)'/%3E%3Cellipse cx='100' cy='20' rx='10' ry='22'/%3E%3C/g%3E%3Cpath d='M100 196 C97 150 103 90 100 28' fill='none' stroke='rgb(45,110,230)' stroke-opacity='.5' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E");
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }

        :root[data-theme="dark"] .hero-deco.leaf {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='rgb(147,197,253)' fill-opacity='.34'%3E%3Cellipse cx='72' cy='150' rx='16' ry='34' transform='rotate(-50 72 150)'/%3E%3Cellipse cx='128' cy='140' rx='16' ry='34' transform='rotate(50 128 140)'/%3E%3Cellipse cx='70' cy='98' rx='15' ry='32' transform='rotate(-45 70 98)'/%3E%3Cellipse cx='131' cy='90' rx='15' ry='32' transform='rotate(45 131 90)'/%3E%3Cellipse cx='80' cy='52' rx='12' ry='26' transform='rotate(-35 80 52)'/%3E%3Cellipse cx='122' cy='46' rx='12' ry='26' transform='rotate(35 122 46)'/%3E%3Cellipse cx='100' cy='20' rx='10' ry='22'/%3E%3C/g%3E%3Cpath d='M100 196 C97 150 103 90 100 28' fill='none' stroke='rgb(147,197,253)' stroke-opacity='.5' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E");
            opacity: 0.6;
        }

        .hero-deco.dl1 { left: -70px; top: 70px; transform: rotate(-18deg); }
        .hero-deco.dl2 { right: -70px; bottom: -50px; transform: scaleX(-1) rotate(-10deg); }

        .hero-deco.ripple {
            right: -50px;
            top: -50px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background:
                radial-gradient(circle at center, rgba(45, 110, 230, 0.22) 0 17%, transparent 17.5%),
                repeating-radial-gradient(circle at center, transparent 0 21px, rgba(45, 110, 230, 0.30) 21px 24px);
            -webkit-mask-image: radial-gradient(circle at center, #000 0 52%, transparent 72%);
            mask-image: radial-gradient(circle at center, #000 0 52%, transparent 72%);
        }

        :root[data-theme="dark"] .hero-deco.ripple {
            background:
                radial-gradient(circle at center, rgba(147, 197, 253, 0.22) 0 17%, transparent 17.5%),
                repeating-radial-gradient(circle at center, transparent 0 21px, rgba(147, 197, 253, 0.30) 21px 24px);
            opacity: 0.6;
        }

        .hero-deco.blob {
            left: 4%;
            bottom: -40px;
            width: 260px;
            height: 220px;
            border-radius: 58% 42% 55% 45% / 48% 56% 44% 52%;
            background: rgba(45, 110, 230, 0.22);
            filter: blur(40px);
        }

        :root[data-theme="dark"] .hero-deco.blob { background: rgba(96, 165, 250, 0.22); }

        /* Lebar badan halaman disamakan dengan hero */
        .faktor-body {
            width: 78%;
            max-width: 940px;
            margin: 0 auto;
        }

        /* Hiasan latar di sepanjang halaman (gambar berbeda dari hero) */
        .faktor-body {
            position: relative;
            isolation: isolate;
        }

        .faktor-body > *:not(.body-deco) {
            position: relative;
            z-index: 1;
        }

        .body-deco {
            position: absolute;
            z-index: 0;
            pointer-events: none;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }

        .body-deco.glow { filter: blur(46px); background: rgba(139,92,246,.15); border-radius: 58% 42% 55% 45% / 48% 56% 44% 52%; }
        .body-deco.g1 { left:-120px; top:22%; width:300px; height:240px; }
        .body-deco.g2 { right:-130px; top:60%; width:320px; height:260px; background: rgba(245,158,11,.15); }
        .body-deco.bs1 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(139,92,246)' stroke-opacity='.38' stroke-width='3' stroke-linejoin='round'%3E%3Cpolygon points='105.2,66.0 105.2,102.0 74.0,120.0 42.8,102.0 42.8,66.0 74.0,48.0'/%3E%3Cpolygon points='162.0,105.0 162.0,135.0 136.0,150.0 110.0,135.0 110.0,105.0 136.0,90.0'/%3E%3Cpolygon points='89.1,141.0 89.1,163.0 70.0,174.0 50.9,163.0 50.9,141.0 70.0,130.0'/%3E%3C/g%3E%3Cg fill='rgb(139,92,246)' fill-opacity='.42'%3E%3Ccircle cx='105.2' cy='66.0' r='5'/%3E%3Ccircle cx='74.0' cy='120.0' r='5'/%3E%3Ccircle cx='42.8' cy='66.0' r='5'/%3E%3Ccircle cx='162.0' cy='105.0' r='5'/%3E%3Ccircle cx='136.0' cy='150.0' r='5'/%3E%3Ccircle cx='110.0' cy='105.0' r='5'/%3E%3Ccircle cx='89.1' cy='141.0' r='5'/%3E%3Ccircle cx='70.0' cy='174.0' r='5'/%3E%3Ccircle cx='50.9' cy='141.0' r='5'/%3E%3C/g%3E%3C/svg%3E"); left:-200px;top:3%;width:300px;height:300px;transform:rotate(-8deg); }
        .body-deco.bs2 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(245,158,11)' stroke-opacity='.36' stroke-width='2.5'%3E%3Cellipse cx='100' cy='100' rx='86' ry='32' transform='rotate(0 100 100)'/%3E%3Cellipse cx='100' cy='100' rx='86' ry='32' transform='rotate(60 100 100)'/%3E%3Cellipse cx='100' cy='100' rx='86' ry='32' transform='rotate(120 100 100)'/%3E%3C/g%3E%3Cg fill='rgb(245,158,11)' fill-opacity='.5'%3E%3Ccircle cx='100' cy='100' r='13'/%3E%3Ccircle cx='186' cy='100' r='7'/%3E%3Ccircle cx='57' cy='25.5' r='7'/%3E%3Ccircle cx='57' cy='174.5' r='7'/%3E%3C/g%3E%3C/svg%3E"); right:-210px;top:17%;width:330px;height:330px;transform:rotate(12deg); }
        .body-deco.bs3 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg stroke='rgb(249,115,22)' stroke-linecap='round' stroke-width='5'%3E%3Cpath d='M20 28h16M28 20v16' stroke-opacity='0.18'/%3E%3Cpath d='M20 76h16M28 68v16' stroke-opacity='0.28'/%3E%3Cpath d='M20 124h16M28 116v16' stroke-opacity='0.38'/%3E%3Cpath d='M20 172h16M28 164v16' stroke-opacity='0.48'/%3E%3Cpath d='M68 28h16M76 20v16' stroke-opacity='0.28'/%3E%3Cpath d='M68 76h16M76 68v16' stroke-opacity='0.38'/%3E%3Cpath d='M68 124h16M76 116v16' stroke-opacity='0.48'/%3E%3Cpath d='M68 172h16M76 164v16' stroke-opacity='0.18'/%3E%3Cpath d='M116 28h16M124 20v16' stroke-opacity='0.38'/%3E%3Cpath d='M116 76h16M124 68v16' stroke-opacity='0.48'/%3E%3Cpath d='M116 124h16M124 116v16' stroke-opacity='0.18'/%3E%3Cpath d='M116 172h16M124 164v16' stroke-opacity='0.28'/%3E%3Cpath d='M164 28h16M172 20v16' stroke-opacity='0.48'/%3E%3Cpath d='M164 76h16M172 68v16' stroke-opacity='0.18'/%3E%3Cpath d='M164 124h16M172 116v16' stroke-opacity='0.28'/%3E%3Cpath d='M164 172h16M172 164v16' stroke-opacity='0.38'/%3E%3C/g%3E%3C/svg%3E"); left:-170px;top:34%;width:240px;height:240px; }
        .body-deco.bs4 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(236,72,153)' stroke-opacity='.4' stroke-width='4' stroke-linecap='round'%3E%3Cpath d='M60 10 C150 40 150 70 60 100 S-30 160 60 190'/%3E%3Cpath d='M140 10 C50 40 50 70 140 100 S230 160 140 190'/%3E%3C/g%3E%3Cg stroke='rgb(236,72,153)' stroke-opacity='.3' stroke-width='3' stroke-linecap='round'%3E%3Cline x1='62' y1='25' x2='138' y2='25'/%3E%3Cline x1='32' y1='55' x2='168' y2='55'/%3E%3Cline x1='62' y1='85' x2='138' y2='85'/%3E%3Cline x1='62' y1='115' x2='138' y2='115'/%3E%3Cline x1='32' y1='145' x2='168' y2='145'/%3E%3Cline x1='62' y1='175' x2='138' y2='175'/%3E%3C/g%3E%3C/svg%3E"); right:-150px;top:50%;width:230px;height:300px;transform:rotate(14deg); }
        .body-deco.bs5 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(14,165,233)' stroke-opacity='.38' stroke-width='3.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 40H60V90H110V140H188'/%3E%3Cpath d='M12 100H40V160H90'/%3E%3Cpath d='M60 40V12H150V60H188'/%3E%3Cpath d='M110 90H150V120'/%3E%3C/g%3E%3Cg fill='none' stroke='rgb(14,165,233)' stroke-opacity='.5' stroke-width='3.5'%3E%3Ccircle cx='12' cy='40' r='7'/%3E%3Ccircle cx='188' cy='140' r='7'/%3E%3Ccircle cx='188' cy='60' r='7'/%3E%3Ccircle cx='90' cy='160' r='7'/%3E%3Ccircle cx='150' cy='120' r='7'/%3E%3C/g%3E%3C/svg%3E"); left:-200px;top:66%;width:300px;height:300px; }
        .body-deco.bs6 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(16,185,129)' stroke-opacity='.36' stroke-width='3'%3E%3Ccircle cx='72' cy='120' r='54'/%3E%3Ccircle cx='142' cy='64' r='30'/%3E%3Ccircle cx='150' cy='148' r='20'/%3E%3Ccircle cx='42' cy='42' r='14'/%3E%3C/g%3E%3Cg fill='rgb(16,185,129)' fill-opacity='.3'%3E%3Ccircle cx='72' cy='120' r='16'/%3E%3Ccircle cx='142' cy='64' r='9'/%3E%3Ccircle cx='150' cy='148' r='6'/%3E%3C/g%3E%3C/svg%3E"); right:-190px;top:81%;width:300px;height:300px;transform:rotate(-10deg); }

        :root[data-theme="dark"] .body-deco { opacity: 0.6; }
        :root[data-theme="dark"] .body-deco.glow { background: rgba(139,92,246,.22); }
        :root[data-theme="dark"] .body-deco.bs1 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(196,181,253)' stroke-opacity='.38' stroke-width='3' stroke-linejoin='round'%3E%3Cpolygon points='105.2,66.0 105.2,102.0 74.0,120.0 42.8,102.0 42.8,66.0 74.0,48.0'/%3E%3Cpolygon points='162.0,105.0 162.0,135.0 136.0,150.0 110.0,135.0 110.0,105.0 136.0,90.0'/%3E%3Cpolygon points='89.1,141.0 89.1,163.0 70.0,174.0 50.9,163.0 50.9,141.0 70.0,130.0'/%3E%3C/g%3E%3Cg fill='rgb(196,181,253)' fill-opacity='.42'%3E%3Ccircle cx='105.2' cy='66.0' r='5'/%3E%3Ccircle cx='74.0' cy='120.0' r='5'/%3E%3Ccircle cx='42.8' cy='66.0' r='5'/%3E%3Ccircle cx='162.0' cy='105.0' r='5'/%3E%3Ccircle cx='136.0' cy='150.0' r='5'/%3E%3Ccircle cx='110.0' cy='105.0' r='5'/%3E%3Ccircle cx='89.1' cy='141.0' r='5'/%3E%3Ccircle cx='70.0' cy='174.0' r='5'/%3E%3Ccircle cx='50.9' cy='141.0' r='5'/%3E%3C/g%3E%3C/svg%3E"); }
        :root[data-theme="dark"] .body-deco.bs2 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(252,211,77)' stroke-opacity='.36' stroke-width='2.5'%3E%3Cellipse cx='100' cy='100' rx='86' ry='32' transform='rotate(0 100 100)'/%3E%3Cellipse cx='100' cy='100' rx='86' ry='32' transform='rotate(60 100 100)'/%3E%3Cellipse cx='100' cy='100' rx='86' ry='32' transform='rotate(120 100 100)'/%3E%3C/g%3E%3Cg fill='rgb(252,211,77)' fill-opacity='.5'%3E%3Ccircle cx='100' cy='100' r='13'/%3E%3Ccircle cx='186' cy='100' r='7'/%3E%3Ccircle cx='57' cy='25.5' r='7'/%3E%3Ccircle cx='57' cy='174.5' r='7'/%3E%3C/g%3E%3C/svg%3E"); }
        :root[data-theme="dark"] .body-deco.bs3 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg stroke='rgb(253,186,116)' stroke-linecap='round' stroke-width='5'%3E%3Cpath d='M20 28h16M28 20v16' stroke-opacity='0.18'/%3E%3Cpath d='M20 76h16M28 68v16' stroke-opacity='0.28'/%3E%3Cpath d='M20 124h16M28 116v16' stroke-opacity='0.38'/%3E%3Cpath d='M20 172h16M28 164v16' stroke-opacity='0.48'/%3E%3Cpath d='M68 28h16M76 20v16' stroke-opacity='0.28'/%3E%3Cpath d='M68 76h16M76 68v16' stroke-opacity='0.38'/%3E%3Cpath d='M68 124h16M76 116v16' stroke-opacity='0.48'/%3E%3Cpath d='M68 172h16M76 164v16' stroke-opacity='0.18'/%3E%3Cpath d='M116 28h16M124 20v16' stroke-opacity='0.38'/%3E%3Cpath d='M116 76h16M124 68v16' stroke-opacity='0.48'/%3E%3Cpath d='M116 124h16M124 116v16' stroke-opacity='0.18'/%3E%3Cpath d='M116 172h16M124 164v16' stroke-opacity='0.28'/%3E%3Cpath d='M164 28h16M172 20v16' stroke-opacity='0.48'/%3E%3Cpath d='M164 76h16M172 68v16' stroke-opacity='0.18'/%3E%3Cpath d='M164 124h16M172 116v16' stroke-opacity='0.28'/%3E%3Cpath d='M164 172h16M172 164v16' stroke-opacity='0.38'/%3E%3C/g%3E%3C/svg%3E"); }
        :root[data-theme="dark"] .body-deco.bs4 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(249,168,212)' stroke-opacity='.4' stroke-width='4' stroke-linecap='round'%3E%3Cpath d='M60 10 C150 40 150 70 60 100 S-30 160 60 190'/%3E%3Cpath d='M140 10 C50 40 50 70 140 100 S230 160 140 190'/%3E%3C/g%3E%3Cg stroke='rgb(249,168,212)' stroke-opacity='.3' stroke-width='3' stroke-linecap='round'%3E%3Cline x1='62' y1='25' x2='138' y2='25'/%3E%3Cline x1='32' y1='55' x2='168' y2='55'/%3E%3Cline x1='62' y1='85' x2='138' y2='85'/%3E%3Cline x1='62' y1='115' x2='138' y2='115'/%3E%3Cline x1='32' y1='145' x2='168' y2='145'/%3E%3Cline x1='62' y1='175' x2='138' y2='175'/%3E%3C/g%3E%3C/svg%3E"); }
        :root[data-theme="dark"] .body-deco.bs5 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(125,211,252)' stroke-opacity='.38' stroke-width='3.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 40H60V90H110V140H188'/%3E%3Cpath d='M12 100H40V160H90'/%3E%3Cpath d='M60 40V12H150V60H188'/%3E%3Cpath d='M110 90H150V120'/%3E%3C/g%3E%3Cg fill='none' stroke='rgb(125,211,252)' stroke-opacity='.5' stroke-width='3.5'%3E%3Ccircle cx='12' cy='40' r='7'/%3E%3Ccircle cx='188' cy='140' r='7'/%3E%3Ccircle cx='188' cy='60' r='7'/%3E%3Ccircle cx='90' cy='160' r='7'/%3E%3Ccircle cx='150' cy='120' r='7'/%3E%3C/g%3E%3C/svg%3E"); }
        :root[data-theme="dark"] .body-deco.bs6 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(110,231,183)' stroke-opacity='.36' stroke-width='3'%3E%3Ccircle cx='72' cy='120' r='54'/%3E%3Ccircle cx='142' cy='64' r='30'/%3E%3Ccircle cx='150' cy='148' r='20'/%3E%3Ccircle cx='42' cy='42' r='14'/%3E%3C/g%3E%3Cg fill='rgb(110,231,183)' fill-opacity='.3'%3E%3Ccircle cx='72' cy='120' r='16'/%3E%3Ccircle cx='142' cy='64' r='9'/%3E%3Ccircle cx='150' cy='148' r='6'/%3E%3C/g%3E%3C/svg%3E"); }

        .body-deco.bs5 { animation: floatB 12s ease-in-out -3s infinite; }
        .body-deco.bs6 { animation: floatA 11s ease-in-out -6s infinite; }
        .body-deco.glow { animation: floatB 16s ease-in-out infinite; }

        @media(max-width:1000px) {
            .body-deco { transform: none; }
            .body-deco.bs1, .body-deco.bs3, .body-deco.bs5 { left: -120px; width: 200px; height: 200px; }
            .body-deco.bs2, .body-deco.bs4, .body-deco.bs6 { right: -120px; width: 200px; height: 220px; }
        }

        /* Logo teks + kotak kecil */
        .navbar .logo .dot {
            display: inline-block;
            width: 9px;
            height: 9px;
            border-radius: 2px;
            margin-left: -2px;
            align-self: flex-end;
            margin-bottom: 8px;
            background: var(--primary);
        }

        /* Jam berbentuk pil */
        .nav-clock {
            flex-direction: row;
            gap: 8px;
            height: 32px;
            padding: 0 14px;
            border-radius: 999px;
            font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
            background: rgba(231, 244, 241, .85);
            border-color: rgba(15, 118, 110, .18);
        }
        .nav-clock::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, .5);
            animation: badgeDot 2.4s ease-in-out infinite;
        }
        .nav-clock-date, .nav-clock-time { font-size: 11px; font-weight: 700; color: var(--text); }
        .nav-clock-time .sec { color: var(--text); }
        :root[data-theme="dark"] .nav-clock { background: rgba(255,255,255,.06); }
        :root[data-theme="dark"] .nav-clock-time .sec { color: var(--text); }
        .nav-login { height: 34px; padding: 0 20px; font-size: 13px; }
        .nav-actions a.nav-login { background: #0b3b46; }

        /* Tombol kembali */
        .page-top {
            width: 78%;
            max-width: 940px;
            margin: 0 auto 18px;
        }
        .back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .92);
            border: 1px solid rgba(15, 118, 110, .12);
            box-shadow: 0 6px 18px rgba(15, 92, 110, .10);
            color: var(--title);
            font-size: 12.5px;
            font-weight: 700;
            transition: transform .3s ease, gap .3s ease, box-shadow .3s ease;
            animation: fadeDown .7s cubic-bezier(.2,.7,.2,1) .15s both;
        }
        .back svg { width: 14px; height: 14px; transition: transform .3s ease; }
        .back:hover { transform: translateY(-2px); box-shadow: 0 10px 22px rgba(15, 92, 110, .16); }
        .back:hover svg { transform: translateX(-4px); }
        :root[data-theme="dark"] .back { background: rgba(16, 33, 40, .9); border-color: var(--border); }

        .faktor-hero h1 em { font-weight: 800; }
        .faktor-hero .mint { color: #7de8d8; font-weight: 700; }
        .st-white strong { color: #ffffff; }
        .stat-tile strong { font-size: 18px; }
        .stat-tile span { font-size: 10.5px; }

        /* ===== HERO DATASET ===== */
        .content-container { max-width: 1280px; }
        .faktor-hero {
            width: 78%;
            max-width: 940px;
            min-height: 355px;
            padding: 36px 42px 34px;
            justify-content: flex-start;
            border-radius: 28px;
        }
        .faktor-hero::before {
            background:
                linear-gradient(90deg, rgba(8, 32, 40, .62) 0%, rgba(8, 32, 40, .30) 60%, rgba(8, 32, 40, .45) 100%),
                linear-gradient(180deg, rgba(8, 32, 40, .45) 0%, rgba(8, 32, 40, .10) 45%, rgba(8, 32, 40, .62) 100%);
        }
        .hero-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .back {
            padding: 7px 14px;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .22);
            color: #ffffff;
            box-shadow: none;
            -webkit-backdrop-filter: blur(8px);
            backdrop-filter: blur(8px);
            font-size: 11.5px;
        }
        .back:hover { background: rgba(255, 255, 255, .26); box-shadow: none; }
        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 999px;
            background: #fff1dc;
            border: 1px solid #f6d7ae;
            color: #8a4a14;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .6px;
            text-transform: uppercase;
            box-shadow: 0 8px 22px rgba(0, 0, 0, .18);
            animation: riseIn .8s cubic-bezier(.2,.7,.2,1) .45s both;
        }
        .hero-pill::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: #f26b3a; animation: badgeDot 2.4s ease-in-out infinite; }
        .hero-eyebrow {
            margin-top: 44px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: #5eead4;
            animation: riseIn .8s cubic-bezier(.2,.7,.2,1) .55s both;
        }
        .faktor-hero h1.hero-title {
            margin: 10px 0 16px;
            max-width: 780px;
            font-size: clamp(25px, 3.6vw, 38px);
            font-weight: 800;
            line-height: 1.18;
            letter-spacing: -.8px;
            text-shadow: 0 4px 26px rgba(0, 0, 0, .35);
        }
        .faktor-hero .hero-desc { max-width: 660px; font-size: 13.5px; line-height: 1.65; }
        .hero-cta { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 22px; animation: riseIn .8s cubic-bezier(.2,.7,.2,1) .95s both; }
        .hbtn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            transition: transform .3s ease, box-shadow .3s ease, background .3s ease;
        }
        .hbtn svg { width: 15px; height: 15px; }
        .hbtn:hover { transform: translateY(-3px); }
        .hbtn.warm { background: #ffe6cf; border: 1px solid #f6c9a0; color: #9a4a12; box-shadow: 0 10px 24px rgba(0, 0, 0, .18); }
        .hbtn.glass { background: rgba(255, 255, 255, .12); border: 1px solid rgba(255, 255, 255, .22); color: #fff; -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }
        .hbtn.glass:hover { background: rgba(255, 255, 255, .22); }

        .dtiles { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-top: auto; padding-top: 24px; }
        .dtile {
            --c: #0f766e; --cb: #dcf3ee;
            padding: 14px 16px 14px;
            border-radius: 16px;
            background: rgba(255, 255, 255, .93);
            box-shadow: 0 14px 34px rgba(0, 0, 0, .18);
            color: #1f2d36;
            animation: riseIn .8s cubic-bezier(.2,.7,.2,1) both;
            transition: transform .35s ease, box-shadow .35s ease;
        }
        .dtile:nth-child(1) { animation-delay: 1.05s; }
        .dtile:nth-child(2) { animation-delay: 1.15s; }
        .dtile:nth-child(3) { animation-delay: 1.25s; }
        .dtile:nth-child(4) { animation-delay: 1.35s; background: #ffffff; }
        .dtile:hover { transform: translateY(-6px); box-shadow: 0 22px 44px rgba(0, 0, 0, .26); }
        .dtile.t2 { --c: #e0702a; --cb: #ffe7d2; }
        .dtile.t3 { --c: #cf9410; --cb: #fff1c9; }
        .dt-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
        .dt-label { font-size: 9.5px; font-weight: 800; letter-spacing: .7px; text-transform: uppercase; color: var(--c); }
        .dt-ic { display: grid; place-items: center; width: 28px; height: 28px; border-radius: 9px; background: var(--cb); color: var(--c); transition: transform .5s cubic-bezier(.3,1.6,.5,1); }
        .dtile:hover .dt-ic { transform: rotate(-12deg) scale(1.15); }
        .dt-ic svg { width: 15px; height: 15px; }
        .dtile strong { display: block; margin: 8px 0 5px; font-size: 19px; font-weight: 800; letter-spacing: -.3px; line-height: 1.2; }
        .dtile p { font-size: 9.8px; font-weight: 500; line-height: 1.5; color: #5b6670; }

        /* ===== TAKSONOMI FITUR ===== */
        .taxo { margin-bottom: 26px; scroll-margin-top: 90px; }
        .taxo-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; flex-wrap: wrap; margin-bottom: 18px; }
        .taxo-pill { display: inline-flex; align-items: center; gap: 7px; padding: 5px 12px; border-radius: 999px; background: #d4f5ee; border: 1px solid #b4e6dc; color: #0f766e; font-size: 9.5px; font-weight: 800; letter-spacing: .6px; text-transform: uppercase; }
        .taxo-pill svg { width: 12px; height: 12px; }
        .taxo-head h2 { margin-top: 8px; font-size: clamp(21px, 2.8vw, 27px); font-weight: 800; letter-spacing: -.6px; line-height: 1.2; color: #16252d; }
        .taxo-head p { max-width: 380px; font-size: 12.5px; line-height: 1.65; font-weight: 500; color: #55606a; }
        .taxo-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
        .taxo-card {
            --c: #d98a0b; --cb: #fff0cf; --cbd: #f6dca0;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            padding: 24px 26px 24px;
            border-radius: 24px;
            background: rgba(255, 255, 255, .95);
            border: 1px solid rgba(255, 255, 255, .95);
            box-shadow: 0 14px 38px rgba(15, 92, 110, .09);
            transition: transform .4s ease, box-shadow .4s ease, border-color .4s ease;
        }
        .taxo-card.c2 { --c: #0f9488; --cb: #d4f5ee; --cbd: #b4e6dc; }
        .taxo-card.c3 { --c: #e5603f; --cb: #ffe6dd; --cbd: #f7c9bb; }
        .taxo-card.c4 { --c: #e8803a; --cb: #fff0dc; --cbd: #f7d6ae; }
        .taxo-card::before {
            content: '';
            position: absolute;
            left: 0; right: 0; top: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--c), transparent);
            transform: scaleX(0);
            transition: transform .6s ease;
        }
        .taxo-card::after {
            content: '';
            position: absolute;
            top: 0; left: -80%;
            width: 50%; height: 100%;
            pointer-events: none;
            background: linear-gradient(100deg, transparent, rgba(255,255,255,.6), transparent);
            transform: skewX(-18deg);
        }
        .taxo-card:hover { transform: translateY(-8px); box-shadow: 0 26px 54px rgba(15, 92, 110, .16); border-color: var(--cbd); }
        .taxo-card:hover::before { transform: scaleX(1); }
        .taxo-card:hover::after { left: 140%; transition: left .9s ease; }
        .tx-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 22px; }
        .tx-dim { padding: 4px 11px; border-radius: 999px; background: var(--cb); border: 1px solid var(--cbd); color: #5a4630; font-size: 9.5px; font-weight: 800; }
        .tx-ic { display: grid; place-items: center; width: 36px; height: 36px; border-radius: 50%; background: var(--cb); color: var(--c); animation: floatA 5s ease-in-out infinite; transition: transform .5s cubic-bezier(.3,1.6,.5,1); }
        .taxo-card:nth-child(2) .tx-ic { animation-delay: -1.2s; } .taxo-card:nth-child(3) .tx-ic { animation-delay: -2.4s; } .taxo-card:nth-child(4) .tx-ic { animation-delay: -3.6s; }
        .taxo-card:hover .tx-ic { transform: rotate(-14deg) scale(1.18); background: var(--c); color: #fff; }
        .tx-ic svg { width: 17px; height: 17px; }
        .taxo-card h3 { margin-bottom: 8px; font-size: 16px; font-weight: 800; letter-spacing: -.2px; color: #16252d; }
        .taxo-card p { margin-bottom: 20px; font-size: 12px; font-weight: 500; line-height: 1.7; color: #66717a; }
        .tx-box { margin-top: auto; padding: 14px 16px 16px; border-radius: 14px; background: rgba(246, 249, 249, .9); }
        .tx-box-t { margin-bottom: 10px; font-size: 9.5px; font-weight: 800; letter-spacing: .5px; text-transform: uppercase; color: #8794a0; }
        .tx-chips { display: flex; flex-wrap: wrap; gap: 8px; }
        .tchip { padding: 4px 11px; border-radius: 999px; background: #fff; border: 1px solid #e6eded; font-size: 9.5px; font-weight: 600; color: #4b5560; transition: transform .25s ease, border-color .25s ease, color .25s ease, background .25s ease; }
        .tchip:hover { transform: translateY(-3px); border-color: var(--c); color: var(--c); }
        .taxo-card.in .tchip { animation: chipIn .55s cubic-bezier(.3,1.5,.5,1) backwards; animation-delay: calc(.45s + var(--k) * 90ms); }
        @keyframes chipIn { from { opacity: 0; transform: translateY(10px) scale(.8); } }
        .taxo-head.in .taxo-pill::before { content: none; }
        .taxo-head.in h2 { animation: riseIn .8s cubic-bezier(.2,.7,.2,1) .12s backwards; }
        .taxo-head.in p { animation: riseIn .8s cubic-bezier(.2,.7,.2,1) .26s backwards; }
        :root[data-theme="dark"] .taxo-head h2, :root[data-theme="dark"] .taxo-card h3 { color: #fff; }
        :root[data-theme="dark"] .taxo-head p, :root[data-theme="dark"] .taxo-card p { color: #b4c4c9; }
        :root[data-theme="dark"] .taxo-pill { background: rgba(255,255,255,.08); border-color: var(--border); color: var(--secondary); }
        :root[data-theme="dark"] .taxo-card { background: rgba(16, 33, 40, .94); border-color: var(--border); box-shadow: none; }
        :root[data-theme="dark"] .tx-dim { color: #e5eef0; background: rgba(255,255,255,.08); border-color: var(--border); }
        :root[data-theme="dark"] .tx-ic { background: rgba(255,255,255,.08); }
        :root[data-theme="dark"] .tx-box { background: rgba(255,255,255,.04); }
        :root[data-theme="dark"] .tchip { background: rgba(255,255,255,.06); border-color: var(--border); color: #d3e1e5; }
        @media(max-width:760px) { .taxo-grid { grid-template-columns: 1fr; } .taxo-card { padding: 20px 18px; } }

        /* ===== TAHAPAN PENGOLAHAN ===== */
        .pw {
            position: relative;
            margin-bottom: 26px;
            padding: 30px 34px 34px;
            border-radius: 28px;
            background: rgba(255, 255, 255, .94);
            border: 1px solid rgba(255, 255, 255, .95);
            box-shadow: 0 16px 44px rgba(15, 92, 110, .09);
            scroll-margin-top: 90px;
        }
        .pw-pill { display: inline-flex; align-items: center; gap: 7px; padding: 5px 12px; border-radius: 999px; background: #d4f5ee; border: 1px solid #b4e6dc; color: #0f766e; font-size: 9.5px; font-weight: 800; letter-spacing: .6px; text-transform: uppercase; }
        .pw-pill svg { width: 12px; height: 12px; }
        .pw h2 { margin: 10px 0 8px; font-size: clamp(21px, 2.8vw, 27px); font-weight: 800; letter-spacing: -.6px; line-height: 1.2; color: #16252d; }
        .pw-desc { max-width: 560px; font-size: 13px; font-weight: 500; line-height: 1.7; color: #55606a; }
        .pw-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-top: 28px; }
        .pcard {
            --c: #0f8a7e; --cb: #e0f5f1;
            position: relative;
            padding: 20px 22px 22px;
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid #eef2f2;
            box-shadow: 0 8px 26px rgba(15, 92, 110, .07);
            transition: transform .4s ease, box-shadow .4s ease, border-color .4s ease;
        }
        .pcard.c2 { --c: #e8654a; --cb: #ffe9e3; }
        .pcard.c3 { --c: #d9840b; --cb: #fff1d6; }
        .pcard::after {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: inherit;
            pointer-events: none;
            box-shadow: 0 0 0 2px var(--c), 0 10px 30px var(--cb);
            opacity: 0;
            animation: pcGlow 10.8s ease-in-out infinite;
            animation-delay: calc(var(--n) * 1.8s);
        }
        @keyframes pcGlow { 0%, 20%, 100% { opacity: 0; } 8%, 13% { opacity: .55; } }
        .pcard:hover { transform: translateY(-8px); border-color: var(--cb); box-shadow: 0 24px 48px rgba(15, 92, 110, .15); }
        .pc-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
        .pc-no { font-size: 27px; font-weight: 800; letter-spacing: -.5px; line-height: 1; color: var(--c); transition: transform .45s cubic-bezier(.3,1.6,.5,1); transform-origin: left; }
        .pcard:hover .pc-no { transform: scale(1.18); }
        .pc-ic { display: grid; place-items: center; width: 30px; height: 30px; border-radius: 9px; background: var(--cb); color: var(--c); animation: floatA 5s ease-in-out infinite; animation-delay: calc(var(--n) * -.9s); transition: background .3s ease, color .3s ease; }
        .pcard:hover .pc-ic { background: var(--c); color: #fff; }
        .pc-ic svg { width: 15px; height: 15px; }
        .pcard h3 { margin-bottom: 7px; font-size: 14.5px; font-weight: 800; letter-spacing: -.2px; color: #16252d; }
        .pcard p { font-size: 11.5px; font-weight: 500; line-height: 1.65; color: #66717a; }
        .pw.in .pc-no { animation: numPop .7s cubic-bezier(.3,1.6,.5,1) backwards; animation-delay: calc(.3s + var(--n) * .1s); }
        @keyframes numPop { from { opacity: 0; transform: translateY(12px) scale(.6); } }
        .pcard.in .pc-no { animation: numPop .7s cubic-bezier(.3,1.6,.5,1) .25s backwards; }
        :root[data-theme="dark"] .pw { background: rgba(16, 33, 40, .94); border-color: var(--border); box-shadow: none; }
        :root[data-theme="dark"] .pw h2, :root[data-theme="dark"] .pcard h3 { color: #fff; }
        :root[data-theme="dark"] .pw-desc, :root[data-theme="dark"] .pcard p { color: #b4c4c9; }
        :root[data-theme="dark"] .pw-pill { background: rgba(255,255,255,.08); border-color: var(--border); color: var(--secondary); }
        :root[data-theme="dark"] .pcard { background: rgba(255,255,255,.04); border-color: var(--border); box-shadow: none; }
        :root[data-theme="dark"] .pc-ic { background: rgba(255,255,255,.08); }
        @media(max-width:900px) { .pw-grid { grid-template-columns: repeat(2, 1fr); } }
        @media(max-width:560px) { .pw { padding: 22px 18px 24px; } .pw-grid { grid-template-columns: 1fr; } }

        /* ===== PRATINJAU DATA ===== */
        .pv { margin-bottom: 44px; padding: 28px 30px 22px; border-radius: 26px; background: rgba(255,255,255,.95); border: 1px solid rgba(255,255,255,.95); box-shadow: 0 16px 44px rgba(15,92,110,.09); scroll-margin-top: 90px; }
        .pv-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 20px; flex-wrap: wrap; margin-bottom: 20px; }
        .pv-pill { display: inline-flex; align-items: center; gap: 7px; padding: 5px 12px; border-radius: 999px; background: #fdeec8; border: 1px solid #f6dc9b; color: #8a5a0c; font-size: 9.5px; font-weight: 800; letter-spacing: .6px; text-transform: uppercase; }
        .pv-pill.teal { background: #d4f5ee; border-color: #b4e6dc; color: #0f766e; }
        .pv-pill svg { width: 12px; height: 12px; }
        .pv h2 { margin: 10px 0 5px; font-size: 20px; font-weight: 800; letter-spacing: -.4px; color: #16252d; }
        .pv-head p { max-width: 400px; font-size: 12px; font-weight: 500; line-height: 1.6; color: #66717a; }
        .pv-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 10px; max-width: 360px; }
        .pv-btn { display: inline-flex; align-items: center; gap: 7px; padding: 8px 14px; border-radius: 999px; background: #fff; border: 1px solid #e3eaea; font-size: 10.5px; font-weight: 700; color: #34424b; transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease; }
        .pv-btn svg { width: 13px; height: 13px; }
        .pv-btn:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(15,92,110,.12); border-color: #bfe0dc; }
        .pv-btn.mint { background: #d4f5ee; border-color: #b4e6dc; color: #0f766e; }
        .pv-table-wrap { overflow-x: auto; border-radius: 16px; border: 1px solid #e8eeee; background: #fff; padding: 4px; }
        .pv-table { width: 100%; min-width: 760px; border-collapse: separate; border-spacing: 0; font-size: 11.5px; }
        .pv-table th { padding: 11px 14px; text-align: left; font-size: 9.5px; font-weight: 800; letter-spacing: .3px; color: #3a4650; background: #f0f5f8; white-space: nowrap; }
        .pv-table th:first-child { border-radius: 10px 0 0 10px; } .pv-table th:last-child { border-radius: 0 10px 10px 0; }
        .pv-table td { padding: 13px 14px; border-top: 1px solid #f0f4f4; color: #3a4650; white-space: nowrap; transition: background .25s ease; }
        .pv-table tbody tr:first-child td { border-top: none; }
        .pv-table tbody tr:hover td { background: #f5fbfa; }
        .pv-table .rid { font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 11px; font-weight: 800; color: #0f8a7e; }
        .lbl { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 999px; font-size: 9.5px; font-weight: 800; }
        .lbl::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor; animation: badgeDot 2.4s ease-in-out infinite; }
        .lbl.ok { color: #0f8a5e; background: #dcf5ea; } .lbl.hi { color: #d63a3a; background: #ffe4e4; } .lbl.mid { color: #c27a06; background: #fff0cf; }
        .pv.in .pv-table tbody tr { animation: rowIn .6s cubic-bezier(.2,.7,.2,1) backwards; animation-delay: calc(.3s + var(--r) * 90ms); }
        @keyframes rowIn { from { opacity: 0; transform: translateX(-18px); } }
        .pv-foot { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-top: 14px; padding: 0 6px; font-size: 10px; color: #7b8791; }
        .pv-priv { display: inline-flex; align-items: center; gap: 7px; }
        .pv-priv svg { width: 12px; height: 12px; color: #0f8a7e; }
        .pv-ver { font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 9.5px; }

        /* ===== FAQ DATASET ===== */
        .faq-sec { margin-bottom: 50px; scroll-margin-top: 90px; }
        .faq-head { text-align: center; margin-bottom: 26px; }
        .faq-head h2 { margin-top: 10px; font-size: clamp(22px, 3vw, 28px); font-weight: 800; letter-spacing: -.6px; color: #16252d; }
        .faq-list { display: grid; gap: 16px; max-width: 760px; margin: 0 auto; }
        .fq { --c: #0f9488; --cb: #d4f5ee; display: flex; gap: 16px; align-items: flex-start; padding: 22px 26px; border-radius: 20px; background: rgba(255,255,255,.95); border: 1px solid rgba(255,255,255,.95); box-shadow: 0 12px 34px rgba(15,92,110,.08); transition: transform .4s ease, box-shadow .4s ease; }
        .fq.c2 { --c: #e8654a; --cb: #ffe9e3; }
        .fq:hover { transform: translateY(-5px) translateX(4px); box-shadow: 0 22px 44px rgba(15,92,110,.14); }
        .fq-ic { flex-shrink: 0; display: grid; place-items: center; width: 38px; height: 38px; border-radius: 12px; background: var(--cb); color: var(--c); transition: transform .5s cubic-bezier(.3,1.6,.5,1), background .3s ease, color .3s ease; }
        .fq:hover .fq-ic { transform: rotate(-12deg) scale(1.12); background: var(--c); color: #fff; }
        .fq-ic svg { width: 18px; height: 18px; }
        .fq h3 { margin-bottom: 6px; font-size: 14.5px; font-weight: 800; color: #16252d; }
        .fq p { font-size: 12px; font-weight: 500; line-height: 1.7; color: #66717a; }

        /* ===== FOOTER ===== */
        .site-footer { text-align: left; padding: 0; margin-top: 10px; font-size: inherit; background: rgba(255,255,255,.88); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border-top: 1px solid rgba(15,118,110,.10); color: #4b5560; }
        .sf-inner { max-width: 1100px; margin: 0 auto; padding: 44px 28px 22px; }
        .sf-grid { display: grid; grid-template-columns: 1.25fr 1fr 1.1fr 1.1fr; gap: 36px; }
        .sf-logo { display: inline-flex; align-items: flex-end; gap: 3px; font-size: 20px; font-weight: 800; letter-spacing: -.4px; color: #16252d; }
        .sf-logo .dot { width: 8px; height: 8px; margin-bottom: 7px; border-radius: 2px; background: #0f8a7e; }
        .sf-brand p { margin: 14px 0 12px; font-size: 11px; line-height: 1.75; color: #66717a; max-width: 230px; }
        .sf-brand small { font-size: 10.5px; color: #7b8791; }
        .sf-col h4 { margin-bottom: 14px; font-size: 11.5px; font-weight: 800; letter-spacing: .5px; text-transform: uppercase; color: #16252d; }
        .sf-col a, .sf-col p { display: block; margin-bottom: 9px; font-size: 11px; line-height: 1.6; color: #66717a; transition: color .25s ease, transform .25s ease; }
        .sf-col a:hover { color: #0f766e; transform: translateX(4px); }
        .sf-col a.sf-mail { margin-top: 12px; font-weight: 800; color: #0f8a7e; }
        .sf-bottom { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-top: 30px; padding-top: 20px; border-top: 1px solid #edf1f1; font-size: 10.5px; color: #7b8791; }
        .sf-links { display: flex; gap: 22px; }
        .sf-links a { color: #7b8791; transition: color .25s ease; }
        .sf-links a:hover { color: #0f766e; }

        :root[data-theme="dark"] .pv, :root[data-theme="dark"] .fq { background: rgba(16,33,40,.94); border-color: var(--border); box-shadow: none; }
        :root[data-theme="dark"] .pv h2, :root[data-theme="dark"] .faq-head h2, :root[data-theme="dark"] .fq h3, :root[data-theme="dark"] .sf-logo, :root[data-theme="dark"] .sf-col h4 { color: #fff; }
        :root[data-theme="dark"] .pv-head p, :root[data-theme="dark"] .fq p, :root[data-theme="dark"] .sf-brand p, :root[data-theme="dark"] .sf-col a, :root[data-theme="dark"] .sf-col p { color: #b4c4c9; }
        :root[data-theme="dark"] .pv-pill { background: rgba(251,191,36,.14); border-color: rgba(251,191,36,.3); color: #fcd34d; }
        :root[data-theme="dark"] .pv-pill.teal, :root[data-theme="dark"] .pv-btn.mint { background: rgba(255,255,255,.08); border-color: var(--border); color: var(--secondary); }
        :root[data-theme="dark"] .pv-btn { background: rgba(255,255,255,.06); border-color: var(--border); color: #d3e1e5; }
        :root[data-theme="dark"] .pv-table-wrap { background: transparent; border-color: var(--border); }
        :root[data-theme="dark"] .pv-table th { background: rgba(255,255,255,.06); color: #d3e1e5; }
        :root[data-theme="dark"] .pv-table td { border-color: var(--border); color: #d3e1e5; }
        :root[data-theme="dark"] .pv-table tbody tr:hover td { background: rgba(255,255,255,.04); }
        :root[data-theme="dark"] .pv-table .rid { color: var(--secondary); }
        :root[data-theme="dark"] .fq-ic { background: rgba(255,255,255,.08); }
        :root[data-theme="dark"] .site-footer { background: rgba(8,19,33,.9); border-color: var(--border); }
        :root[data-theme="dark"] .sf-bottom { border-color: var(--border); }
        @media(max-width:900px) { .sf-grid { grid-template-columns: 1fr 1fr; } }
        @media(max-width:560px) { .pv { padding: 22px 16px 18px; } .pv-actions { justify-content: flex-start; } .sf-grid { grid-template-columns: 1fr; } .fq { padding: 18px 16px; } }

        /* Isi halaman */
        .faktor-body { width: 90%; max-width: 1100px; padding-top: 6px; }
        .body-deco.bs3, .body-deco.bs5 { display: none; }
        .section {
            padding: 26px 28px;
            margin-bottom: 20px;
            border-radius: 22px;
            background: rgba(255, 255, 255, .95);
            border: 1px solid rgba(255, 255, 255, .95);
            box-shadow: 0 12px 34px rgba(15, 92, 110, .08);
            scroll-margin-top: 90px;
        }
        .section h2 { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; font-size: 18px; font-weight: 800; color: #16252d; }
        .section h2::before { content: ''; width: 5px; height: 20px; border-radius: 4px; background: linear-gradient(180deg, #0f766e, #5eead4); }
        .section p { font-size: 14px; line-height: 1.7; color: #55606a; }
        .tbl-wrap { overflow-x: auto; margin-top: 14px; border-radius: 14px; border: 1px solid #dfeae8; }
        .tbl { width: 100%; border-collapse: collapse; font-size: 12.5px; background: #fff; }
        .tbl th { padding: 10px 14px; text-align: left; font-size: 10.5px; letter-spacing: .6px; text-transform: uppercase; color: #0f766e; background: #eaf6f4; white-space: nowrap; }
        .tbl td { padding: 10px 14px; border-top: 1px solid #edf3f2; color: #3a4650; }
        .tbl tr:hover td { background: #f6fbfa; }
        .tbl td:first-child { font-weight: 700; color: #1f2d36; }
        .tbl code { font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 11px; color: #0f766e; background: #e6f4f2; padding: 2px 7px; border-radius: 6px; }
        .tbl .pillc { padding: 2px 9px; border-radius: 999px; font-size: 10.5px; font-weight: 700; background: #eef3f3; color: #4b5560; }
        .tbl tr.target td { background: #fff7ea; }
        .tbl tr.target td:first-child { color: #b45309; }
        .checks { list-style: none; margin-top: 8px; display: grid; gap: 9px; padding: 0; }
        .checks li { position: relative; padding: 10px 14px 10px 42px; border-radius: 12px; background: #f5faf9; border: 1px solid #e1eeec; font-size: 13.5px; color: #3a4650; transition: transform .3s ease, border-color .3s ease; }
        .checks li:hover { transform: translateX(6px); border-color: #bfe0dc; }
        .checks li::before { content: '\2713'; position: absolute; left: 12px; top: 50%; transform: translateY(-50%); display: grid; place-items: center; width: 20px; height: 20px; border-radius: 50%; background: #0f766e; color: #fff; font-size: 11px; font-weight: 800; }

        :root[data-theme="dark"] .section { background: rgba(16, 33, 40, .94); border-color: var(--border); box-shadow: none; }
        :root[data-theme="dark"] .section h2 { color: #fff; }
        :root[data-theme="dark"] .section p { color: #b4c4c9; }
        :root[data-theme="dark"] .tbl-wrap { border-color: var(--border); }
        :root[data-theme="dark"] .tbl { background: transparent; }
        :root[data-theme="dark"] .tbl th { background: rgba(255,255,255,.06); color: var(--secondary); }
        :root[data-theme="dark"] .tbl td { border-color: var(--border); color: #d3e1e5; }
        :root[data-theme="dark"] .tbl td:first-child { color: #fff; }
        :root[data-theme="dark"] .tbl tr:hover td { background: rgba(255,255,255,.04); }
        :root[data-theme="dark"] .tbl code { background: rgba(255,255,255,.08); color: var(--secondary); }
        :root[data-theme="dark"] .tbl .pillc { background: rgba(255,255,255,.08); color: #d3e1e5; }
        :root[data-theme="dark"] .tbl tr.target td { background: rgba(251,191,36,.08); }
        :root[data-theme="dark"] .checks li { background: rgba(255,255,255,.04); border-color: var(--border); color: #d3e1e5; }

        @media(max-width:1000px) {
            .faktor-hero { width: 100%; }
            .dtiles { grid-template-columns: repeat(2, 1fr); }
        }
        @media(max-width:600px) {
            .faktor-hero { padding: 24px 18px 20px; min-height: 0; }
            .hero-eyebrow { margin-top: 28px; }
            .dtiles { grid-template-columns: 1fr; }
            .section { padding: 20px 18px; }
        }
        .note {
            margin-top: 26px;
            padding: 20px 22px;
            border-radius: 18px;
            background: rgba(230, 244, 242, .92);
            border: 1px solid var(--note-border);
            color: var(--note-text);
            font-size: 14px;
        }

        .js .reveal:not(.in) { opacity: 0; }
        .reveal.in { animation: riseIn .8s cubic-bezier(.2,.7,.2,1) var(--d, 0s) backwards; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .001ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .001ms !important;
            }
            .js .reveal:not(.in) { opacity: 1; }
        }

        footer {
            text-align: center;
            padding: 25px;
            color: var(--footer-text);
            border-top: 1px solid var(--border);
            font-size: 12px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media(max-width:1280px) {
            .nav-links {
                gap: 22px;
            }
        }

        @media(max-width:1180px) {
            .nav-clock-date {
                display: none;
            }

            .nav-links {
                gap: 18px;
            }
        }

        @media(max-width:1024px) {
            .navbar-container {
                gap: 14px;
            }

            .nav-links {
                gap: 12px;
            }

            .nav-links a {
                font-size: 12px;
            }
        }

        @media(max-width:960px) {
            .nav-links {
                display: none;
            }

            .nav-toggle {
                display: grid;
            }

            .mobile-menu {
                display: block;
            }

            .navbar-container {
                grid-template-columns: 1fr auto;
            }
        }

        @media(max-width:1000px) {
            .faktor-hero,
            .faktor-body {
                width: 100%;
            }
        }

        @media(max-width:800px) {
            .hero-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width:1000px) { .page-top { width: 100%; } }
        @media(max-width:600px) {
            .nav-clock::before { display: none; }
            .nav-actions {
                gap: 8px;
            }

            .nav-clock {
                padding: 0 8px;
            }

            .nav-login {
                padding: 0 14px;
                font-size: 13px;
            }

            .theme-toggle,
            .nav-toggle {
                width: 38px;
                height: 38px;
            }

            .container {
                padding: 0 20px;
            }

            .navbar .logo {
                font-size: 18px;
            }

            .navbar .logo-mark {
                width: 32px;
                height: 32px;
                border-radius: 10px;
            }

            .navbar .logo-mark svg {
                width: 18px;
                height: 18px;
            }

            .content-container {
                padding-top: 84px;
            }

            .faktor-hero {
                padding: 28px 20px 24px;
                border-radius: 22px;
            }

            .hero-deco.leaf { width: 220px; height: 220px; }
            .hero-deco.ripple { width: 200px; height: 200px; }
        }

        @media(max-width:420px) {
            .nav-clock {
                display: none;
            }
        }

        /* =========================
           ANIMASI
        ========================= */

        @keyframes riseIn {
            from { opacity: 0; transform: translateY(34px) scale(.97); }
            to   { opacity: 1; transform: none; }
        }
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-14px); }
            to   { opacity: 1; transform: none; }
        }
        @keyframes heroIn {
            from { opacity: 0; transform: translateY(40px) scale(.96); }
            to   { opacity: 1; transform: none; }
        }
        @keyframes kenBurns {
            from { transform: scale(1.02); }
            to   { transform: scale(1.12) translate(-1.5%, -1%); }
        }
        @keyframes floatA {
            0%, 100% { translate: 0 0; }
            50%      { translate: 0 -18px; }
        }
        @keyframes floatB {
            0%, 100% { translate: 0 0; }
            50%      { translate: 10px 16px; }
        }
        @keyframes spinSlow {
            to { rotate: 360deg; }
        }
        @keyframes pulseRing {
            0%, 100% { scale: 1; opacity: 1; }
            50%      { scale: 1.08; opacity: .7; }
        }
        @keyframes shimmerText {
            0%   { background-position: 0% 50%; }
            100% { background-position: 200% 50%; }
        }
        @keyframes badgeDot {
            0%, 100% { box-shadow: 0 0 0 0 rgba(125, 232, 216, .6); }
            50%      { box-shadow: 0 0 0 7px rgba(125, 232, 216, 0); }
        }

        /* Bar progres scroll */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 100%;
            z-index: 1100;
            transform-origin: left;
            transform: scaleX(0);
            background: linear-gradient(90deg, #0f766e, #7de8d8, #67e8f9);
            pointer-events: none;
        }

        /* Navbar masuk dari atas */
        .navbar { animation: fadeDown .7s cubic-bezier(.2,.7,.2,1) both; }

        /* Hero: muncul berurutan */
        .faktor-hero { animation: heroIn 1s cubic-bezier(.2,.7,.2,1) .1s both; }
        .faktor-hero-bg { animation: kenBurns 18s ease-in-out infinite alternate; }
        .hero-badge { animation: riseIn .8s cubic-bezier(.2,.7,.2,1) .45s both; }
        .hero-badge::before { animation: badgeDot 2.4s ease-in-out infinite; }
        .faktor-hero h1 { animation: riseIn .9s cubic-bezier(.2,.7,.2,1) .6s both; }
        .faktor-hero .hero-desc { animation: riseIn .9s cubic-bezier(.2,.7,.2,1) .78s both; }
        .stat-tile { animation: riseIn .8s cubic-bezier(.2,.7,.2,1) both; transition: transform .35s ease, background .35s ease; }
        .stat-tile:nth-child(1) { animation-delay: .95s; }
        .stat-tile:nth-child(2) { animation-delay: 1.05s; }
        .stat-tile:nth-child(3) { animation-delay: 1.15s; }
        .stat-tile:nth-child(4) { animation-delay: 1.25s; }
        .stat-tile:hover { transform: translateY(-5px); background: rgba(255, 255, 255, 0.18); }

        .faktor-hero h1 em {
            background: linear-gradient(90deg, #7de8d8, #ffffff, #67e8f9, #7de8d8);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
            animation: shimmerText 5s linear infinite;
        }

        /* Hiasan melayang pelan */
        .hero-deco.dl1 { animation: floatA 9s ease-in-out infinite; }
        .hero-deco.dl2 { animation: floatB 11s ease-in-out infinite; }
        .hero-deco.ripple { animation: pulseRing 6s ease-in-out infinite; }
        .hero-deco.blob { animation: floatB 14s ease-in-out infinite; }
        .body-deco.bs1 { animation: floatA 10s ease-in-out infinite; }
        .body-deco.bs2 { animation: floatB 12s ease-in-out infinite; }
        .body-deco.bs3 { animation: floatA 13s ease-in-out -4s infinite; }
        .body-deco.bs4 { animation: spinSlow 80s linear infinite; }

        /* Hormati pengguna yang menonaktifkan animasi */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .001ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .001ms !important;
                scroll-behavior: auto !important;
            }
            .js .reveal:not(.in) { opacity: 1; }
        }
    </style>
</head>

<body>

<div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="container navbar-container">

        <a href="{{ route('beranda') }}" class="logo">MindStat<span class="dot"></span></a>

        <div class="nav-links">
            <a href="{{ route('beranda') }}">Beranda</a>
            <a href="{{ route('detail.faktor') }}">Faktor</a>
            <a href="{{ route('detail.cara-kerja') }}">Cara Kerja</a>
            <a href="{{ route('detail.dataset') }}" class="active">Dataset</a>
            <a href="{{ route('detail.artikel') }}">Artikel</a>
            <a href="{{ route('detail.testimoni') }}">Testimoni</a>
            <a href="{{ route('detail.faq') }}">FAQ</a>
        </div>

        <div class="nav-actions">

            <div class="nav-clock" id="navClock">
                <span class="nav-clock-date" id="clockDate">--, -- --- ----</span>
                <span class="nav-clock-time">
                    <span id="clockHM">--:--</span><span class="sec">:<span id="clockS">--</span></span>
                </span>
            </div>

            <button type="button" id="themeToggle" class="theme-toggle"
                onclick="toggleTheme()" aria-label="Ganti tema"
                title="Ganti tema">
                <svg class="icon-moon" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                </svg>

                <svg class="icon-sun" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="5"/>
                    <line x1="12" y1="1" x2="12" y2="3"/>
                    <line x1="12" y1="21" x2="12" y2="23"/>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                    <line x1="1" y1="12" x2="3" y2="12"/>
                    <line x1="21" y1="12" x2="23" y2="12"/>
                </svg>
            </button>

            @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-primary nav-login">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary nav-login">
                    Log In
                </a>
            @endauth

            <button type="button" id="navToggle" class="nav-toggle"
                aria-label="Buka menu" aria-expanded="false"
                aria-controls="mobileMenu">

                <svg class="icon-burger" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>

                <svg class="icon-close" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="mobile-menu" id="mobileMenu">
        <ul>
            <li><a href="{{ route('beranda') }}">Beranda</a></li>
            <li><a href="{{ route('detail.faktor') }}">Faktor</a></li>
            <li><a href="{{ route('detail.cara-kerja') }}">Cara Kerja</a></li>
            <li><a href="{{ route('detail.dataset') }}" class="active">Dataset</a></li>
            <li><a href="{{ route('detail.artikel') }}">Artikel</a></li>
            <li><a href="{{ route('detail.testimoni') }}">Testimoni</a></li>
            <li><a href="{{ route('detail.faq') }}">FAQ</a></li>
        </ul>
    </div>
</nav>

<!-- KONTEN CARA KERJA -->
<main class="content-container">

    <!-- HERO FOTO + HIASAN DI BELAKANGNYA -->
    <div class="hero-wrap">
        <span class="hero-deco blob" aria-hidden="true"></span>
        <span class="hero-deco ripple" aria-hidden="true"></span>
        <span class="hero-deco leaf dl1" aria-hidden="true"></span>
        <span class="hero-deco leaf dl2" aria-hidden="true"></span>

        <section class="faktor-hero">
            <!-- Ganti foto di public/images/dataset-hero.jpg -->
            <img class="faktor-hero-bg" src="{{ asset('images/dataset-hero.jpg') }}"
                onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1800&q=80'"
                alt="Hutan pinus berkabut di kaki pegunungan" draggable="false">

            <div class="hero-top">
                <a class="back" href="{{ route('beranda') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    Kembali ke Beranda
                </a>
                <span class="hero-pill">Data &amp; Machine Learning Pipeline &bull; Repositori Ternormalisasi</span>
            </div>

            <div class="hero-eyebrow">Repositori Terbuka &amp; Riset Terkalibrasi</div>
            <h1 class="hero-title">Mengenal Dataset MindStat</h1>
            <p class="hero-desc">
                Dataset MindStat merupakan kumpulan data primer dan sekunder terkalibrasi yang
                dikumpulkan secara etis dari ribuan mahasiswa di seluruh perguruan tinggi Indonesia.
                Data ini dirancang khusus untuk menganalisis korelasi multivariat antara gaya hidup,
                tuntutan akademik, dan stabilitas psikologis sebagai fondasi model prediksi stres
                berbasis Machine Learning.
            </p>

            <div class="hero-cta">
                <a class="hbtn warm" href="#variabel">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.2 7.8 14.1 14.1 7.8 16.2 9.9 9.9 16.2 7.8"/></svg>
                    Eksplorasi Variabel Data
                </a>
                <a class="hbtn glass" href="#cuplikan">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v18"/></svg>
                    Lihat Cuplikan Tabel
                </a>
            </div>

            <div class="dtiles">
                <div class="dtile">
                    <div class="dt-head"><span class="dt-label">Sumber Data</span><span class="dt-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg></span></div>
                    <strong>Survei Nasional</strong>
                    <p>Riset kesejahteraan mental mahasiswa tervalidasi komisi etik independen.</p>
                </div>
                <div class="dtile t2">
                    <div class="dt-head"><span class="dt-label">Jumlah Data</span><span class="dt-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.7 4 3 9 3s9-1.3 9-3V5"/><path d="M3 12c0 1.7 4 3 9 3s9-1.3 9-3"/></svg></span></div>
                    <strong>15.420 Baris</strong>
                    <p>Data bersih pasca-pembersihan komprehensif dan eliminasi duplikasi.</p>
                </div>
                <div class="dtile t3">
                    <div class="dt-head"><span class="dt-label">Jumlah Atribut</span><span class="dt-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg></span></div>
                    <strong>24 Fitur</strong>
                    <p>12 prediktor utama, 8 demografis, serta 4 metrik validasi psikometrik.</p>
                </div>
                <div class="dtile">
                    <div class="dt-head"><span class="dt-label">Label Target</span><span class="dt-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8.3 10a.7.7 0 0 1-.6-1l3.7-6.1a.7.7 0 0 1 1.2 0L16.3 9a.7.7 0 0 1-.6 1z"/><rect x="3" y="14" width="7" height="7" rx="1"/><circle cx="17.5" cy="17.5" r="3.5"/></svg></span></div>
                    <strong>3 Tingkatan</strong>
                    <p>Klasifikasi terstandarisasi: Stres Rendah, Sedang, dan Tinggi.</p>
                </div>
            </div>
        </section>
    </div>

    <div class="faktor-body">

        <!-- HIASAN LATAR -->
        <span class="body-deco bs1" aria-hidden="true"></span>
        <span class="body-deco bs2" aria-hidden="true"></span>
        <span class="body-deco bs3" aria-hidden="true"></span>
        <span class="body-deco bs4" aria-hidden="true"></span>
        <span class="body-deco bs5" aria-hidden="true"></span>
        <span class="body-deco bs6" aria-hidden="true"></span>
        <span class="body-deco glow g1" aria-hidden="true"></span>
        <span class="body-deco glow g2" aria-hidden="true"></span>

        <section class="taxo" id="variabel">
            <div class="taxo-head">
                <div>
                    <span class="taxo-pill"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>Struktur Taksonomi Fitur</span>
                    <h2>Apa yang Terdapat dalam Dataset MindStat?</h2>
                </div>
                <p>Dataset dibangun dari 4 pilar variabel multidimensi yang merekam keseharian mahasiswa tanpa mengorbankan privasi identitas individual.</p>
            </div>
            <div class="taxo-grid">
            <article class="taxo-card c1">
                <div class="tx-top"><span class="tx-dim">Dimensi 01 &bull; Konteks</span><span class="tx-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg></span></div>
                <h3>Karakteristik &amp; Demografis Mahasiswa</h3>
                <p>Merekam konteks dasar lingkungan tempat mahasiswa bertumbuh dan belajar, mencakup tingkatan semester serta dinamika tempat tinggal yang mempengaruhi tingkat kemandirian.</p>
                <div class="tx-box"><div class="tx-box-t">Contoh Atribut Kunci:</div><div class="tx-chips"><span class="tchip" style="--k:0">Semester Perkuliahan (1–14)</span><span class="tchip" style="--k:1">Rumpun Ilmu / Fakultas</span><span class="tchip" style="--k:2">Status Hunian (Kos / Rumah)</span><span class="tchip" style="--k:3">Durasi Perjalanan Kampus</span></div></div>
            </article>
            <article class="taxo-card c2">
                <div class="tx-top"><span class="tx-dim">Dimensi 02 &bull; Kebiasaan</span><span class="tx-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg></span></div>
                <h3>Aktivitas Harian &amp; Gaya Hidup</h3>
                <p>Menangkap ritme sirkadian dan kebiasaan fisik harian mahasiswa. Variabel ini menjadi prediktor paling sensitif terhadap fluktuasi kelelahan fisik maupun kognitif.</p>
                <div class="tx-box"><div class="tx-box-t">Contoh Atribut Kunci:</div><div class="tx-chips"><span class="tchip" style="--k:0">Rata-rata Durasi Tidur (Jam/Hari)</span><span class="tchip" style="--k:1">Frekuensi Olahraga Mingguan</span><span class="tchip" style="--k:2">Total Screen-Time Gadget</span><span class="tchip" style="--k:3">Konsumsi Kafein &amp; Pola Makan</span></div></div>
            </article>
            <article class="taxo-card c3">
                <div class="tx-top"><span class="tx-dim">Dimensi 03 &bull; Beban</span><span class="tx-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></span></div>
                <h3>Beban Akademik &amp; Lingkungan</h3>
                <p>Mengukur bobot tekanan eksternal dari perkuliahan dan tuntutan sosial, seperti akumulasi beban kredit perkuliahan dan persiapan tugas akhir yang intensif.</p>
                <div class="tx-box"><div class="tx-box-t">Contoh Atribut Kunci:</div><div class="tx-chips"><span class="tchip" style="--k:0">Beban SKS Semester Aktif</span><span class="tchip" style="--k:1">Kerapatan Deadline Tugas</span><span class="tchip" style="--k:2">Keterlibatan Organisasi Kemahasiswaan</span><span class="tchip" style="--k:3">Indeks Tekanan Finansial UKT</span></div></div>
            </article>
            <article class="taxo-card c4">
                <div class="tx-top"><span class="tx-dim">Dimensi 04 &bull; Psikometrik</span><span class="tx-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5a3 3 0 1 0-5.997.125 4 4 0 0 0-2.526 5.77 4 4 0 0 0 .556 6.588A4 4 0 1 0 12 18Z"/><path d="M12 5a3 3 0 1 1 5.997.125 4 4 0 0 1 2.526 5.77 4 4 0 0 1-.556 6.588A4 4 0 1 1 12 18Z"/><path d="M12 5v13"/></svg></span></div>
                <h3>Variabel Psikologis &amp; Skor Validasi</h3>
                <p>Instrumen self-report klinis yang diadaptasi dari skala psikologi teruji (DASS-21 dan Perceived Stress Scale) untuk mengukur kapasitas resiliensi serta sistem dukungan sosial.</p>
                <div class="tx-box"><div class="tx-box-t">Contoh Atribut Kunci:</div><div class="tx-chips"><span class="tchip" style="--k:0">Skor Skala PSS-10 Baku</span><span class="tchip" style="--k:1">Indeks Regulasi Emosi Diri</span><span class="tchip" style="--k:2">Tingkat Dukungan Peer / Sahabat</span><span class="tchip" style="--k:3">Label Klasifikasi Stres Ground-Truth</span></div></div>
            </article>
            </div>
        </section>

        <section class="pw" id="pipeline">
            <span class="pw-pill"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="15" width="6" height="6" rx="1"/><path d="M9 6h4a3 3 0 0 1 3 3v6"/></svg>End-to-End Pipeline</span>
            <h2>Tahapan Lengkap Pengolahan &amp; Pembersihan Dataset</h2>
            <p class="pw-desc">Sebelum dikonsumsi oleh algoritma Machine Learning, data mentah melewati 6 tahapan pembersihan ketat untuk menjamin ketiadaan bias, akurasi tinggi, dan konsistensi matematis.</p>
            <div class="pw-grid">
                <article class="pcard c1" data-d="0.00s" style="--n:0">
                    <div class="pc-top"><span class="pc-no">01</span><span class="pc-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="5" r="2"/><circle cx="6" cy="19" r="2"/><circle cx="18" cy="12" r="2"/><path d="M6 7v10M8 5h4a4 4 0 0 1 4 4v1M8 19h4a4 4 0 0 0 4-4v-1"/></svg></span></div>
                    <h3>Pemeriksaan Struktur &amp; Tipe Data</h3>
                    <p>Audit skema kolom, verifikasi tipe data kategorikal versus numerik kontinu, serta penetapan rentang nilai logis untuk tiap variabel.</p>
                </article>
                <article class="pcard c2" data-d="0.12s" style="--n:1">
                    <div class="pc-top"><span class="pc-no">02</span><span class="pc-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 3H2l8 9.5V19l4 2v-8.5z"/></svg></span></div>
                    <h3>Deteksi Nilai Kosong &amp; Duplikat</h3>
                    <p>Imputasi cerdas (Median untuk data berskew, KNN Imputer untuk multivariat) serta eliminasi rekaman responden ganda secara deterministik.</p>
                </article>
                <article class="pcard c3" data-d="0.24s" style="--n:2">
                    <div class="pc-top"><span class="pc-no">03</span><span class="pc-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4z"/><path d="M19 15l.8 2 2 .8-2 .8-.8 2-.8-2-2-.8 2-.8z"/></svg></span></div>
                    <h3>Pembersihan Outlier &amp; Anomali</h3>
                    <p>Metode Interquartile Range (IQR) dan Isolation Forest digunakan untuk memangkas respons kuesioner yang tidak realistis (misal tidur 24 jam berturut-turut).</p>
                </article>
                <article class="pcard c1" data-d="0.10s" style="--n:3">
                    <div class="pc-top"><span class="pc-no">04</span><span class="pc-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 4v14M3 14l4 4 4-4M17 20V6M13 10l4-4 4 4"/></svg></span></div>
                    <h3>Rekayasa Fitur &amp; Encoding</h3>
                    <p>Transformasi One-Hot Encoding pada variabel nominal dan ekstraksi fitur baru seperti rasio waktu belajar terhadap durasi tidur restoratif.</p>
                </article>
                <article class="pcard c2" data-d="0.22s" style="--n:4">
                    <div class="pc-top"><span class="pc-no">05</span><span class="pc-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="8" width="20" height="8" rx="1.5"/><path d="M6 8v3M10 8v4M14 8v3M18 8v4"/></svg></span></div>
                    <h3>Normalisasi &amp; Standarisasi</h3>
                    <p>Penyelarasan skala seluruh prediktor numerik menggunakan Standard Scaler (Z-Score) agar fitur bernilai besar tidak mendominasi model analitik.</p>
                </article>
                <article class="pcard c3" data-d="0.34s" style="--n:5">
                    <div class="pc-top"><span class="pc-no">06</span><span class="pc-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3v6a3 3 0 0 0 3 3h6a3 3 0 0 1 3 3v6"/><circle cx="6" cy="3" r="1.5"/><circle cx="18" cy="21" r="1.5"/></svg></span></div>
                    <h3>Partisi &amp; Validasi Silang</h3>
                    <p>Pembagian 80% data latih (training) dan 20% data uji (test) dengan teknik Stratified 5-Fold Cross Validation demi mencegah overfitting.</p>
                </article>
            </div>
        </section>

        <section class="pv" id="cuplikan">
            <div class="pv-head">
                <div>
                    <span class="pv-pill"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>Pratinjau Data Riil</span>
                    <h2>Kutipan Sampel Data &amp; Distribusi Statistik</h2>
                    <p>Menampilkan 5 observasi acak dari kumpulan data teranonimkan pasca-transformasi skalar.</p>
                </div>
                <div class="pv-actions">
                    <a class="pv-btn" href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>Metadata (.JSON)</a>
                    <a class="pv-btn" href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v18"/></svg>Skema Kamus (.CSV)</a>
                    <a class="pv-btn mint" href="#faq"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>Protokol Anonimitas</a>
                </div>
            </div>
            <div class="pv-table-wrap">
                <table class="pv-table">
                    <thead><tr><th>ID Responden</th><th>Semester</th><th>Durasi Tidur</th><th>Screen-Time</th><th>Beban SKS</th><th>Skor PSS-10</th><th>Klasifikasi Stres (Label)</th></tr></thead>
                    <tbody>
                        <tr style="--r:0"><td class="rid">#MS-09412</td><td>Semester 3</td><td>7.5 Jam / hari</td><td>4.2 Jam</td><td>20 SKS</td><td>14 (Rendah)</td><td><span class="lbl ok">Stres Rendah</span></td></tr>
                        <tr style="--r:1"><td class="rid">#MS-09413</td><td>Semester 7</td><td>4.8 Jam / hari</td><td>8.5 Jam</td><td>24 SKS + Skripsi</td><td>28 (Tinggi)</td><td><span class="lbl hi">Stres Tinggi</span></td></tr>
                        <tr style="--r:2"><td class="rid">#MS-09414</td><td>Semester 5</td><td>6.0 Jam / hari</td><td>6.1 Jam</td><td>21 SKS</td><td>19 (Moderat)</td><td><span class="lbl mid">Stres Sedang</span></td></tr>
                        <tr style="--r:3"><td class="rid">#MS-09415</td><td>Semester 1</td><td>8.0 Jam / hari</td><td>3.8 Jam</td><td>18 SKS</td><td>11 (Rendah)</td><td><span class="lbl ok">Stres Rendah</span></td></tr>
                        <tr style="--r:4"><td class="rid">#MS-09416</td><td>Semester 8</td><td>5.2 Jam / hari</td><td>7.9 Jam</td><td>12 SKS (Revisi)</td><td>25 (Tinggi)</td><td><span class="lbl hi">Stres Tinggi</span></td></tr>
                    </tbody>
                </table>
            </div>
            <div class="pv-foot">
                <span class="pv-priv"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>Identitas pribadi (NIM, Nama, Alamat IP) tidak pernah disimpan di repositori.</span>
                <span class="pv-ver">v2.4.0-dataset-stable &bull; Diperbarui Nov 2026</span>
            </div>
        </section>

        <section class="faq-sec" id="faq">
            <div class="faq-head">
                <span class="pv-pill teal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="8" width="13" height="13" rx="2"/><path d="M4 16V5a2 2 0 0 1 2-2h11"/></svg>Transparansi &amp; Etika Riset</span>
                <h2>Pertanyaan Seputar Dataset MindStat</h2>
            </div>
            <div class="faq-list">
            <article class="fq c1" data-d="0.00s">
                <span class="fq-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><circle cx="12" cy="11" r="2"/><path d="M12 13v2"/></svg></span>
                <div><h3>Apakah dataset ini mencakup data pribadi sensitif mahasiswa?</h3><p>Tidak. Seluruh data mentah telah melalui protokol de-identifikasi total (k-anonymity) sesuai dengan amanat Undang-Undang Perlindungan Data Pribadi (UU PDP). Tidak ada atribut identitas langsung seperti nama lengkap, nomor induk mahasiswa (NIM), alamat spesifik, kontak ponsel, maupun informasi biologis yang tersimpan.</p></div>
            </article>
            <article class="fq c2" data-d="0.12s">
                <span class="fq-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 3v6h-6"/></svg></span>
                <div><h3>Bagaimana dan seberapa sering dataset diperbarui?</h3><p>Dataset diperbarui secara berkala pada setiap pergantian semester akademik (Januari dan Juli). Pembaruan ini bertujuan merefleksikan pergeseran pola beban belajar digital, dinamika metode perkuliahan hibrida, serta tren kebiasaan istirahat mahasiswa terkini.</p></div>
            </article>
            </div>
        </section>

    </div>

</main>

<footer class="site-footer">
    <div class="sf-inner">
        <div class="sf-grid">
            <div class="sf-brand">
                <a href="{{ route('beranda') }}" class="sf-logo">MindStat<span class="dot"></span></a>
                <p>Platform komprehensif prediksi risiko stres mahasiswa berbasis algoritma Machine Learning terkalibrasi untuk lingkungan akademik yang lebih sehat.</p>
                <small>Terdaftar di Inovasi AI Riset Perguruan Tinggi</small>
            </div>
            <div class="sf-col">
                <h4>Navigasi Platform</h4>
                <a href="{{ route('beranda') }}">Beranda Utama</a>
                <a href="{{ route('detail.faktor') }}">Faktor Determinan</a>
                <a href="{{ route('detail.cara-kerja') }}">Alur &amp; Cara Kerja</a>
                <a href="{{ route('detail.dataset') }}">Repositori Dataset</a>
            </div>
            <div class="sf-col">
                <h4>Etika &amp; Privasi</h4>
                <a href="#">Kebijakan Privasi Pengguna</a>
                <a href="#">Transparansi Algoritma Machine Learning</a>
                <a href="#">Protokol Keamanan Data Mahasiswa</a>
                <a href="{{ route('beranda') }}#bantuan">Pusat Bantuan &amp; Layanan Krisis</a>
            </div>
            <div class="sf-col">
                <h4>Kontak Konseling</h4>
                <p>Layanan pendampingan rujukan psikologis kampus tersedia Senin - Jumat (08.00 - 17.00 WIB).</p>
                <a class="sf-mail" href="mailto:kontak@mindstat.id">kontak@mindstat.id &bull; +62 811-2345-6789</a>
            </div>
        </div>
        <div class="sf-bottom">
            <span>&copy; {{ date('Y') }} MindStat Indonesia. Hak Cipta Dilindungi Undang-Undang.</span>
            <span class="sf-links"><a href="#">Syarat Ketentuan</a><a href="#">Pedoman Riset</a><a href="#">Hubungi Kami</a></span>
        </div>
    </div>
</footer>

<script>
    // JAM DIGITAL
    function updateClock() {
        const now = new Date();

        const date = now.toLocaleDateString('id-ID', {
            weekday: 'short',
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });

        document.getElementById('clockDate').textContent = date;

        document.getElementById('clockHM').textContent =
            String(now.getHours()).padStart(2, '0') + ':' +
            String(now.getMinutes()).padStart(2, '0');

        document.getElementById('clockS').textContent =
            String(now.getSeconds()).padStart(2, '0');
    }

    updateClock();
    setInterval(updateClock, 1000);

    // MODE GELAP DAN TERANG
    function toggleTheme() {
        const root = document.documentElement;

        const currentTheme = root.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        root.setAttribute('data-theme', newTheme);
        try { localStorage.setItem('mindstat-theme', newTheme); } catch (e) {}
    }

    // MENU HAMBURGER
    const navToggle = document.getElementById('navToggle');
    const mobileMenu = document.getElementById('mobileMenu');

    navToggle.addEventListener('click', function () {
        navToggle.classList.toggle('open');
        mobileMenu.classList.toggle('open');

        const isOpen = navToggle.classList.contains('open');

        navToggle.setAttribute('aria-expanded', isOpen);
    });

    // Tutup menu setelah link dipilih
    document.querySelectorAll('.mobile-menu a').forEach(function(link) {
        link.addEventListener('click', function() {
            navToggle.classList.remove('open');
            mobileMenu.classList.remove('open');
            navToggle.setAttribute('aria-expanded', 'false');
        });
    });

    // ANIMASI: bar progres, reveal kartu, hitung angka
    (function () {
        const bar = document.getElementById('scrollProgress');
        function onScroll() {
            const h = document.documentElement.scrollHeight - window.innerHeight;
            bar.style.transform = 'scaleX(' + (h > 0 ? Math.min(window.scrollY / h, 1) : 0) + ')';
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        // Kartu muncul berurutan saat masuk layar
        const targets = document.querySelectorAll('.taxo-head, .taxo-card, .pw, .pcard, .pv, .faq-head, .fq');
        targets.forEach(function (el, i) {
            el.classList.add('reveal');
            el.style.setProperty('--d', (el.dataset.d ? parseFloat(el.dataset.d) : (el.classList.contains('taxo-card') ? ((i - 1) % 2) * 0.14 : 0)) + 's');
        });

        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) {
                        e.target.classList.add('in');
                        io.unobserve(e.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
            targets.forEach(function (el) { io.observe(el); });
        } else {
            targets.forEach(function (el) { el.classList.add('in'); });
        }

        // Kartu langkah yang berada di tengah layar menjadi aktif
        (function () {
            const cards = document.querySelectorAll('.step');
            if (!('IntersectionObserver' in window)) return;
            const ob = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) {
                        cards.forEach(function (c) { c.classList.toggle('active', c === e.target); });
                    }
                });
            }, { rootMargin: '-42% 0px -42% 0px' });
            cards.forEach(function (c) { ob.observe(c); });
        })();

        // Hitung angka pada kotak statistik hero
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        document.querySelectorAll('[data-count]').forEach(function (el) {
            const end = parseFloat(el.getAttribute('data-count'));
            const dec = parseInt(el.getAttribute('data-dec') || '0', 10);
            const suf = el.getAttribute('data-suf') || '';
            if (reduce) return;
            const start = performance.now() + 1000, dur = 1600;
            el.textContent = (0).toFixed(dec) + suf;
            function tick(now) {
                const t = Math.max(0, Math.min((now - start) / dur, 1));
                const eased = 1 - Math.pow(1 - t, 3);
                el.textContent = (end * eased).toFixed(dec) + suf;
                if (t < 1) requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);
        });
    })();
</script>

</body>
</html>