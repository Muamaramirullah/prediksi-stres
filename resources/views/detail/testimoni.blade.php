<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Testimoni | MindStat</title>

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

        /* ===== HERO TESTIMONI ===== */
        .content-container { max-width: 1280px; padding-top: 88px; }
        .back-top { width: 78%; max-width: 940px; margin: 0 auto 12px; animation: fadeDown .7s cubic-bezier(.2,.7,.2,1) .15s both; }
        .back-top a { display: inline-flex; align-items: center; gap: 7px; font-size: 11.5px; font-weight: 600; color: #34424b; transition: color .25s ease, gap .25s ease; }
        .back-top a svg { width: 13px; height: 13px; }
        .back-top a:hover { color: #0f766e; gap: 10px; }
        .faktor-hero { width: 78%; max-width: 940px; min-height: 355px; padding: 42px 42px 38px; justify-content: flex-start; align-items: flex-start; text-align: left; border-radius: 28px; }
        .faktor-hero::before { background: linear-gradient(90deg, rgba(8,32,40,.50) 0%, rgba(8,32,40,.18) 60%, rgba(8,32,40,.30) 100%), linear-gradient(180deg, rgba(8,32,40,.28) 0%, rgba(8,32,40,.10) 45%, rgba(8,32,40,.62) 100%); }
        .t-pill { display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 999px; background: rgba(10, 30, 36, .5); border: 1px solid rgba(255,255,255,.16); color: #7de8d8; font-size: 9.5px; font-weight: 800; letter-spacing: .7px; text-transform: uppercase; -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); animation: riseIn .8s cubic-bezier(.2,.7,.2,1) .45s both; }
        .t-pill::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: #34d399; animation: badgeDot 2.4s ease-in-out infinite; }
        .faktor-hero h1.t-title { margin: 16px 0 12px; max-width: 780px; font-size: clamp(25px, 3.6vw, 38px); font-weight: 800; line-height: 1.18; letter-spacing: -.8px; text-shadow: 0 4px 26px rgba(0,0,0,.35); animation: riseIn .9s cubic-bezier(.2,.7,.2,1) .6s both; }
        .faktor-hero .hero-desc { max-width: 640px; font-size: 14px; line-height: 1.65; }
        .t-tiles { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; width: 100%; margin-top: auto; padding-top: 24px; }
        .ttile { --c: #fcd34d; padding: 14px 16px 13px; border-radius: 14px; background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.20); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); animation: riseIn .8s cubic-bezier(.2,.7,.2,1) both; transition: transform .35s ease, background .35s ease; }
        .ttile:nth-child(1) { animation-delay: .95s; } .ttile:nth-child(2) { animation-delay: 1.05s; } .ttile:nth-child(3) { animation-delay: 1.15s; } .ttile:nth-child(4) { animation-delay: 1.25s; }
        .ttile:hover { transform: translateY(-5px); background: rgba(255,255,255,.22); }
        .ttile.t2 { --c: #5eead4; } .ttile.t3 { --c: #fdba9a; } .ttile.t4 { --c: #fcd34d; }
        .ttile strong { display: flex; align-items: center; gap: 8px; font-size: 20px; font-weight: 800; letter-spacing: -.3px; line-height: 1.25; color: #fff; }
        .ttile strong svg { width: 16px; height: 16px; color: var(--c); flex-shrink: 0; animation: floatA 4.5s ease-in-out infinite; }
        .ttile span { display: block; margin-top: 4px; font-size: 9.5px; font-weight: 700; color: rgba(255,255,255,.85); }

        /* ===== ISI TESTIMONI ===== */
        .faktor-body { width: 90%; max-width: 1100px; padding-top: 18px; }
        .body-deco.bs3, .body-deco.bs5, .body-deco.bs6 { display: none; }
        .t-head { text-align: center; margin-bottom: 26px; }
        .t-head .tp { display: inline-flex; align-items: center; gap: 7px; padding: 5px 12px; border-radius: 999px; background: #ffe9e3; border: 1px solid #f7c9bb; color: #c4492f; font-size: 9.5px; font-weight: 800; letter-spacing: .6px; text-transform: uppercase; }
        .t-head .tp svg { width: 12px; height: 12px; }
        .t-head h2 { margin-top: 10px; font-size: clamp(22px, 3vw, 28px); font-weight: 800; letter-spacing: -.6px; color: #16252d; }
        .t-head p { max-width: 520px; margin: 8px auto 0; font-size: 12.5px; line-height: 1.65; color: #66717a; }
        [hidden] { display: none !important; }
        .rv-sec { margin-top: 22px; }
        /* toolbar */
        .tb { padding: 16px 20px 18px; border-radius: 24px; background: rgba(255,255,255,.94); border: 1px solid rgba(255,255,255,.95); box-shadow: 0 14px 38px rgba(15,92,110,.09); }
        .tb-row { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
        .tb-search { position: relative; flex: 0 1 400px; width: 100%; }
        .tb-search svg { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 14px; height: 14px; color: #5b5f86; }
        .tb-search input { width: 100%; padding: 11px 14px 11px 38px; border-radius: 999px; border: 1px solid transparent; background: #ecebfb; font: inherit; font-size: 11.5px; text-overflow: ellipsis; color: #1f2937; outline: none; transition: border-color .25s, box-shadow .25s; }
        .tb-search input:focus { border-color: #8b7ff0; box-shadow: 0 0 0 4px rgba(139,127,240,.18); }
        .tb-sort { display: flex; align-items: center; gap: 10px; font-size: 10px; font-weight: 800; color: #4a4a6a; }
        .tb-sort select { appearance: none; -webkit-appearance: none; padding: 10px 34px 10px 16px; border-radius: 12px; border: 0; background: #ecebfb url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23444' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E") no-repeat right 12px center / 12px; font: inherit; font-size: 11.5px; font-weight: 700; color: #2b2b44; cursor: pointer; outline: none; }
        .tchips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
        .tchip { padding: 7px 14px; border-radius: 999px; border: 0; background: #e9e8fb; color: #4a4a6a; font: inherit; font-size: 10.5px; font-weight: 700; cursor: pointer; transition: transform .25s, background .25s, color .25s, box-shadow .25s; }
        .tchip:hover { transform: translateY(-2px); background: #dedcf8; }
        .tchip.on { background: linear-gradient(135deg, #ff8a6b, #f26b4f); color: #fff; box-shadow: 0 8px 18px rgba(242,107,79,.32); }
        /* featured */
        .feat-t { position: relative; overflow: hidden; display: grid; grid-template-columns: minmax(250px, .72fr) 1.6fr; gap: 34px; align-items: center; padding: 38px 40px; border-radius: 30px; background: rgba(255,255,255,.96); border: 1px solid rgba(255,255,255,.95); box-shadow: 0 18px 46px rgba(15,92,110,.1); }
        .feat-t::before { content: ''; position: absolute; right: -90px; top: -90px; width: 420px; height: 420px; border-radius: 50%; background: radial-gradient(circle, rgba(143,222,211,.5), rgba(143,222,211,0) 68%); pointer-events: none; animation: floatA 11s ease-in-out infinite; }
        .feat-t > * { position: relative; }
        .ft-badge { display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 999px; background: #fcd34d; color: #6b4a00; font-size: 9.5px; font-weight: 800; }
        .ft-badge svg { width: 11px; height: 11px; }
        .ft-who { display: flex; align-items: center; gap: 12px; margin-top: 14px; }
        .ft-av { flex-shrink: 0; width: 46px; height: 46px; border-radius: 50%; display: grid; place-items: center; background: linear-gradient(135deg, #7ad6c6, #2c8f86); color: #fff; font-size: 15px; font-weight: 800; box-shadow: 0 0 0 3px #fff, 0 6px 16px rgba(15,92,110,.2); }
        .ft-who b { display: flex; align-items: center; gap: 5px; font-size: 14.5px; font-weight: 800; color: #16252d; }
        .ft-who small { display: block; font-size: 10.5px; font-weight: 500; color: #66717a; margin-top: 2px; }
        .ft-who em { display: block; font-style: normal; font-size: 9.5px; font-weight: 800; color: #b0432b; margin-top: 2px; }
        .vf { width: 14px; height: 14px; color: #0f8f82; flex-shrink: 0; }
        .ft-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 14px; }
        .ft-tags span { padding: 5px 10px; border-radius: 8px; background: #ecebfb; color: #4a4a6a; font-size: 9.5px; font-weight: 700; }
        .stars { display: inline-flex; gap: 3px; color: #8a5a00; }
        .stars svg { width: 13px; height: 13px; }
        .ft-rate { display: flex; align-items: center; gap: 10px; font-size: 9.5px; font-weight: 800; color: #6b4a00; }
        .ft-quote { margin-top: 14px; font-size: clamp(22px, 2.7vw, 31px); font-weight: 700; line-height: 1.26; letter-spacing: -.6px; color: #16252d; }
        .ft-foot { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 18px; font-size: 9.5px; font-weight: 700; color: #4a5560; }
        .ft-foot span { display: inline-flex; align-items: center; gap: 7px; }
        .ft-foot svg { width: 14px; height: 14px; color: #0f8f82; }
        .help-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 15px; border: 0; border-radius: 999px; background: #0f6f66; color: #fff; font: inherit; font-size: 10.5px; font-weight: 800; cursor: pointer; transition: transform .25s, box-shadow .25s, background .25s; }
        .help-btn svg { width: 12px; height: 12px; }
        .help-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(15,111,102,.35); }
        .help-btn.on { background: #e5603f; }
        .help-btn.on svg { animation: chipIn .5s ease; }
        /* section head */
        .sec-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; flex-wrap: wrap; margin: 34px 4px 16px; }
        .sec-head small { display: block; font-size: 9px; font-weight: 800; letter-spacing: .8px; text-transform: uppercase; color: #b0432b; }
        .sec-head h2 { margin-top: 4px; font-size: clamp(22px, 2.8vw, 28px); font-weight: 800; letter-spacing: -.6px; color: #16252d; }
        .sec-head p { max-width: 280px; font-size: 10.5px; line-height: 1.6; color: #5f6a73; }
        /* cards */
        .t-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .tcard { --c: #0f9488; --cb: #d4f5ee; position: relative; overflow: hidden; display: flex; flex-direction: column; padding: 22px 22px 18px; border-radius: 22px; background: rgba(255,255,255,.96); border: 1px solid rgba(255,255,255,.95); box-shadow: 0 12px 32px rgba(15,92,110,.08); transition: transform .4s ease, box-shadow .4s ease; }
        .tcard.c2 { --c: #d98a0b; --cb: #fdecc4; } .tcard.c3 { --c: #e5603f; --cb: #ffe6dd; }
        .tcard.c4 { --c: #0ea5b7; --cb: #d2f4f8; } .tcard.c5 { --c: #c98a06; --cb: #fdecc4; } .tcard.c6 { --c: #e5603f; --cb: #ffe6dd; }
        .tcard::before { content: ''; position: absolute; left: 0; right: 0; top: 0; height: 3px; background: linear-gradient(90deg, transparent, var(--c), transparent); transform: scaleX(0); transition: transform .6s ease; }
        .tcard:hover { transform: translateY(-8px); box-shadow: 0 26px 54px rgba(15,92,110,.16); }
        .tcard:hover::before { transform: scaleX(1); }
        .tc-top { display: flex; align-items: center; justify-content: space-between; }
        .tq { width: 34px; height: 34px; border-radius: 50%; display: grid; place-items: center; background: var(--cb); color: var(--c); font-size: 13px; font-weight: 800; transition: transform .4s ease, background .4s ease, color .4s ease; }
        .tq svg { width: 16px; height: 16px; }
        .tcard:hover .tq { transform: rotate(-10deg) scale(1.12); background: var(--c); color: #fff; }
        .tcard p.tx { flex: 1; margin: 16px 0 18px; font-size: 12.5px; font-style: italic; font-weight: 600; line-height: 1.75; color: #2b3841; }
        .tc-who { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
        .tc-p { display: flex; align-items: center; gap: 9px; min-width: 0; }
        .tav { flex-shrink: 0; width: 30px; height: 30px; border-radius: 50%; display: grid; place-items: center; background: var(--av, #ff8a6b); color: #fff; font-size: 10px; font-weight: 800; }
        .tc-p b { display: flex; align-items: center; gap: 4px; font-size: 11.5px; font-weight: 800; color: #16252d; }
        .tc-p small { display: block; font-size: 9.5px; color: #66717a; }
        .tc-tag { flex-shrink: 0; padding: 4px 10px; border-radius: 999px; background: #ecebfb; color: #4a4a6a; font-size: 9px; font-weight: 800; }
        .tc-foot { display: flex; align-items: center; justify-content: space-between; margin-top: 12px; font-size: 9.5px; font-weight: 700; color: #4a5560; }
        .tc-foot span { display: inline-flex; align-items: center; gap: 5px; }
        .tc-foot svg { width: 11px; height: 11px; color: #0f8f82; }
        .tc-foot time { font-size: 9px; font-weight: 700; color: #f0b3a5; }
        .t-empty { display: none; padding: 34px 20px; text-align: center; border-radius: 22px; background: rgba(255,255,255,.9); color: #66717a; font-size: 13px; font-weight: 600; }
        .t-empty.show { display: block; }
        .tcard.in, .feat-t.in { animation: none; }
        /* community */
        .comm { display: flex; align-items: center; justify-content: space-between; gap: 28px; flex-wrap: wrap; padding: 28px 30px; border-radius: 26px; background: rgba(236,235,251,.92); border: 1px solid rgba(255,255,255,.9); box-shadow: 0 12px 32px rgba(15,92,110,.07); }
        .comm-l { flex: 1 1 360px; }
        .comm-pill { display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 8px; background: #d4f5ee; color: #0b6b60; font-size: 9px; font-weight: 800; letter-spacing: .5px; text-transform: uppercase; }
        .comm-pill svg { width: 12px; height: 12px; }
        .comm-l h2 { margin-top: 12px; max-width: 360px; font-size: clamp(22px, 2.8vw, 28px); font-weight: 800; line-height: 1.2; letter-spacing: -.6px; color: #16252d; }
        .comm-l p { margin-top: 10px; max-width: 470px; font-size: 11.5px; line-height: 1.7; color: #4a5560; }
        .comm-st { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; flex: 0 1 380px; }
        .cs { padding: 18px 10px 14px; border-radius: 12px; text-align: center; background: rgba(255,255,255,.95); box-shadow: 0 8px 22px rgba(15,92,110,.07); transition: transform .35s ease; }
        .cs:hover { transform: translateY(-5px); }
        .cs strong { display: block; font-size: 26px; font-weight: 800; letter-spacing: -.5px; }
        .cs span { display: block; margin-top: 3px; font-size: 10px; font-weight: 700; color: #2b3841; }
        .cs em { display: block; margin-top: 4px; font-style: normal; font-size: 8.5px; font-weight: 800; color: #f0b3a5; }
        .cs:nth-child(1) strong { color: #b0432b; } .cs:nth-child(2) strong { color: #0f6f66; } .cs:nth-child(3) strong { color: #8a6208; }
        /* CTA */
        .tcta { display: flex; align-items: center; justify-content: space-between; gap: 26px; flex-wrap: wrap; padding: 26px 30px; border-radius: 26px; background: rgba(255,255,255,.97); border: 1px solid rgba(255,255,255,.95); box-shadow: 0 14px 38px rgba(15,92,110,.09); }
        .tcta-l { display: flex; align-items: center; gap: 16px; flex: 1 1 420px; }
        .tcta-ic { flex-shrink: 0; width: 48px; height: 48px; border-radius: 50%; display: grid; place-items: center; background: linear-gradient(135deg, #ff8a6b, #f26b4f); color: #fff; box-shadow: 0 10px 22px rgba(242,107,79,.35); animation: pulseRing 2.8s ease-out infinite; }
        .tcta-ic svg { width: 20px; height: 20px; }
        .tcta h3 { max-width: 430px; font-size: 17px; font-weight: 800; line-height: 1.3; color: #16252d; }
        .tcta p { margin-top: 6px; max-width: 480px; font-size: 11.5px; line-height: 1.6; color: #4a5560; }
        .tcta small { display: flex; align-items: center; gap: 6px; margin-top: 8px; font-size: 9px; font-weight: 700; color: #0b6b60; }
        .tcta small svg { width: 11px; height: 11px; }
        .tcta-btn { display: inline-flex; align-items: center; gap: 8px; padding: 13px 26px; border-radius: 999px; background: #8f3b2a; color: #fff; font-size: 11.5px; font-weight: 800; text-decoration: none; box-shadow: 0 12px 26px rgba(143,59,42,.32); transition: transform .3s ease, box-shadow .3s ease; }
        .tcta-btn:hover { transform: translateY(-3px); box-shadow: 0 18px 34px rgba(143,59,42,.4); }
        .tcta-btn svg { width: 14px; height: 14px; }
        .note { display: flex; align-items: flex-start; gap: 12px; margin-top: 26px; padding: 16px 20px; border-radius: 18px; background: rgba(255, 247, 236, .95); border: 1px solid #f6dfc0; color: #7a5a2b; font-size: 12px; line-height: 1.65; }
        .note svg { flex-shrink: 0; width: 18px; height: 18px; margin-top: 2px; color: #d98a0b; }
        :root[data-theme="dark"] .back-top a { color: #d3e1e5; }
        :root[data-theme="dark"] .t-head h2, :root[data-theme="dark"] .tperson b { color: #fff; }
        :root[data-theme="dark"] .t-head p { color: #b4c4c9; }
        :root[data-theme="dark"] .tcard { background: rgba(16,33,40,.94); border-color: var(--border); box-shadow: none; }
        :root[data-theme="dark"] .tcard p { color: #d3e1e5; }
        :root[data-theme="dark"] .tperson { border-color: var(--border); }
        :root[data-theme="dark"] .t-head .tp { background: rgba(255,255,255,.08); border-color: var(--border); color: #fdba9a; }
        :root[data-theme="dark"] .note { background: rgba(251,191,36,.08); border-color: rgba(251,191,36,.25); color: #fcd34d; }
        :root[data-theme="dark"] .af { background: rgba(8,19,33,.92); border-color: var(--border); }
        :root[data-theme="dark"] .af-logo, :root[data-theme="dark"] .af-col h4 { color: #fff; }
        :root[data-theme="dark"] .af-brand p, :root[data-theme="dark"] .af-col a, :root[data-theme="dark"] .af-col p, :root[data-theme="dark"] .af-bottom, :root[data-theme="dark"] .af-links a, :root[data-theme="dark"] .af-line { color: #b4c4c9; }
        @media(max-width:1000px) { .faktor-hero, .back-top { width: 100%; } .t-tiles { grid-template-columns: repeat(2, 1fr); } .t-grid { grid-template-columns: repeat(2, 1fr); } .feat-t { grid-template-columns: 1fr; gap: 22px; padding: 30px 26px; } }
        @media(max-width:640px) { .faktor-hero { padding: 26px 18px 20px; } .t-grid { grid-template-columns: 1fr; } .comm-st { grid-template-columns: 1fr; flex-basis: 100%; } .tcta-btn { width: 100%; justify-content: center; } .ft-foot { flex-wrap: wrap; } }
        :root[data-theme="dark"] .tb, :root[data-theme="dark"] .feat-t, :root[data-theme="dark"] .tcard, :root[data-theme="dark"] .tcta, :root[data-theme="dark"] .t-empty { background: rgba(16,33,40,.94); border-color: var(--border); box-shadow: none; }
        :root[data-theme="dark"] .comm { background: rgba(30,36,64,.85); border-color: var(--border); box-shadow: none; }
        :root[data-theme="dark"] .cs { background: rgba(16,33,40,.9); box-shadow: none; }
        :root[data-theme="dark"] .cs span, :root[data-theme="dark"] .tcard p.tx { color: #d3e1e5; }
        :root[data-theme="dark"] .cs:nth-child(1) strong { color: #fdba9a; } :root[data-theme="dark"] .cs:nth-child(2) strong { color: #6ee7d7; } :root[data-theme="dark"] .cs:nth-child(3) strong { color: #fcd34d; }
        :root[data-theme="dark"] .ft-who b, :root[data-theme="dark"] .ft-quote, :root[data-theme="dark"] .sec-head h2, :root[data-theme="dark"] .tc-p b, :root[data-theme="dark"] .comm-l h2, :root[data-theme="dark"] .tcta h3 { color: #fff; }
        :root[data-theme="dark"] .ft-who small, :root[data-theme="dark"] .tc-p small, :root[data-theme="dark"] .sec-head p, :root[data-theme="dark"] .comm-l p, :root[data-theme="dark"] .tcta p, :root[data-theme="dark"] .ft-foot, :root[data-theme="dark"] .tc-foot { color: #b4c4c9; }
        :root[data-theme="dark"] .ft-who em, :root[data-theme="dark"] .sec-head small { color: #fdba9a; }
        :root[data-theme="dark"] .tb-search input, :root[data-theme="dark"] .tb-sort select { background-color: rgba(255,255,255,.08); color: #e8f0f2; }
        :root[data-theme="dark"] .tb-sort, :root[data-theme="dark"] .tb-search svg { color: #b4c4c9; }
        :root[data-theme="dark"] .tchip, :root[data-theme="dark"] .tc-tag, :root[data-theme="dark"] .ft-tags span { background: rgba(255,255,255,.09); color: #d3e1e5; }
        :root[data-theme="dark"] .tchip.on { background: linear-gradient(135deg, #ff8a6b, #f26b4f); color: #fff; }
        :root[data-theme="dark"] .stars { color: #fcd34d; } :root[data-theme="dark"] .ft-rate { color: #fcd34d; }
        :root[data-theme="dark"] .comm-pill { background: rgba(110,231,215,.14); color: #6ee7d7; }
        :root[data-theme="dark"] .vf, :root[data-theme="dark"] .tc-foot svg, :root[data-theme="dark"] .ft-foot svg { color: #6ee7d7; }
        :root[data-theme="dark"] .tcta small { color: #6ee7d7; }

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

        <a href="{{ route('beranda') }}" class="logo">
            <span class="logo-mark">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v8M8.5 12l3.5 3.5 3.5-3.5"/>
                </svg>
            </span>
            MindStat
        </a>

        <div class="nav-links">
            <a href="{{ route('beranda') }}">Beranda</a>
            <a href="{{ route('detail.faktor') }}">Faktor</a>
            <a href="{{ route('detail.cara-kerja') }}">Cara Kerja</a>
            <a href="{{ route('detail.dataset') }}">Dataset</a>
            <a href="{{ route('detail.artikel') }}">Artikel</a>
            <a href="{{ route('detail.testimoni') }}" class="active">Testimoni</a>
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
            <li><a href="{{ route('detail.dataset') }}">Dataset</a></li>
            <li><a href="{{ route('detail.artikel') }}">Artikel</a></li>
            <li><a href="{{ route('detail.testimoni') }}" class="active">Testimoni</a></li>
            <li><a href="{{ route('detail.faq') }}">FAQ</a></li>
        </ul>
    </div>
</nav>

<!-- KONTEN CARA KERJA -->
<main class="content-container">

    <div class="back-top">
        <a href="{{ route('beranda') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>Kembali ke Beranda</a>
    </div>

    <div class="hero-wrap">
        <span class="hero-deco blob" aria-hidden="true"></span>
        <span class="hero-deco ripple" aria-hidden="true"></span>
        <span class="hero-deco leaf dl1" aria-hidden="true"></span>
        <span class="hero-deco leaf dl2" aria-hidden="true"></span>

        <section class="faktor-hero">
            <!-- Ganti foto di public/images/testimoni-hero.jpg -->
            <img class="faktor-hero-bg" src="{{ asset('images/testimoni-hero.jpg') }}"
                onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1800&q=80'"
                alt="Danau pegunungan yang tenang saat matahari terbit" draggable="false">

            <span class="t-pill">Cerita Pengguna &bull; Suara Mahasiswa</span>
            <h1 class="t-title">Pengalaman Nyata Bersama MindStat</h1>
            <p class="hero-desc">Halaman ini merangkum cerita dan refleksi jujur mahasiswa dari berbagai perguruan tinggi setelah mengenali pola stres, memahami pemicu emosional, dan memulihkan ritme belajar bersama MindStat.</p>

            <div class="t-tiles">
                <div class="ttile "><strong><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg>4.9 / 5.0</strong><span>Rating Akurasi &amp; Rekomendasi</span></div>
                <div class="ttile t2"><strong><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>15.000+</strong><span>Mahasiswa Terbantu Sejak 2025</span></div>
                <div class="ttile t3"><strong><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>94%</strong><span>Mampu Kelola Beban Akademik</span></div>
                <div class="ttile t4"><strong><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>100% Anonim</strong><span>Kerahasiaan Identitas Terjaga</span></div>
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

        <div class="tb reveal-now" id="tbBar">
            <div class="tb-row">
                <label class="tb-search"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg><input type="search" id="tSearch" placeholder="Cari cerita berdasarkan jurusan, topik, atau kata kunci..." autocomplete="off" aria-label="Cari cerita"></label>
                <label class="tb-sort">Urutkan:
                    <select id="tSort" aria-label="Urutkan cerita"><option value="new">Terbaru &amp; Terkini</option><option value="help">Paling Membantu</option></select>
                </label>
            </div>
            <div class="tchips" id="tChips">
                <button type="button" class="tchip on" data-cat="all">Semua Cerita (24+)</button>
                <button type="button" class="tchip" data-cat="akhir">Tingkat Akhir &amp; Skripsi</button>
                <button type="button" class="tchip" data-cat="baru">Mahasiswa Baru (Adaptasi)</button>
                <button type="button" class="tchip" data-cat="org">Organisasi &amp; BEM</button>
                <button type="button" class="tchip" data-cat="waktu">Manajemen Waktu &amp; Tidur</button>
                <button type="button" class="tchip" data-cat="karier">Karier &amp; Finansial</button>
            </div>
        </div>

        <article class="feat-t rv-sec" id="tFeat" data-cat="akhir waktu" data-d="0s">
            <div>
                <span class="ft-badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>Cerita Pilihan Pekan Ini</span>
                <div class="ft-who">
                    <span class="ft-av">AP</span>
                    <div><b>Amanda Putri <svg class="vf" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1.8l2.4 1.9 3-.1 1.2 2.8 2.6 1.5-.5 3 1.1 2.8-2 2.3-.3 3-3 .7-2 2.3L12 20.9l-2.5 1.1-2-2.3-3-.7-.3-3-2-2.3 1.1-2.8-.5-3 2.6-1.5 1.2-2.8 3 .1z"/><path d="M8 12.2l2.7 2.7L16 9.5" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></b><small>Teknik Informatika, Semester 8</small><em>Universitas Indonesia</em></div>
                </div>
                <div class="ft-tags"><span>&#10003; Pola Tidur Pulih</span><span>&#10003; Skripsi Selesai Tepat Waktu</span><span>&#10003; Burnout Teratasi</span></div>
            </div>
            <div>
                <div class="ft-rate"><span class="stars" aria-label="5 dari 5 bintang"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg></span> 5.0 / 5.0</div>
                <p class="ft-quote">&ldquo;Awalnya saya mengira rasa lemas dan cemas setiap pagi hanyalah kemalasan biasa. MindStat memetakan bahwa kombinasi jam tidur 4 jam dan deadline skripsi adalah trigger utamanya. Panduan aksi mikronya benar-benar menyelamatkan semester akhir saya.&rdquo;</p>
                <div class="ft-foot"><span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><path d="M3 20c0-3 2.5-5 6-5s6 2 6 5M17 11a3 3 0 1 0 0-6M21 20c0-2.5-1.7-4.3-4-4.8"/></svg><span id="ftCount">142</span> rekan mahasiswa merasa terinspirasi</span>
                <button type="button" class="help-btn" id="ftBtn" aria-pressed="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 10v11H3V10zM7 10l4-8a2.5 2.5 0 0 1 2.5 2.5V9H19a2 2 0 0 1 2 2.3l-1.3 8a2 2 0 0 1-2 1.7H7"/></svg>Membantu</button></div>
            </div>
        </article>

        <div class="sec-head rv-sec" data-d="0s">
            <div><small>Koleksi Ulasan Kampus</small><h2>Kisah Reflektif dari Mahasiswa</h2></div>
            <p>Setiap ulasan telah melewati verifikasi kredensial akademik dengan privasi terlindungi sepenuhnya.</p>
        </div>

        <div class="t-grid" id="tGrid">
            <article class="tcard " data-cat="baru" data-ts="1" data-help="84" data-d="0.00s">
                <div class="tc-top"><span class="tq">99</span><span class="stars" aria-label="5 dari 5 bintang"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg></span></div>
                <p class="tx">&ldquo;MindStat membantu saya memahami informasi mengenai faktor-faktor yang dapat berkaitan dengan stres selama menjalani perkuliahan.&rdquo;</p>
                <div class="tc-who"><div class="tc-p"><span class="tav" style="--av:#ff8a6b">DA</span><div><b>Dimas Arya Prasetya</b><small>Ilmu Komunikasi, Sem 4</small></div></div><span class="tc-tag">Beban Akademik</span></div>
                <div class="tc-foot"><span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>Membantu 84 mahasiswa</span><time>2 hari yang lalu</time></div>
            </article>
            <article class="tcard c2" data-cat="waktu" data-ts="2" data-help="96" data-d="0.12s">
                <div class="tc-top"><span class="tq"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg></span><span class="stars" aria-label="5 dari 5 bintang"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg></span></div>
                <p class="tx">&ldquo;Informasi yang disajikan membuat saya lebih memperhatikan keseimbangan antara kegiatan akademik dan waktu istirahat.&rdquo;</p>
                <div class="tc-who"><div class="tc-p"><span class="tav" style="--av:#0f6f66">ZN</span><div><b>Zahra Nabila<svg class="vf" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1.8l2.4 1.9 3-.1 1.2 2.8 2.6 1.5-.5 3 1.1 2.8-2 2.3-.3 3-3 .7-2 2.3L12 20.9l-2.5 1.1-2-2.3-3-.7-.3-3-2-2.3 1.1-2.8-.5-3 2.6-1.5 1.2-2.8 3 .1z"/><path d="M8 12.2l2.7 2.7L16 9.5" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></b><small>Kedokteran Hewan, Sem 6</small></div></div><span class="tc-tag">Kualitas Tidur</span></div>
                <div class="tc-foot"><span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>Membantu 96 mahasiswa</span><time>3 hari yang lalu</time></div>
            </article>
            <article class="tcard c3" data-cat="karier" data-ts="3" data-help="112" data-d="0.24s">
                <div class="tc-top"><span class="tq"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3"/><path d="M5 20c0-3.5 3-6 7-6s7 2.5 7 6M12 14v3"/></svg></span><span class="stars" aria-label="5 dari 5 bintang"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg></span></div>
                <p class="tx">&ldquo;Penjelasan mengenai proses prediksi membantu saya mengenal bagaimana data dapat digunakan dalam sistem machine learning untuk deteksi dini stres.&rdquo;</p>
                <div class="tc-who"><div class="tc-p"><span class="tav" style="--av:#7a5a0a">KR</span><div><b>Kevin Reinaldi<svg class="vf" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1.8l2.4 1.9 3-.1 1.2 2.8 2.6 1.5-.5 3 1.1 2.8-2 2.3-.3 3-3 .7-2 2.3L12 20.9l-2.5 1.1-2-2.3-3-.7-.3-3-2-2.3 1.1-2.8-.5-3 2.6-1.5 1.2-2.8 3 .1z"/><path d="M8 12.2l2.7 2.7L16 9.5" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></b><small>Sistem Informasi, Sem 7</small></div></div><span class="tc-tag">Transparansi Data</span></div>
                <div class="tc-foot"><span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>Membantu 112 mahasiswa</span><time>1 minggu yang lalu</time></div>
            </article>
            <article class="tcard c4" data-cat="baru" data-ts="4" data-help="67" data-d="0.00s">
                <div class="tc-top"><span class="tq"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="6" r="2.5"/><path d="M4 20c2-1 4-1 8-1s6 0 8 1M6 13c2 1 4 1.5 6 1.5s4-.5 6-1.5M12 9v5"/></svg></span><span class="stars" aria-label="5 dari 5 bintang"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg></span></div>
                <p class="tx">&ldquo;Metode micro-break dan panduan regulasi emosi di MindStat membuat saya tidak lagi panik menghadapi ujian tengah semester.&rdquo;</p>
                <div class="tc-who"><div class="tc-p"><span class="tav" style="--av:#a8402a">SN</span><div><b>Siti Nurhaliza<svg class="vf" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1.8l2.4 1.9 3-.1 1.2 2.8 2.6 1.5-.5 3 1.1 2.8-2 2.3-.3 3-3 .7-2 2.3L12 20.9l-2.5 1.1-2-2.3-3-.7-.3-3-2-2.3 1.1-2.8-.5-3 2.6-1.5 1.2-2.8 3 .1z"/><path d="M8 12.2l2.7 2.7L16 9.5" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></b><small>Psikologi, Sem 3</small></div></div><span class="tc-tag">Regulasi Emosi</span></div>
                <div class="tc-foot"><span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>Membantu 67 mahasiswa</span><time>5 hari yang lalu</time></div>
            </article>
            <article class="tcard c5" data-cat="org waktu" data-ts="5" data-help="139" data-d="0.12s">
                <div class="tc-top"><span class="tq"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><span class="stars" aria-label="5 dari 5 bintang"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg></span></div>
                <p class="tx">&ldquo;Sebagai ketua himpunan, time blocking yang disarankan MindStat menyelamatkan saya dari kelelahan fisik dan konflik jadwal.&rdquo;</p>
                <div class="tc-who"><div class="tc-p"><span class="tav" style="--av:#9c3d2b">FP</span><div><b>Fajar Pratama<svg class="vf" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1.8l2.4 1.9 3-.1 1.2 2.8 2.6 1.5-.5 3 1.1 2.8-2 2.3-.3 3-3 .7-2 2.3L12 20.9l-2.5 1.1-2-2.3-3-.7-.3-3-2-2.3 1.1-2.8-.5-3 2.6-1.5 1.2-2.8 3 .1z"/><path d="M8 12.2l2.7 2.7L16 9.5" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></b><small>Teknik Elektro, Sem 5</small></div></div><span class="tc-tag">Manajemen Waktu</span></div>
                <div class="tc-foot"><span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>Membantu 139 mahasiswa</span><time>1 minggu yang lalu</time></div>
            </article>
            <article class="tcard c6" data-cat="akhir" data-ts="6" data-help="153" data-d="0.24s">
                <div class="tc-top"><span class="tq"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.5 3A3.5 3.5 0 0 0 6 6.5c-2 .5-3 2.5-2.5 4.5C2.5 12.5 3 15 5 15.5c.3 2.5 2.5 4 4.5 3.5V3zM14.5 3A3.5 3.5 0 0 1 18 6.5c2 .5 3 2.5 2.5 4.5 1 1.5.5 4-1.5 4.5-.3 2.5-2.5 4-4.5 3.5V3z"/></svg></span><span class="stars" aria-label="5 dari 5 bintang"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg></span></div>
                <p class="tx">&ldquo;Rasanya sangat melegakan mengetahui bahwa apa yang saya rasakan tervalidasi secara ilmiah tanpa ada stigma negatif.&rdquo;</p>
                <div class="tc-who"><div class="tc-p"><span class="tav" style="--av:#2fbfae">CA</span><div><b>Clarissa Anggraini<svg class="vf" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1.8l2.4 1.9 3-.1 1.2 2.8 2.6 1.5-.5 3 1.1 2.8-2 2.3-.3 3-3 .7-2 2.3L12 20.9l-2.5 1.1-2-2.3-3-.7-.3-3-2-2.3 1.1-2.8-.5-3 2.6-1.5 1.2-2.8 3 .1z"/><path d="M8 12.2l2.7 2.7L16 9.5" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></b><small>Farmasi, Sem 8</small></div></div><span class="tc-tag">Dukungan Emosional</span></div>
                <div class="tc-foot"><span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>Membantu 153 mahasiswa</span><time>4 hari yang lalu</time></div>
            </article>
        </div>
        <p class="t-empty" id="tEmpty">Tidak ada cerita yang cocok dengan pencarian Anda. Coba kata kunci atau kategori lain.</p>

        <section class="comm rv-sec" data-d="0s">
            <div class="comm-l">
                <span class="comm-pill"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20h18M5 20V9l7-5 7 5v11M9 20v-6h6v6"/></svg>Koneksi &amp; Lingkungan Kampus</span>
                <h2>Kesehatan Mental adalah Ruang Berbagi Bersama</h2>
                <p>Studi MindStat membuktikan bahwa keterbukaan dalam peer group mampu menurunkan indeks kecemasan ujian hingga 38%. Berada di komunitas yang suportif memberi energi pemulihan yang nyata.</p>
            </div>
            <div class="comm-st">
                <div class="cs"><strong>86%</strong><span>Lebih Tenang</span><em>Menghadapi Ujian</em></div>
                <div class="cs"><strong>3.4x</strong><span>Lebih Produktif</span><em>Fokus Belajar Harian</em></div>
                <div class="cs"><strong>120+</strong><span>Kampus Mitra</span><em>Seluruh Indonesia</em></div>
            </div>
        </section>

        <section class="tcta rv-sec" data-d="0s">
            <div class="tcta-l">
                <span class="tcta-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v12H8l-4 4z"/><path d="M8 9h8M8 12h5"/></svg></span>
                <div>
                    <h3>Pernah Merasakan Dampak Positif MindStat? Bagikan Ceritamu</h3>
                    <p>Cerita dan pengalaman Anda bisa menjadi pelita bagi rekan mahasiswa lain yang sedang berjuang melawan kecemasan dan kelelahan mental.</p>
                    <small><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l8 3v6c0 5-3.5 9-8 11-4.5-2-8-6-8-11V5z"/></svg>Data Anda dapat disamarkan untuk menjamin privasi kampus sepenuhnya.</small>
                </div>
            </div>
            <a class="tcta-btn" href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Tulis Pengalaman Anda (Bisa Anonim)</a>
        </section>

        <p class="note">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
            <span><strong>Catatan:</strong> Nama, kutipan, dan angka pada halaman ini adalah teks contoh untuk rancangan tampilan, bukan pernyataan dari pengguna nyata. Ganti dengan testimoni yang benar-benar diberikan dan telah mendapat izin untuk dipublikasikan.</span>
        </p>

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


    // FILTER, CARI, URUTKAN, DAN TOMBOL MEMBANTU
    (function () {
        const grid = document.getElementById('tGrid');
        const feat = document.getElementById('tFeat');
        const input = document.getElementById('tSearch');
        const sort = document.getElementById('tSort');
        const chips = document.querySelectorAll('#tChips .tchip');
        const empty = document.getElementById('tEmpty');
        let cat = 'all';

        function apply() {
            const q = input.value.trim().toLowerCase();
            const items = Array.prototype.slice.call(grid.querySelectorAll('.tcard'));
            let shown = 0;
            items.concat([feat]).forEach(function (el) {
                const okCat = cat === 'all' || (el.dataset.cat || '').split(' ').indexOf(cat) > -1;
                const okQ = !q || el.textContent.toLowerCase().indexOf(q) > -1;
                const ok = okCat && okQ;
                el.hidden = !ok;
                if (ok) shown++;
            });
            empty.classList.toggle('show', shown === 0);
        }
        function order() {
            const items = Array.prototype.slice.call(grid.querySelectorAll('.tcard'));
            items.sort(function (a, b) {
                return sort.value === 'help' ? b.dataset.help - a.dataset.help : a.dataset.ts - b.dataset.ts;
            }).forEach(function (el) { grid.appendChild(el); });
        }
        chips.forEach(function (c) {
            c.addEventListener('click', function () {
                chips.forEach(function (x) { x.classList.toggle('on', x === c); });
                cat = c.dataset.cat; apply();
            });
        });
        input.addEventListener('input', apply);
        sort.addEventListener('change', order);
        const btn = document.getElementById('ftBtn'), cnt = document.getElementById('ftCount');
        btn.addEventListener('click', function () {
            const on = btn.classList.toggle('on');
            btn.setAttribute('aria-pressed', on);
            cnt.textContent = on ? 143 : 142;
        });
    })();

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
        const targets = document.querySelectorAll('.tb, .feat-t, .sec-head, .tcard, .comm, .tcta, .note');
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