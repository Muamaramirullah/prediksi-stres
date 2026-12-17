<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Artikel | MindStat</title>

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

        /* ===== NAVBAR (versi artikel) ===== */
        .nav-links { gap: 4px; }
        .nav-links a { white-space: nowrap; padding: 6px 12px; border-bottom: none; border-radius: 999px; transition: background .3s ease, color .3s ease; }
        .nav-links a:hover { background: rgba(15, 118, 110, .08); border-bottom: none; }
        .nav-links a.active { background: #d8efeb; color: #0f6f68; font-weight: 800; border-bottom: none; }
        .nav-clock { background: rgba(232, 242, 247, .9); border-color: rgba(15, 92, 110, .10); }
        .nav-clock::before { display: none; }
        .nav-clock svg { width: 13px; height: 13px; color: #0f766e; flex-shrink: 0; }
        .tes-btn { height: 38px; padding: 0 20px; font-size: 12px; font-weight: 800; background: linear-gradient(135deg, #0f766e, #0b5f5a) !important; box-shadow: 0 8px 18px rgba(15, 118, 110, .28); transition: transform .3s ease, box-shadow .3s ease; }
        .tes-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 24px rgba(15, 118, 110, .36); }
        @media(max-width:1180px) { .nav-links a { padding: 6px 9px; font-size: 12.5px; } .tes-btn { padding: 0 14px; } .nav-actions { gap: 8px; } }
        .avatar { display: grid; place-items: center; width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, #b5533c, #8e3b27); color: #fff; font-size: 13px; font-weight: 800; box-shadow: 0 4px 10px rgba(0,0,0,.18); }

        /* ===== HERO ARTIKEL ===== */
        .content-container { max-width: 1150px; padding-top: 88px; }
        .art-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; width: 78%; max-width: 940px; margin: 0 auto 14px; font-size: 11.5px; font-weight: 600; animation: fadeDown .7s cubic-bezier(.2,.7,.2,1) .15s both; }
        .art-top a { display: inline-flex; align-items: center; gap: 7px; color: #34424b; transition: color .25s ease, gap .25s ease; }
        .art-top a svg { width: 13px; height: 13px; }
        .art-top a:hover { color: #0f766e; gap: 10px; }
        .crumb { color: #8794a0; }
        .crumb b { color: #0f6f68; font-weight: 800; }
        .faktor-hero {
            width: 78%;
            max-width: 940px;
            min-height: 355px;
            padding: 42px 42px 38px;
            align-items: center;
            justify-content: flex-start;
            text-align: center;
            border-radius: 28px;
        }
        .faktor-hero::before { background: linear-gradient(180deg, rgba(8,32,40,.38) 0%, rgba(8,32,40,.28) 45%, rgba(8,32,40,.72) 100%); }
        .art-pill { display: inline-flex; align-items: center; gap: 8px; padding: 6px 16px; border-radius: 999px; background: rgba(10, 30, 36, .5); border: 1px solid rgba(255,255,255,.16); color: #7de8d8; font-size: 10.5px; font-weight: 800; -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); animation: riseIn .8s cubic-bezier(.2,.7,.2,1) .45s both; }
        .art-pill svg { width: 13px; height: 13px; }
        .faktor-hero h1.art-title { margin: 14px 0 12px; max-width: 780px; font-size: clamp(25px, 3.6vw, 38px); font-weight: 800; line-height: 1.18; letter-spacing: -.8px; text-shadow: 0 4px 24px rgba(0,0,0,.35); animation: riseIn .9s cubic-bezier(.2,.7,.2,1) .6s both; }
        .art-title .gold { background: linear-gradient(90deg, #fcd34d, #fb923c); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: transparent; }
        .art-title .mint { background: linear-gradient(90deg, #e9ddc2, #5eead4 70%); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: transparent; background-size: 200% auto; animation: shimmerText 6s linear infinite; }
        .faktor-hero .hero-desc { max-width: 640px; font-size: 14px; line-height: 1.65; }
        .art-tiles { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; width: 100%; margin: 24px auto 0; }
        .atile { --c: #5eead4; text-align: left; padding: 12px 14px 12px; border-radius: 13px; background: rgba(255,255,255,.13); border: 1px solid rgba(255,255,255,.20); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); animation: riseIn .8s cubic-bezier(.2,.7,.2,1) both; transition: transform .35s ease, background .35s ease; }
        .atile:nth-child(1) { animation-delay: .95s; } .atile:nth-child(2) { animation-delay: 1.05s; } .atile:nth-child(3) { animation-delay: 1.15s; } .atile:nth-child(4) { animation-delay: 1.25s; }
        .atile:hover { transform: translateY(-5px); background: rgba(255,255,255,.22); }
        .atile.t2 { --c: #fcd34d; } .atile.t3 { --c: #fb8f7a; } .atile.t4 { --c: #67e8f9; }
        .at-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
        .at-head strong { font-size: 21px; font-weight: 800; letter-spacing: -.3px; line-height: 1.2; color: #fff; }
        .at-head svg { width: 16px; height: 16px; color: var(--c); animation: floatA 4.5s ease-in-out infinite; }
        .atile b { display: block; margin-top: 2px; font-size: 10px; font-weight: 800; color: rgba(255,255,255,.92); }
        .atile span { display: block; font-size: 10.5px; font-weight: 500; color: rgba(255,255,255,.78); }

        /* ===== ARTIKEL ===== */
        .faktor-body { width: 90%; max-width: 1100px; padding-top: 10px; }
        .body-deco.bs3, .body-deco.bs5 { display: none; }
        .art-head { text-align: center; margin-bottom: 26px; }
        .art-head .pv-pill { display: inline-flex; }
        .art-head h2 { margin-top: 10px; font-size: clamp(22px, 3vw, 28px); font-weight: 800; letter-spacing: -.6px; color: #16252d; }
        .art-head p { max-width: 520px; margin: 8px auto 0; font-size: 12.5px; color: #66717a; line-height: 1.65; }
        .art-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; align-items: start; }
        .acard { --c: #0f9488; --cb: #d4f5ee; --g1: #cdeee8; --g2: #9ad9d0;
            position: relative; overflow: hidden; border-radius: 24px; background: rgba(255,255,255,.96); border: 1px solid rgba(255,255,255,.95);
            box-shadow: 0 14px 38px rgba(15,92,110,.09); transition: transform .4s ease, box-shadow .4s ease; }
        .acard.c2 { --c: #6d5be0; --cb: #ebe8ff; --g1: #dcd7ff; --g2: #b6adf5; }
        .acard.c3 { --c: #e5603f; --cb: #ffe6dd; --g1: #ffe0d4; --g2: #fbb6a1; }
        .acard:hover { transform: translateY(-8px); box-shadow: 0 26px 54px rgba(15,92,110,.16); }
        .av { position: relative; height: 140px; display: grid; place-items: center; overflow: hidden; background: linear-gradient(135deg, var(--g1), var(--g2)); }
        .av::before, .av::after { content: ''; position: absolute; border-radius: 50%; background: rgba(255,255,255,.35); }
        .av::before { width: 120px; height: 120px; left: -30px; top: -40px; animation: floatB 8s ease-in-out infinite; }
        .av::after { width: 90px; height: 90px; right: -20px; bottom: -34px; animation: floatA 9s ease-in-out infinite; }
        .av-ic { position: relative; z-index: 1; display: grid; place-items: center; width: 62px; height: 62px; border-radius: 20px; background: rgba(255,255,255,.92); color: var(--c); box-shadow: 0 12px 26px rgba(0,0,0,.12); animation: floatA 5s ease-in-out infinite; transition: transform .5s cubic-bezier(.3,1.6,.5,1); }
        .acard:hover .av-ic { transform: rotate(-8deg) scale(1.12); }
        .av-ic svg { width: 28px; height: 28px; }
        .ac-body { padding: 20px 22px 22px; }
        .ac-cat { display: inline-block; padding: 3px 11px; border-radius: 999px; background: var(--cb); color: var(--c); font-size: 9.5px; font-weight: 800; letter-spacing: .6px; text-transform: uppercase; }
        .acard h2 { margin: 11px 0 7px; font-size: 16.5px; font-weight: 800; letter-spacing: -.2px; line-height: 1.35; color: #16252d; }
        .acard p { font-size: 12.5px; font-weight: 500; line-height: 1.7; color: #66717a; }
        .article-button { display: inline-flex; align-items: center; gap: 8px; margin-top: 16px; padding: 9px 16px; border: 0; border-radius: 999px; background: var(--c); color: #fff; font-family: inherit; font-size: 12px; font-weight: 800; cursor: pointer; transition: transform .3s ease, box-shadow .3s ease, gap .3s ease; }
        .article-button svg { width: 13px; height: 13px; transition: transform .4s ease; }
        .article-button:hover { transform: translateY(-2px); gap: 11px; box-shadow: 0 10px 20px rgba(0,0,0,.16); }
        .acard.open .article-button svg { transform: rotate(180deg); }
        .article-body { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .5s cubic-bezier(.2,.7,.2,1); }
        .article-body > div { overflow: hidden; }
        .acard.open .article-body { grid-template-rows: 1fr; }
        .article-body p { margin-top: 14px; padding-top: 14px; border-top: 1px dashed #dfe8e8; font-size: 12.5px; }
        .acard.in .ac-cat, .acard.in h2, .acard.in .ac-body > p { animation: riseIn .7s cubic-bezier(.2,.7,.2,1) backwards; }
        .acard.in .ac-cat { animation-delay: .3s; } .acard.in h2 { animation-delay: .4s; } .acard.in .ac-body > p { animation-delay: .5s; }

        :root[data-theme="dark"] .nav-links a.active { background: rgba(94,234,212,.14); color: var(--secondary); }
        :root[data-theme="dark"] .nav-clock { background: rgba(255,255,255,.06); }
        :root[data-theme="dark"] .art-top a { color: #d3e1e5; }
        :root[data-theme="dark"] .art-head h2, :root[data-theme="dark"] .acard h2 { color: #fff; }
        :root[data-theme="dark"] .art-head p, :root[data-theme="dark"] .acard p { color: #b4c4c9; }
        :root[data-theme="dark"] .acard { background: rgba(16,33,40,.94); border-color: var(--border); box-shadow: none; }
        :root[data-theme="dark"] .pv-pill { background: rgba(255,255,255,.08); border-color: var(--border); color: var(--secondary); }
        :root[data-theme="dark"] .article-body p { border-color: var(--border); }
        @media(max-width:1000px) { .faktor-hero, .art-top { width: 100%; } .art-tiles { width: 100%; grid-template-columns: repeat(2, 1fr); } .art-grid { grid-template-columns: repeat(2, 1fr); } }
        @media(max-width:640px) { .faktor-hero { padding: 24px 18px 20px; } .art-grid { grid-template-columns: 1fr; } }

        /* ===== PENCARIAN, FILTER, ARTIKEL UTAMA ===== */
        .art-tools { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; margin-bottom: 18px; }
        .art-search { position: relative; flex: 1 1 320px; max-width: 440px; }
        .art-search svg { position: absolute; left: 16px; top: 50%; width: 17px; height: 17px; transform: translateY(-50%); color: #0f8a7e; pointer-events: none; transition: transform .3s ease; }
        .art-search:focus-within svg { transform: translateY(-50%) scale(1.15); }
        .art-search input { width: 100%; padding: 13px 18px 13px 44px; border: 1px solid #e3eaea; border-radius: 999px; background: #fff; font-family: inherit; font-size: 12.5px; font-weight: 500; color: var(--text); outline: none; box-shadow: 0 8px 22px rgba(15,92,110,.07); transition: box-shadow .3s ease, border-color .3s ease; }
        .art-search input::placeholder { color: #8794a0; }
        .art-search input:focus { border-color: #5eead4; box-shadow: 0 0 0 4px rgba(94,234,212,.22), 0 10px 26px rgba(15,92,110,.10); }
        .art-count { padding: 7px 16px; border-radius: 999px; background: #ece8fb; color: #3d3a63; font-size: 11px; font-weight: 600; }
        .art-count b { color: #0f766e; font-weight: 800; display: inline-block; }
        .art-count b.bump { animation: bump .4s cubic-bezier(.3,1.6,.5,1); }
        @keyframes bump { 50% { transform: scale(1.5); } }
        .art-chips { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 24px; }
        .cchip { padding: 9px 20px; border: 0; border-radius: 999px; background: rgba(230, 236, 242, .9); color: #34424b; font-family: inherit; font-size: 11.5px; font-weight: 700; cursor: pointer; transition: transform .3s ease, background .3s ease, color .3s ease, box-shadow .3s ease; animation: chipIn .55s cubic-bezier(.3,1.5,.5,1) backwards; animation-delay: calc(.2s + var(--k) * 70ms); }
        @keyframes chipIn { from { opacity: 0; transform: translateY(10px) scale(.85); } }
        .cchip:hover { transform: translateY(-3px); background: rgba(210, 224, 232, .95); }
        .cchip.active { background: #0f766e; color: #fff; box-shadow: 0 8px 18px rgba(15,118,110,.3); }
        .art-empty { padding: 30px 16px; text-align: center; font-size: 13px; color: #66717a; }

        .acard.feat { display: grid; grid-template-columns: 40% 1fr; margin-bottom: 22px; border-radius: 26px; }
        .fimg { position: relative; min-height: 280px; overflow: hidden; background: linear-gradient(135deg, #cdeee8, #9ad9d0); }
        .fimg img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 1.2s ease; animation: kenBurns 20s ease-in-out infinite alternate; }
        .acard.feat:hover .fimg img { transform: scale(1.06); }
        .f-badge { position: absolute; left: 0; top: 14px; padding: 6px 16px 6px 12px; border-radius: 0 999px 999px 0; background: #9a3a28; color: #fff; font-size: 9.5px; font-weight: 800; letter-spacing: .6px; text-transform: uppercase; box-shadow: 0 8px 18px rgba(0,0,0,.2); animation: slideIn .8s cubic-bezier(.2,.7,.2,1) .5s backwards; }
        @keyframes slideIn { from { transform: translateX(-100%); } }
        .fbody { display: flex; flex-direction: column; padding: 26px 28px 0; min-width: 0; }
        .f-meta { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .f-read { display: inline-flex; align-items: center; gap: 6px; font-size: 10.5px; font-weight: 700; color: #4b5560; }
        .f-read svg { width: 13px; height: 13px; }
        .acard.feat h2 { margin: 14px 0 12px; font-size: clamp(20px, 2.6vw, 27px); font-weight: 800; letter-spacing: -.6px; line-height: 1.22; }
        .acard.feat .fbody > p { font-size: 13px; line-height: 1.7; }
        .acard.feat .article-body p.more { margin-top: 12px; padding-top: 12px; }
        .ffoot { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin: auto -28px 0; padding: 14px 28px; background: rgba(243, 241, 252, .9); }
        .acard.feat .fbody > .article-body { margin-top: 0; }
        .fbody > p { margin-bottom: 18px; }
        .f-author { display: flex; align-items: center; gap: 11px; }
        .f-av { display: grid; place-items: center; width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, #0f766e, #0b5f5a); color: #fff; font-size: 11px; font-weight: 800; }
        .f-author b { display: block; font-size: 11.5px; font-weight: 800; color: #16252d; line-height: 1.3; }
        .f-author small { display: block; font-size: 10.5px; color: #66717a; line-height: 1.3; }
        .f-btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border: 0; border-radius: 999px; background: #0f766e; color: #fff; font-family: inherit; font-size: 11.5px; font-weight: 800; cursor: pointer; box-shadow: 0 8px 18px rgba(15,118,110,.3); transition: transform .3s ease, gap .3s ease, box-shadow .3s ease; }
        .f-btn svg { width: 14px; height: 14px; }
        .f-btn:hover { transform: translateY(-2px); gap: 12px; box-shadow: 0 12px 24px rgba(15,118,110,.38); }
        .acard.c4 { --c: #d98a0b; --cb: #fff0cf; --g1: #ffefc2; --g2: #f8d487; }
        .acard.c5 { --c: #0b8fc9; --cb: #e1f3fc; --g1: #d3ecfa; --g2: #9fd4ef; }
        .acard.feat.in .ac-cat, .acard.feat.in h2, .acard.feat.in .fbody > p { animation: riseIn .7s cubic-bezier(.2,.7,.2,1) backwards; }
        :root[data-theme="dark"] .art-search input { background: rgba(255,255,255,.06); border-color: var(--border); }
        :root[data-theme="dark"] .art-count { background: rgba(255,255,255,.08); color: #d3e1e5; }
        :root[data-theme="dark"] .cchip { background: rgba(255,255,255,.08); color: #d3e1e5; }
        :root[data-theme="dark"] .cchip.active { background: #0f766e; color: #fff; }
        :root[data-theme="dark"] .ffoot { background: rgba(255,255,255,.04); }
        :root[data-theme="dark"] .f-author b { color: #fff; }
        :root[data-theme="dark"] .f-author small, :root[data-theme="dark"] .f-read, :root[data-theme="dark"] .art-empty { color: #b4c4c9; }
        @media(max-width:820px) { .acard.feat { grid-template-columns: 1fr; } .fimg { min-height: 220px; } }
        @media(max-width:560px) { .fbody { padding: 20px 18px 0; } .ffoot { margin: auto -18px 0; padding: 14px 18px; } }

        /* ===== KOLEKSI ARTIKEL (grid foto) ===== */
        .gx-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin: 6px 0 18px; }
        .gx-eye { font-size: 9.5px; font-weight: 800; letter-spacing: .8px; text-transform: uppercase; color: #0f766e; }
        .gx-head h2 { margin-top: 2px; font-size: clamp(21px, 2.6vw, 26px); font-weight: 800; letter-spacing: -.5px; color: #16252d; }
        .gx-ok { display: inline-flex; align-items: center; gap: 7px; font-size: 10.5px; font-weight: 600; color: #34424b; }
        .gx-ok::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: #16a34a; animation: badgeDot 2.4s ease-in-out infinite; }
        .gx-grid { align-items: stretch; margin-bottom: 26px; }
        .acard.gc { display: flex; flex-direction: column; border-radius: 22px; }
        .gc-img { position: relative; height: 130px; overflow: hidden; background: linear-gradient(135deg, #cdeee8, #9ad9d0); }
        .gc-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .9s ease; }
        .acard.gc:hover .gc-img img { transform: scale(1.1); }
        .gc-cat, .gc-time { position: absolute; top: 12px; display: inline-flex; align-items: center; gap: 5px; padding: 4px 11px; border-radius: 999px; background: rgba(255,255,255,.9); font-size: 8.5px; font-weight: 800; color: #3a4650; -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); box-shadow: 0 4px 12px rgba(0,0,0,.10); }
        .gc-cat { left: 12px; letter-spacing: .5px; text-transform: uppercase; }
        .gc-time { right: 12px; font-size: 9px; }
        .gc-time svg { width: 10px; height: 10px; }
        .gc-body { display: flex; flex-direction: column; flex: 1; padding: 18px 18px 14px; }
        .acard.gc h3 { font-size: 15px; font-weight: 800; letter-spacing: -.2px; line-height: 1.4; color: #16252d; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .gc-author { display: flex; align-items: center; gap: 7px; margin: 10px 0 8px; font-size: 10px; min-width: 0; }
        .gc-av { display: grid; place-items: center; flex-shrink: 0; width: 18px; height: 18px; border-radius: 5px; font-size: 7.5px; font-weight: 800; }
        .gc-author b { flex-shrink: 0; font-weight: 700; color: #34424b; max-width: 62%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .gc-author span:last-child { color: #8794a0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .acard.gc .gc-body > p { font-size: 11.5px; line-height: 1.65; color: #66717a; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .acard.gc .article-body p.more { display: block; margin-top: 10px; padding-top: 10px; font-size: 11.5px; -webkit-line-clamp: unset; }
        .gc-foot { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-top: auto; padding-top: 14px; }
        .gc-foot time { font-size: 9.5px; font-weight: 700; color: #4b5560; }
        .gc-link { display: inline-flex; align-items: center; gap: 6px; padding: 0; border: 0; background: none; font-family: inherit; font-size: 10px; font-weight: 800; color: var(--lc); cursor: pointer; transition: gap .3s ease; }
        .gc-link svg { width: 12px; height: 12px; transition: transform .3s ease; }
        .gc-link:hover { gap: 10px; }
        .acard.gc.open .gc-link svg { transform: rotate(-90deg); }
        .acard.gc.in .gc-body > h3 { animation: riseIn .7s cubic-bezier(.2,.7,.2,1) .3s backwards; }

        /* Newsletter */
        .nl { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; margin-bottom: 22px; padding: 20px 26px; border-radius: 22px; background: linear-gradient(90deg, #fff7ec, #fff2e4 55%, #fdf3ec); border: 1px solid rgba(255,255,255,.9); box-shadow: 0 14px 38px rgba(220,150,90,.12); }
        .nl-ic { display: grid; place-items: center; flex-shrink: 0; width: 50px; height: 50px; border-radius: 50%; background: #e4ede8; color: #0f766e; animation: floatA 4.5s ease-in-out infinite; }
        .nl-ic svg { width: 22px; height: 22px; }
        .nl-txt { flex: 1 1 260px; }
        .nl-txt h3 { font-size: 18px; font-weight: 800; letter-spacing: -.3px; color: #16252d; line-height: 1.3; }
        .nl-txt p { margin-top: 3px; font-size: 12px; line-height: 1.55; color: #66717a; }
        .nl-form { flex: 1 1 340px; max-width: 420px; }
        .nl-row { display: flex; gap: 10px; }
        .nl-row input { flex: 1; min-width: 0; padding: 11px 18px; border: 1px solid transparent; border-radius: 999px; background: #f0eefb; font-family: inherit; font-size: 11.5px; color: var(--text); outline: none; transition: box-shadow .3s ease, border-color .3s ease; }
        .nl-row input:focus { border-color: #5eead4; box-shadow: 0 0 0 4px rgba(94,234,212,.22); }
        .nl-row button { flex-shrink: 0; padding: 11px 18px; border: 0; border-radius: 999px; background: #0f766e; color: #fff; font-family: inherit; font-size: 11.5px; font-weight: 800; cursor: pointer; box-shadow: 0 8px 18px rgba(15,118,110,.28); transition: transform .3s ease, box-shadow .3s ease; }
        .nl-row button:hover { transform: translateY(-2px); box-shadow: 0 12px 24px rgba(15,118,110,.36); }
        .nl-form small { display: block; margin-top: 6px; font-size: 10px; color: #66717a; }
        .nl-form small.ok { color: #0f8a5e; font-weight: 700; } .nl-form small.err { color: #c23b3b; font-weight: 700; }

        /* CTA */
        .cta { position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; gap: 24px; flex-wrap: wrap; margin-bottom: 40px; padding: 32px 36px; border-radius: 26px; color: #fff; background: radial-gradient(500px 260px at 85% 20%, rgba(94,234,212,.22), transparent 70%), linear-gradient(110deg, #0d4f4e 0%, #0f6f66 55%, #14866f 100%); box-shadow: 0 26px 60px rgba(10,80,70,.28); }
        .cta-glow { position: absolute; border-radius: 50%; filter: blur(50px); pointer-events: none; }
        .cta-glow.g1 { width: 240px; height: 240px; left: -60px; bottom: -110px; background: rgba(94,234,212,.28); animation: floatB 12s ease-in-out infinite; }
        .cta-glow.g2 { width: 200px; height: 200px; right: 30%; top: -110px; background: rgba(252,211,77,.20); animation: floatA 14s ease-in-out infinite; }
        .cta-txt { position: relative; flex: 1 1 360px; max-width: 480px; }
        .cta-pill { display: inline-flex; align-items: center; gap: 7px; padding: 4px 12px; border-radius: 999px; background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.2); color: #b9f5e8; font-size: 9px; font-weight: 800; }
        .cta-pill svg { width: 11px; height: 11px; }
        .cta h2 { margin: 12px 0 8px; font-size: clamp(22px, 3vw, 29px); font-weight: 800; letter-spacing: -.6px; line-height: 1.2; }
        .cta p { font-size: 13px; line-height: 1.7; color: #6ee7c8; }
        .cta-btns { position: relative; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .cta-main { position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: 8px; padding: 13px 24px; border-radius: 999px; background: #fcd34d; color: #3b2a05; font-size: 12.5px; font-weight: 800; box-shadow: 0 12px 26px rgba(0,0,0,.22); transition: transform .3s ease, gap .3s ease; }
        .cta-main svg { width: 14px; height: 14px; }
        .cta-main::after { content: ''; position: absolute; top: 0; left: -70%; width: 50%; height: 100%; background: linear-gradient(100deg, transparent, rgba(255,255,255,.7), transparent); transform: skewX(-18deg); animation: shine 4.5s ease-in-out infinite; }
        @keyframes shine { 0%, 60% { left: -70%; } 100% { left: 150%; } }
        .cta-main:hover { transform: translateY(-3px); gap: 12px; }
        .cta-ghost { padding: 13px 22px; border-radius: 999px; background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.22); color: #e6fbf6; font-size: 12.5px; font-weight: 800; transition: transform .3s ease, background .3s ease; }
        .cta-ghost:hover { transform: translateY(-3px); background: rgba(255,255,255,.24); }

        /* Footer artikel */
        .af { margin-top: 10px; background: rgba(243, 243, 252, .92); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border-top: 1px solid rgba(15,118,110,.10); text-align: left; padding: 0; font-size: inherit; color: #4b5560; }
        .af-inner { max-width: 1100px; margin: 0 auto; padding: 40px 28px 22px; }
        .af-grid { display: grid; grid-template-columns: 1.5fr .9fr 1fr 1.1fr; gap: 36px; }
        .af-logo { display: inline-flex; align-items: flex-end; gap: 4px; font-size: 20px; font-weight: 800; letter-spacing: -.4px; color: #16252d; }
        .af-logo .dot { width: 7px; height: 7px; margin-bottom: 8px; border-radius: 50%; background: #0f8a7e; }
        .af-brand p { margin: 14px 0 14px; max-width: 330px; font-size: 11.5px; line-height: 1.7; color: #4b5560; }
        .af-badges { display: flex; flex-wrap: wrap; gap: 8px; }
        .af-badges span { padding: 4px 11px; border-radius: 999px; font-size: 8.5px; font-weight: 800; }
        .af-badges .b1 { background: #d3ecf0; color: #0b5a66; } .af-badges .b2 { background: #fcd980; color: #7a4a05; }
        .af-col h4 { margin-bottom: 14px; font-size: 14px; font-weight: 800; letter-spacing: -.2px; color: #16252d; }
        .af-col a, .af-col p { display: block; margin-bottom: 8px; font-size: 11px; line-height: 1.55; color: #4b5560; transition: color .25s ease, transform .25s ease; }
        .af-col a:hover { color: #0f766e; transform: translateX(4px); }
        .af-line { display: flex; align-items: center; gap: 8px; margin-bottom: 7px; font-size: 11px; color: #34424b; }
        .af-line svg { width: 12px; height: 12px; color: #0f766e; flex-shrink: 0; }
        .af-bottom { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-top: 34px; padding-top: 18px; font-size: 10.5px; color: #4b5560; }
        .af-links { display: flex; align-items: center; gap: 12px; }
        .af-links i { width: 4px; height: 4px; border-radius: 50%; background: #f0a58d; }
        .af-links a { color: #4b5560; transition: color .25s ease; } .af-links a:hover { color: #0f766e; }

        :root[data-theme="dark"] .gx-head h2, :root[data-theme="dark"] .acard.gc h3, :root[data-theme="dark"] .nl-txt h3, :root[data-theme="dark"] .af-logo, :root[data-theme="dark"] .af-col h4 { color: #fff; }
        :root[data-theme="dark"] .gx-ok, :root[data-theme="dark"] .gc-author b, :root[data-theme="dark"] .gc-foot time, :root[data-theme="dark"] .af-line { color: #d3e1e5; }
        :root[data-theme="dark"] .acard.gc .gc-body > p, :root[data-theme="dark"] .nl-txt p, :root[data-theme="dark"] .nl-form small, :root[data-theme="dark"] .af-brand p, :root[data-theme="dark"] .af-col a, :root[data-theme="dark"] .af-col p, :root[data-theme="dark"] .af-bottom, :root[data-theme="dark"] .af-links a { color: #b4c4c9; }
        :root[data-theme="dark"] .nl { background: rgba(16,33,40,.94); border-color: var(--border); box-shadow: none; }
        :root[data-theme="dark"] .nl-row input { background: rgba(255,255,255,.08); color: #fff; }
        :root[data-theme="dark"] .af { background: rgba(8,19,33,.92); border-color: var(--border); }
        @media(max-width:900px) { .af-grid { grid-template-columns: 1fr 1fr; } }
        @media(max-width:560px) { .af-grid { grid-template-columns: 1fr; } .cta { padding: 24px 20px; } .nl { padding: 18px 16px; } .nl-row { flex-direction: column; } }

        .pv-pill { display: inline-flex; align-items: center; gap: 7px; padding: 5px 12px; border-radius: 999px; background: #d4f5ee; border: 1px solid #b4e6dc; color: #0f766e; font-size: 9.5px; font-weight: 800; letter-spacing: .6px; text-transform: uppercase; }
        .pv-pill svg { width: 12px; height: 12px; }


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
            <a href="{{ route('detail.dataset') }}">Dataset</a>
            <a href="{{ route('detail.artikel') }}" class="active">Artikel</a>
            <a href="{{ route('detail.testimoni') }}">Testimoni</a>
            <a href="{{ route('detail.faq') }}">FAQ</a>
        </div>

        <div class="nav-actions">

            <div class="nav-clock" id="navClock">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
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
                <a href="{{ url('/dashboard') }}" class="btn btn-primary nav-login tes-btn">
                    Tes Tingkat Stres
                </a>
                <span class="avatar" title="{{ Auth::user()->name }}">{{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary nav-login tes-btn">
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
            <li><a href="{{ route('detail.dataset') }}">Dataset</a></li>
            <li><a href="{{ route('detail.artikel') }}" class="active">Artikel</a></li>
            <li><a href="{{ route('detail.testimoni') }}">Testimoni</a></li>
            <li><a href="{{ route('detail.faq') }}">FAQ</a></li>
        </ul>
    </div>
</nav>

<!-- KONTEN CARA KERJA -->
<main class="content-container">

    <div class="art-top">
        <a href="{{ route('beranda') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>Kembali ke Beranda</a>
        <span class="crumb">MindStat &nbsp;/&nbsp; <b>Wawasan &amp; Edukasi</b></span>
    </div>

    <div class="hero-wrap">
        <span class="hero-deco blob" aria-hidden="true"></span>
        <span class="hero-deco ripple" aria-hidden="true"></span>
        <span class="hero-deco leaf dl1" aria-hidden="true"></span>
        <span class="hero-deco leaf dl2" aria-hidden="true"></span>

        <section class="faktor-hero">
            <!-- Ganti foto di public/images/artikel-hero.jpg -->
            <img class="faktor-hero-bg" src="{{ asset('images/artikel-hero.jpg') }}"
                onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1800&q=80'"
                alt="Danau pegunungan dikelilingi hutan pinus" draggable="false">

            <span class="art-pill"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg>Wawasan &amp; Edukasi Mahasiswa</span>
            <h1 class="art-title">Artikel &amp; Wawasan <span class="gold">Kesehatan</span><br><span class="mint">Mental</span> Mahasiswa</h1>
            <p class="hero-desc">Temukan panduan praktis, telaah riset psikologis, serta strategi mengurai beban akademik, sindrom burnout, dan kecemasan perkuliahan dengan metode teruji.</p>

            <div class="art-tiles">
                <div class="atile "><div class="at-head"><strong>24+</strong><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></div><b>Artikel Riset</b><span>Solusi ilmiah teruji</span></div>
                <div class="atile t2"><div class="at-head"><strong>5</strong><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8.3 10a.7.7 0 0 1-.6-1l3.7-6.1a.7.7 0 0 1 1.2 0L16.3 9a.7.7 0 0 1-.6 1z"/><rect x="3" y="14" width="7" height="7" rx="1"/><circle cx="17.5" cy="17.5" r="3.5"/></svg></div><b>Pilar Topik</b><span>Akademik s.d. pola tidur</span></div>
                <div class="atile t3"><div class="at-head"><strong>100%</strong><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg></div><b>Berbasis Data</b><span>Tinjauan psikolog klinis</span></div>
                <div class="atile t4"><div class="at-head"><strong>~4 Min</strong><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l2 2M9 2h6"/></svg></div><b>Waktu Baca</b><span>Ringkas &amp; aplikatif</span></div>
            </div>
        </section>
    </div>

    <div class="faktor-body">

        <span class="body-deco bs1" aria-hidden="true"></span>
        <span class="body-deco bs2" aria-hidden="true"></span>
        <span class="body-deco bs3" aria-hidden="true"></span>
        <span class="body-deco bs4" aria-hidden="true"></span>
        <span class="body-deco bs5" aria-hidden="true"></span>
        <span class="body-deco bs6" aria-hidden="true"></span>
        <span class="body-deco glow g1" aria-hidden="true"></span>
        <span class="body-deco glow g2" aria-hidden="true"></span>

        <div class="art-tools">
            <label class="art-search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="search" id="artSearch" placeholder="Cari artikel, topik skripsi, burnout, atau tips tidur..." autocomplete="off" aria-label="Cari artikel">
            </label>
            <span class="art-count">Menampilkan <b id="artCount">10</b> Artikel Terkurasi</span>
        </div>
        <div class="art-chips" id="artChips" role="tablist" aria-label="Filter kategori artikel"><button type="button" class="cchip active" data-cat="all" style="--k:0">Semua Artikel</button><button type="button" class="cchip" data-cat="akademik" style="--k:1">Akademik &amp; Skripsi</button><button type="button" class="cchip" data-cat="tidur" style="--k:2">Pola Tidur &amp; Fisik</button><button type="button" class="cchip" data-cat="mental" style="--k:3">Kesehatan Mental &amp; Emosi</button><button type="button" class="cchip" data-cat="relasi" style="--k:4">Relasi &amp; Lingkungan</button><button type="button" class="cchip" data-cat="waktu" style="--k:5">Manajemen Waktu &amp; Karier</button></div>

        <article class="acard feat c1" data-cat="akademik" data-d="0s">
            <div class="fimg">
                <!-- Ganti foto di public/images/artikel-utama.jpg -->
                <img src="{{ asset('images/artikel-utama.jpg') }}"
                    onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1000&q=80'"
                    alt="Mahasiswi menyusun skripsi dengan laptop dan buku catatan" loading="lazy" draggable="false">
                <span class="f-badge">Artikel Utama &bull; Trending</span>
            </div>
            <div class="fbody">
                <div class="f-meta"><span class="ac-cat">Akademik &amp; Skripsi</span><span class="f-read"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>5 Menit Baca</span></div>
                <h2>Menaklukkan Skripsi Tanpa Mengorbankan Jam Tidur Anda: Panduan Manajemen Beban Pikiran Mahasiswa Tingkat Akhir</h2>
                <p>Tips menyusun jadwal bimbingan dan alur riset agar terhindar dari siklus begadang kronis yang merusak fokus kognitif, memicu brain fog berkepanjangan, dan menurunkan imunitas mahasiswa.</p>
                <div class="article-body"><div><p class="more">Pecah bab menjadi target mingguan yang realistis, tetapkan jam berhenti bekerja setiap malam, dan jadwalkan bimbingan lebih awal agar revisi tidak menumpuk di hari-hari terakhir. Jam tidur yang teratur membantu fokus dan daya ingat tetap terjaga selama penyusunan skripsi.</p></div></div>
                <div class="ffoot">
                    <div class="f-author"><span class="f-av">NP</span><div><b>dr. Nadia Paramita, Sp.KJ</b><small>Spesialis Kedokteran Jiwa &bull; 12 Okt 2026</small></div></div>
                    <button type="button" class="f-btn" onclick="toggleArticle(this)"><span class="lbl-t">Baca Selengkapnya</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button>
                </div>
            </div>
        </article>

        <div class="gx-head">
            <div><div class="gx-eye">Koleksi Wawasan Kampus</div><h2>Eksplorasi Artikel Pilihan</h2></div>
            <span class="gx-ok">Seluruh artikel telah ditinjau pakar</span>
        </div>
        <div class="art-grid gx-grid" id="artGrid">
            <article class="acard gc" data-cat="akademik" data-d="0.00s" style="--lc:#9a3a28">
                <div class="gc-img">
                    <img src="{{ asset('images/artikel-01.jpg') }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=800&q=75'" alt="Ilustrasi artikel Akademik" loading="lazy" draggable="false">
                    <span class="gc-cat">Akademik</span>
                    <span class="gc-time"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>4 Menit</span>
                </div>
                <div class="gc-body">
                    <h3>Mengenal Stres Akademik pada Mahasiswa: Gejala Awal dan Cara Mengatasinya</h3>
                    <div class="gc-author"><span class="gc-av" style="background:#fde4e4;color:#c23b3b">RS</span><b>dr. Rian Santoso, Sp.KJ</b><span>Pusat Konseling UI</span></div>
                    <p>Ketahui sinyal fisik dan psikis ketika deadline tugas mulai melampaui kapasitas adaptasi sistem saraf Anda.</p>
                    <div class="article-body"><div><p class="more">Stres akademik dapat berkaitan dengan beban tugas, ujian, tenggat waktu, dan tuntutan pencapaian. Mengatur jadwal belajar dan memberikan waktu istirahat dapat membantu mahasiswa menghadapi aktivitas akademik.</p></div></div>
                    <div class="gc-foot"><time>08 Okt 2026</time><button type="button" class="gc-link" onclick="toggleArticle(this)"><span class="lbl-t">Baca Selengkapnya</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button></div>
                </div>
            </article>
            <article class="acard gc" data-cat="tidur" data-d="0.12s" style="--lc:#8a6414">
                <div class="gc-img">
                    <img src="{{ asset('images/artikel-02.jpg') }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1541781774459-bb2af2f05b55?auto=format&fit=crop&w=800&q=75'" alt="Ilustrasi artikel Pola Hidup" loading="lazy" draggable="false">
                    <span class="gc-cat">Pola Hidup</span>
                    <span class="gc-time"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>5 Menit</span>
                </div>
                <div class="gc-body">
                    <h3>Pentingnya Tidur yang Cukup: Mengapa Begadang Mengurangi Daya Ingat Anda</h3>
                    <div class="gc-author"><span class="gc-av" style="background:#fdf0cf;color:#b7791f">AN</span><b>dr. Alifia Nur, Sp.N</b><span>Lab Neurosains UGM</span></div>
                    <p>Riset neurobiologi membuktikan bahwa konsolidasi memori materi kuliah hanya terjadi saat tidur yang cukup.</p>
                    <div class="article-body"><div><p class="more">Tidur yang cukup merupakan bagian penting dari pemeliharaan kesehatan. Mahasiswa dapat membangun jadwal tidur teratur, mengurangi gangguan sebelum tidur, dan menjaga lingkungan istirahat yang nyaman.</p></div></div>
                    <div class="gc-foot"><time>05 Okt 2026</time><button type="button" class="gc-link" onclick="toggleArticle(this)"><span class="lbl-t">Baca Selengkapnya</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button></div>
                </div>
            </article>
            <article class="acard gc" data-cat="mental" data-d="0.24s" style="--lc:#0f766e">
                <div class="gc-img">
                    <img src="{{ asset('images/artikel-03.jpg') }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=800&q=75'" alt="Ilustrasi artikel Kesehatan Mental" loading="lazy" draggable="false">
                    <span class="gc-cat">Kesehatan Mental</span>
                    <span class="gc-time"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>3 Menit</span>
                </div>
                <div class="gc-body">
                    <h3>Strategi Mengelola Stres Sehari-hari dengan Metode Micro-Break</h3>
                    <div class="gc-author"><span class="gc-av" style="background:#d8f3ee;color:#0f766e">SR</span><b>Siti Rahmawati, M.Psi., Psikolog</b><span>Klinik Psikologi Kampus</span></div>
                    <p>Teknik dekompresi mental cepat di sela perkuliahan padat untuk menstabilkan detak jantung dan pikiran.</p>
                    <div class="article-body"><div><p class="more">Mengenali pemicu stres, membagi pekerjaan menjadi bagian kecil, melakukan aktivitas fisik, dan berbicara dengan orang yang dipercaya merupakan beberapa langkah yang dapat dicoba.</p></div></div>
                    <div class="gc-foot"><time>01 Okt 2026</time><button type="button" class="gc-link" onclick="toggleArticle(this)"><span class="lbl-t">Baca Selengkapnya</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button></div>
                </div>
            </article>
            <article class="acard gc" data-cat="waktu" data-d="0.10s" style="--lc:#0f766e">
                <div class="gc-img">
                    <img src="{{ asset('images/artikel-04.jpg') }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1506784365847-bbad939e9335?auto=format&fit=crop&w=800&q=75'" alt="Ilustrasi artikel Manajemen Waktu" loading="lazy" draggable="false">
                    <span class="gc-cat">Manajemen Waktu</span>
                    <span class="gc-time"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>6 Menit</span>
                </div>
                <div class="gc-body">
                    <h3>Pentingnya Time Blocking Bagi Mahasiswa Aktif Organisasi</h3>
                    <div class="gc-author"><span class="gc-av" style="background:#dbe7fb;color:#2f5bb7">BP</span><b>Budi Pratama, M.Psi.</b><span>Pengembangan Karir ITB</span></div>
                    <p>Cara membagi fokus antara rapat BEM, kepanitiaan, dan tugas kuliah tanpa terperosok ke jurang burnout.</p>
                    <div class="article-body"><div><p class="more">Time blocking membagi hari menjadi blok waktu untuk satu jenis pekerjaan. Sisakan jeda istirahat di antara blok dan beri ruang cadangan untuk kegiatan organisasi yang tiba-tiba.</p></div></div>
                    <div class="gc-foot"><time>28 Sep 2026</time><button type="button" class="gc-link" onclick="toggleArticle(this)"><span class="lbl-t">Baca Selengkapnya</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button></div>
                </div>
            </article>
            <article class="acard gc" data-cat="relasi" data-d="0.22s" style="--lc:#c23b3b">
                <div class="gc-img">
                    <img src="{{ asset('images/artikel-05.jpg') }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=800&q=75'" alt="Ilustrasi artikel Relasi Sosial" loading="lazy" draggable="false">
                    <span class="gc-cat">Relasi Sosial</span>
                    <span class="gc-time"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>4 Menit</span>
                </div>
                <div class="gc-body">
                    <h3>Toxic Circle di Kampus: Kapan Harus Berkata Tidak pada Teman Sendiri</h3>
                    <div class="gc-author"><span class="gc-av" style="background:#fde4e4;color:#c23b3b">AL</span><b>Annisa Larasati, S.Psi., M.A.</b><span>Studi Sosial & Relasi</span></div>
                    <p>Mengenali dinamika pertemanan yang menyedot energi emosional secara diam-diam dan cara menyikapinya.</p>
                    <div class="article-body"><div><p class="more">Perhatikan apakah sebuah hubungan lebih sering membuat Anda lelah daripada didukung. Menyampaikan batas dengan tenang dan mencari lingkaran pertemanan yang sehat dapat membantu menjaga energi emosional.</p></div></div>
                    <div class="gc-foot"><time>25 Sep 2026</time><button type="button" class="gc-link" onclick="toggleArticle(this)"><span class="lbl-t">Baca Selengkapnya</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button></div>
                </div>
            </article>
            <article class="acard gc" data-cat="waktu" data-d="0.34s" style="--lc:#0f766e">
                <div class="gc-img">
                    <img src="{{ asset('images/artikel-06.jpg') }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=800&q=75'" alt="Ilustrasi artikel Karier & Mental" loading="lazy" draggable="false">
                    <span class="gc-cat">Karier & Mental</span>
                    <span class="gc-time"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>5 Menit</span>
                </div>
                <div class="gc-body">
                    <h3>Mengatasi Impostor Syndrome Saat Memasuki Semester Akhir</h3>
                    <div class="gc-author"><span class="gc-av" style="background:#d8f3ee;color:#0f766e">FM</span><b>Farhan Mahendra, M.Psi., Psikolog</b><span>Klinik HIMPSI</span></div>
                    <p>Menghentikan pikiran bahwa keberhasilan Anda semata-mata faktor keberuntungan lewat latihan refleksi.</p>
                    <div class="article-body"><div><p class="more">Catat pencapaian beserta usaha di baliknya, bicarakan perasaan Anda dengan dosen atau teman tepercaya, dan ingat bahwa rasa ragu menjelang kelulusan adalah hal yang umum.</p></div></div>
                    <div class="gc-foot"><time>20 Sep 2026</time><button type="button" class="gc-link" onclick="toggleArticle(this)"><span class="lbl-t">Baca Selengkapnya</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button></div>
                </div>
            </article>
            <article class="acard gc" data-cat="tidur" data-d="0.20s" style="--lc:#0f766e">
                <div class="gc-img">
                    <img src="{{ asset('images/artikel-07.jpg') }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=800&q=75'" alt="Ilustrasi artikel Pola Hidup" loading="lazy" draggable="false">
                    <span class="gc-cat">Pola Hidup</span>
                    <span class="gc-time"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>4 Menit</span>
                </div>
                <div class="gc-body">
                    <h3>Aktivitas Fisik Ringan: Cara Sederhana Menurunkan Ketegangan Saat Ujian</h3>
                    <div class="gc-author"><span class="gc-av" style="background:#dbe7fb;color:#2f5bb7">DA</span><b>Dimas Aryanto, S.Or., M.Kes</b><span>Pusat Kebugaran Kampus</span></div>
                    <p>Jalan kaki 15 menit dan peregangan singkat dapat membantu tubuh melepas tegang sebelum sesi belajar panjang.</p>
                    <div class="article-body"><div><p class="more">Aktivitas fisik ringan seperti berjalan, peregangan, atau bersepeda santai dapat membantu tubuh lebih rileks. Selipkan di sela jadwal belajar dan sesuaikan dengan kemampuan Anda.</p></div></div>
                    <div class="gc-foot"><time>15 Sep 2026</time><button type="button" class="gc-link" onclick="toggleArticle(this)"><span class="lbl-t">Baca Selengkapnya</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button></div>
                </div>
            </article>
            <article class="acard gc" data-cat="mental" data-d="0.32s" style="--lc:#6d5be0">
                <div class="gc-img">
                    <img src="{{ asset('images/artikel-08.jpg') }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=800&q=75'" alt="Ilustrasi artikel Kesehatan Mental" loading="lazy" draggable="false">
                    <span class="gc-cat">Kesehatan Mental</span>
                    <span class="gc-time"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>5 Menit</span>
                </div>
                <div class="gc-body">
                    <h3>Detoks Digital: Mengurangi Doomscrolling di Tengah Padatnya Tugas Kuliah</h3>
                    <div class="gc-author"><span class="gc-av" style="background:#ebe8ff;color:#6d5be0">RK</span><b>Rina Kusuma, M.Psi., Psikolog</b><span>Klinik Psikologi Kampus</span></div>
                    <p>Atur batas penggunaan media sosial agar waktu istirahat tidak tergerus oleh kebiasaan menggulir layar.</p>
                    <div class="article-body"><div><p class="more">Coba matikan notifikasi yang tidak penting, tentukan jam bebas gawai sebelum tidur, dan gantikan waktu menggulir layar dengan aktivitas yang menenangkan seperti membaca atau berjalan.</p></div></div>
                    <div class="gc-foot"><time>12 Sep 2026</time><button type="button" class="gc-link" onclick="toggleArticle(this)"><span class="lbl-t">Baca Selengkapnya</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button></div>
                </div>
            </article>
            <article class="acard gc" data-cat="akademik" data-d="0.44s" style="--lc:#9a3a28">
                <div class="gc-img">
                    <img src="{{ asset('images/artikel-09.jpg') }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=75'" alt="Ilustrasi artikel Akademik" loading="lazy" draggable="false">
                    <span class="gc-cat">Akademik</span>
                    <span class="gc-time"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>6 Menit</span>
                </div>
                <div class="gc-body">
                    <h3>Teknik Belajar Aktif: Active Recall dan Spaced Repetition untuk Ujian</h3>
                    <div class="gc-author"><span class="gc-av" style="background:#fde4e4;color:#c23b3b">HW</span><b>Dr. Hendra Wijaya, M.Pd.</b><span>Pusat Pengembangan Akademik</span></div>
                    <p>Strategi belajar berbasis bukti yang membantu materi bertahan lebih lama tanpa harus belajar semalam suntuk.</p>
                    <div class="article-body"><div><p class="more">Active recall berarti menguji diri sendiri tanpa melihat catatan, sedangkan spaced repetition mengulang materi dengan jeda yang makin panjang. Keduanya dapat dicicil sejak jauh hari sebelum ujian.</p></div></div>
                    <div class="gc-foot"><time>08 Sep 2026</time><button type="button" class="gc-link" onclick="toggleArticle(this)"><span class="lbl-t">Baca Selengkapnya</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button></div>
                </div>
            </article>
        </div>
        <p class="art-empty" id="artEmpty" hidden>Tidak ada artikel yang cocok dengan pencarian Anda. Coba kata kunci atau kategori lain.</p>

        <section class="nl">
            <span class="nl-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
            <div class="nl-txt"><h3>Dapatkan Tips Kesehatan Mental Mingguan</h3><p>Tips praktis mengelola stres kuliah, skripsi, dan pola tidur langsung ke email Anda setiap minggu.</p></div>
            <form class="nl-form" id="nlForm" novalidate>
                <div class="nl-row"><input type="email" id="nlEmail" placeholder="Masukkan alamat email kampus atau pribadi" aria-label="Alamat email"><button type="submit">Berlangganan Gratis</button></div>
                <small id="nlNote">Gratis, tanpa spam, bisa berhenti kapan saja</small>
            </form>
        </section>

        <section class="cta">
            <span class="cta-glow g1" aria-hidden="true"></span><span class="cta-glow g2" aria-hidden="true"></span>
            <div class="cta-txt">
                <span class="cta-pill"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/></svg>Deteksi Dini Cerdas</span>
                <h2>Ingin Mengetahui Tingkat Stres Anda Saat Ini?</h2>
                <p>Jangan tunggu sampai burnout. Ikuti asesmen mandiri berbasis analitik MindStat dalam 3 menit untuk mendapatkan rekomendasi artikel dan panduan pemulihan khusus untuk Anda.</p>
            </div>
            <div class="cta-btns">
                <a class="cta-main" href="{{ url('/dashboard') }}">Mulai Tes Tingkat Stres <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
                <a class="cta-ghost" href="{{ route('detail.cara-kerja') }}">Pelajari Metodologi AI</a>
            </div>
        </section>

    </div>

</main>

<footer class="af">
    <div class="af-inner">
        <div class="af-grid">
            <div class="af-brand">
                <a href="{{ route('beranda') }}" class="af-logo">MindStat<span class="dot"></span></a>
                <p>Platform observasi data dan pemetaan kesehatan mental yang menghadirkan ruang aman, suportif, serta terukur melalui pendekatan analitik yang berempati.</p>
                <div class="af-badges"><span class="b1">Terverifikasi Klinis</span><span class="b2">Privasi Terenkripsi</span></div>
            </div>
            <div class="af-col">
                <h4>Navigasi</h4>
                <a href="{{ route('beranda') }}">Beranda</a>
                <a href="{{ route('detail.faktor') }}">Faktor Indikator</a>
                <a href="{{ route('detail.cara-kerja') }}">Cara Kerja</a>
                <a href="{{ route('detail.dataset') }}">Katalog Dataset</a>
                <a href="{{ route('detail.artikel') }}">Artikel &amp; Wawasan</a>
            </div>
            <div class="af-col">
                <h4>Etika &amp; Privasi</h4>
                <a href="#">Kebijakan Privasi</a>
                <a href="#">Standar Perlindungan Data</a>
                <a href="#">Informed Consent</a>
                <a href="#">Integritas Riset</a>
                <a href="{{ route('beranda') }}#bantuan">Bantuan Krisis</a>
            </div>
            <div class="af-col">
                <h4>Kontak Konseling</h4>
                <p>Layanan bantuan psikologis awal dan narahubung darurat non-kritis.</p>
                <span class="af-line"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>+62 811-2345-6789</span>
                <span class="af-line"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>kontak@mindstat.id</span>
                <span class="af-line"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>Jakarta Selatan, DKI Jakarta</span>
            </div>
        </div>
        <div class="af-bottom">
            <span>&copy; {{ date('Y') }} MindStat Indonesia. Seluruh hak cipta dilindungi undang-undang.</span>
            <span class="af-links"><a href="#">Syarat Ketentuan</a><i></i><a href="#">Pusat Bantuan</a></span>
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
        const targets = document.querySelectorAll('.art-tools, .gx-head, .acard, .nl, .cta');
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

    // BACA SELENGKAPNYA
    function toggleArticle(button) {
        const card = button.closest('.acard');
        card.classList.toggle('open');
        button.querySelector('.lbl-t').textContent = card.classList.contains('open') ? 'Tutup Artikel' : 'Baca Selengkapnya';
    }

    // FORM NEWSLETTER (demo sisi klien)
    (function () {
        const form = document.getElementById('nlForm');
        const note = document.getElementById('nlNote');
        const email = document.getElementById('nlEmail');
        const def = note.textContent;
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim());
            note.className = ok ? 'ok' : 'err';
            note.textContent = ok ? 'Terima kasih! Tips mingguan akan dikirim ke email Anda.' : 'Masukkan alamat email yang valid.';
            if (ok) email.value = '';
            setTimeout(function () { note.className = ''; note.textContent = def; }, 4000);
        });
    })();

    // CARI & FILTER ARTIKEL
    (function () {
        const cards = Array.from(document.querySelectorAll('.acard'));
        const chips = document.querySelectorAll('.cchip');
        const input = document.getElementById('artSearch');
        const count = document.getElementById('artCount');
        const empty = document.getElementById('artEmpty');
        let cat = 'all';

        function apply() {
            const q = input.value.trim().toLowerCase();
            let n = 0;
            cards.forEach(function (c) {
                const okCat = cat === 'all' || c.getAttribute('data-cat') === cat;
                const okQ = !q || c.textContent.toLowerCase().indexOf(q) !== -1;
                const show = okCat && okQ;
                c.style.display = show ? '' : 'none';
                if (show) n++;
            });
            count.textContent = n;
            count.classList.remove('bump'); void count.offsetWidth; count.classList.add('bump');
            empty.hidden = n !== 0;
        }

        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                cat = chip.getAttribute('data-cat');
                chips.forEach(function (c) { c.classList.toggle('active', c === chip); });
                apply();
            });
        });
        input.addEventListener('input', apply);
    })();
</script>

</body>
</html>