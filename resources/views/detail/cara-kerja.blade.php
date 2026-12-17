<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Cara Kerja | MindStat</title>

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
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='rgb(15,118,110)' fill-opacity='.34'%3E%3Cellipse cx='72' cy='150' rx='16' ry='34' transform='rotate(-50 72 150)'/%3E%3Cellipse cx='128' cy='140' rx='16' ry='34' transform='rotate(50 128 140)'/%3E%3Cellipse cx='70' cy='98' rx='15' ry='32' transform='rotate(-45 70 98)'/%3E%3Cellipse cx='131' cy='90' rx='15' ry='32' transform='rotate(45 131 90)'/%3E%3Cellipse cx='80' cy='52' rx='12' ry='26' transform='rotate(-35 80 52)'/%3E%3Cellipse cx='122' cy='46' rx='12' ry='26' transform='rotate(35 122 46)'/%3E%3Cellipse cx='100' cy='20' rx='10' ry='22'/%3E%3C/g%3E%3Cpath d='M100 196 C97 150 103 90 100 28' fill='none' stroke='rgb(15,118,110)' stroke-opacity='.5' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E");
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }

        :root[data-theme="dark"] .hero-deco.leaf {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='rgb(143,224,238)' fill-opacity='.34'%3E%3Cellipse cx='72' cy='150' rx='16' ry='34' transform='rotate(-50 72 150)'/%3E%3Cellipse cx='128' cy='140' rx='16' ry='34' transform='rotate(50 128 140)'/%3E%3Cellipse cx='70' cy='98' rx='15' ry='32' transform='rotate(-45 70 98)'/%3E%3Cellipse cx='131' cy='90' rx='15' ry='32' transform='rotate(45 131 90)'/%3E%3Cellipse cx='80' cy='52' rx='12' ry='26' transform='rotate(-35 80 52)'/%3E%3Cellipse cx='122' cy='46' rx='12' ry='26' transform='rotate(35 122 46)'/%3E%3Cellipse cx='100' cy='20' rx='10' ry='22'/%3E%3C/g%3E%3Cpath d='M100 196 C97 150 103 90 100 28' fill='none' stroke='rgb(143,224,238)' stroke-opacity='.5' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E");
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
                radial-gradient(circle at center, rgba(15, 118, 110, 0.22) 0 17%, transparent 17.5%),
                repeating-radial-gradient(circle at center, transparent 0 21px, rgba(15, 118, 110, 0.30) 21px 24px);
            -webkit-mask-image: radial-gradient(circle at center, #000 0 52%, transparent 72%);
            mask-image: radial-gradient(circle at center, #000 0 52%, transparent 72%);
        }

        :root[data-theme="dark"] .hero-deco.ripple {
            background:
                radial-gradient(circle at center, rgba(143, 224, 238, 0.22) 0 17%, transparent 17.5%),
                repeating-radial-gradient(circle at center, transparent 0 21px, rgba(143, 224, 238, 0.30) 21px 24px);
            opacity: 0.6;
        }

        .hero-deco.blob {
            left: 4%;
            bottom: -40px;
            width: 260px;
            height: 220px;
            border-radius: 58% 42% 55% 45% / 48% 56% 44% 52%;
            background: rgba(15, 118, 110, 0.22);
            filter: blur(40px);
        }

        :root[data-theme="dark"] .hero-deco.blob { background: rgba(28, 154, 168, 0.20); }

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

        .body-deco.glow { filter: blur(46px); background: rgba(15,118,110,.16); border-radius: 58% 42% 55% 45% / 48% 56% 44% 52%; }
        .body-deco.g1 { left:-120px; top:22%; width:300px; height:240px; }
        .body-deco.g2 { right:-130px; top:60%; width:320px; height:260px; background: rgba(28,154,168,.14); }
        .body-deco.bs1 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(15,118,110)' stroke-opacity='.38' stroke-width='3' stroke-linejoin='round'%3E%3Cpolygon points='105.2,66.0 105.2,102.0 74.0,120.0 42.8,102.0 42.8,66.0 74.0,48.0'/%3E%3Cpolygon points='162.0,105.0 162.0,135.0 136.0,150.0 110.0,135.0 110.0,105.0 136.0,90.0'/%3E%3Cpolygon points='89.1,141.0 89.1,163.0 70.0,174.0 50.9,163.0 50.9,141.0 70.0,130.0'/%3E%3C/g%3E%3Cg fill='rgb(15,118,110)' fill-opacity='.42'%3E%3Ccircle cx='105.2' cy='66.0' r='5'/%3E%3Ccircle cx='74.0' cy='120.0' r='5'/%3E%3Ccircle cx='42.8' cy='66.0' r='5'/%3E%3Ccircle cx='162.0' cy='105.0' r='5'/%3E%3Ccircle cx='136.0' cy='150.0' r='5'/%3E%3Ccircle cx='110.0' cy='105.0' r='5'/%3E%3Ccircle cx='89.1' cy='141.0' r='5'/%3E%3Ccircle cx='70.0' cy='174.0' r='5'/%3E%3Ccircle cx='50.9' cy='141.0' r='5'/%3E%3C/g%3E%3C/svg%3E"); left:-200px;top:3%;width:300px;height:300px;transform:rotate(-8deg); }
        .body-deco.bs2 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(15,118,110)' stroke-opacity='.36' stroke-width='2.5'%3E%3Cellipse cx='100' cy='100' rx='86' ry='32' transform='rotate(0 100 100)'/%3E%3Cellipse cx='100' cy='100' rx='86' ry='32' transform='rotate(60 100 100)'/%3E%3Cellipse cx='100' cy='100' rx='86' ry='32' transform='rotate(120 100 100)'/%3E%3C/g%3E%3Cg fill='rgb(15,118,110)' fill-opacity='.5'%3E%3Ccircle cx='100' cy='100' r='13'/%3E%3Ccircle cx='186' cy='100' r='7'/%3E%3Ccircle cx='57' cy='25.5' r='7'/%3E%3Ccircle cx='57' cy='174.5' r='7'/%3E%3C/g%3E%3C/svg%3E"); right:-210px;top:17%;width:330px;height:330px;transform:rotate(12deg); }
        .body-deco.bs3 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg stroke='rgb(15,118,110)' stroke-linecap='round' stroke-width='5'%3E%3Cpath d='M20 28h16M28 20v16' stroke-opacity='0.18'/%3E%3Cpath d='M20 76h16M28 68v16' stroke-opacity='0.28'/%3E%3Cpath d='M20 124h16M28 116v16' stroke-opacity='0.38'/%3E%3Cpath d='M20 172h16M28 164v16' stroke-opacity='0.48'/%3E%3Cpath d='M68 28h16M76 20v16' stroke-opacity='0.28'/%3E%3Cpath d='M68 76h16M76 68v16' stroke-opacity='0.38'/%3E%3Cpath d='M68 124h16M76 116v16' stroke-opacity='0.48'/%3E%3Cpath d='M68 172h16M76 164v16' stroke-opacity='0.18'/%3E%3Cpath d='M116 28h16M124 20v16' stroke-opacity='0.38'/%3E%3Cpath d='M116 76h16M124 68v16' stroke-opacity='0.48'/%3E%3Cpath d='M116 124h16M124 116v16' stroke-opacity='0.18'/%3E%3Cpath d='M116 172h16M124 164v16' stroke-opacity='0.28'/%3E%3Cpath d='M164 28h16M172 20v16' stroke-opacity='0.48'/%3E%3Cpath d='M164 76h16M172 68v16' stroke-opacity='0.18'/%3E%3Cpath d='M164 124h16M172 116v16' stroke-opacity='0.28'/%3E%3Cpath d='M164 172h16M172 164v16' stroke-opacity='0.38'/%3E%3C/g%3E%3C/svg%3E"); left:-170px;top:34%;width:240px;height:240px; }
        .body-deco.bs4 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(15,118,110)' stroke-opacity='.4' stroke-width='4' stroke-linecap='round'%3E%3Cpath d='M60 10 C150 40 150 70 60 100 S-30 160 60 190'/%3E%3Cpath d='M140 10 C50 40 50 70 140 100 S230 160 140 190'/%3E%3C/g%3E%3Cg stroke='rgb(15,118,110)' stroke-opacity='.3' stroke-width='3' stroke-linecap='round'%3E%3Cline x1='62' y1='25' x2='138' y2='25'/%3E%3Cline x1='32' y1='55' x2='168' y2='55'/%3E%3Cline x1='62' y1='85' x2='138' y2='85'/%3E%3Cline x1='62' y1='115' x2='138' y2='115'/%3E%3Cline x1='32' y1='145' x2='168' y2='145'/%3E%3Cline x1='62' y1='175' x2='138' y2='175'/%3E%3C/g%3E%3C/svg%3E"); right:-150px;top:50%;width:230px;height:300px;transform:rotate(14deg); }
        .body-deco.bs5 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(15,118,110)' stroke-opacity='.38' stroke-width='3.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 40H60V90H110V140H188'/%3E%3Cpath d='M12 100H40V160H90'/%3E%3Cpath d='M60 40V12H150V60H188'/%3E%3Cpath d='M110 90H150V120'/%3E%3C/g%3E%3Cg fill='none' stroke='rgb(15,118,110)' stroke-opacity='.5' stroke-width='3.5'%3E%3Ccircle cx='12' cy='40' r='7'/%3E%3Ccircle cx='188' cy='140' r='7'/%3E%3Ccircle cx='188' cy='60' r='7'/%3E%3Ccircle cx='90' cy='160' r='7'/%3E%3Ccircle cx='150' cy='120' r='7'/%3E%3C/g%3E%3C/svg%3E"); left:-200px;top:66%;width:300px;height:300px; }
        .body-deco.bs6 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(15,118,110)' stroke-opacity='.36' stroke-width='3'%3E%3Ccircle cx='72' cy='120' r='54'/%3E%3Ccircle cx='142' cy='64' r='30'/%3E%3Ccircle cx='150' cy='148' r='20'/%3E%3Ccircle cx='42' cy='42' r='14'/%3E%3C/g%3E%3Cg fill='rgb(15,118,110)' fill-opacity='.3'%3E%3Ccircle cx='72' cy='120' r='16'/%3E%3Ccircle cx='142' cy='64' r='9'/%3E%3Ccircle cx='150' cy='148' r='6'/%3E%3C/g%3E%3C/svg%3E"); right:-190px;top:81%;width:300px;height:300px;transform:rotate(-10deg); }

        :root[data-theme="dark"] .body-deco { opacity: 0.6; }
        :root[data-theme="dark"] .body-deco.glow { background: rgba(28,154,168,.2); }
        :root[data-theme="dark"] .body-deco.bs1 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(143,224,238)' stroke-opacity='.38' stroke-width='3' stroke-linejoin='round'%3E%3Cpolygon points='105.2,66.0 105.2,102.0 74.0,120.0 42.8,102.0 42.8,66.0 74.0,48.0'/%3E%3Cpolygon points='162.0,105.0 162.0,135.0 136.0,150.0 110.0,135.0 110.0,105.0 136.0,90.0'/%3E%3Cpolygon points='89.1,141.0 89.1,163.0 70.0,174.0 50.9,163.0 50.9,141.0 70.0,130.0'/%3E%3C/g%3E%3Cg fill='rgb(143,224,238)' fill-opacity='.42'%3E%3Ccircle cx='105.2' cy='66.0' r='5'/%3E%3Ccircle cx='74.0' cy='120.0' r='5'/%3E%3Ccircle cx='42.8' cy='66.0' r='5'/%3E%3Ccircle cx='162.0' cy='105.0' r='5'/%3E%3Ccircle cx='136.0' cy='150.0' r='5'/%3E%3Ccircle cx='110.0' cy='105.0' r='5'/%3E%3Ccircle cx='89.1' cy='141.0' r='5'/%3E%3Ccircle cx='70.0' cy='174.0' r='5'/%3E%3Ccircle cx='50.9' cy='141.0' r='5'/%3E%3C/g%3E%3C/svg%3E"); }
        :root[data-theme="dark"] .body-deco.bs2 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(143,224,238)' stroke-opacity='.36' stroke-width='2.5'%3E%3Cellipse cx='100' cy='100' rx='86' ry='32' transform='rotate(0 100 100)'/%3E%3Cellipse cx='100' cy='100' rx='86' ry='32' transform='rotate(60 100 100)'/%3E%3Cellipse cx='100' cy='100' rx='86' ry='32' transform='rotate(120 100 100)'/%3E%3C/g%3E%3Cg fill='rgb(143,224,238)' fill-opacity='.5'%3E%3Ccircle cx='100' cy='100' r='13'/%3E%3Ccircle cx='186' cy='100' r='7'/%3E%3Ccircle cx='57' cy='25.5' r='7'/%3E%3Ccircle cx='57' cy='174.5' r='7'/%3E%3C/g%3E%3C/svg%3E"); }
        :root[data-theme="dark"] .body-deco.bs3 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg stroke='rgb(143,224,238)' stroke-linecap='round' stroke-width='5'%3E%3Cpath d='M20 28h16M28 20v16' stroke-opacity='0.18'/%3E%3Cpath d='M20 76h16M28 68v16' stroke-opacity='0.28'/%3E%3Cpath d='M20 124h16M28 116v16' stroke-opacity='0.38'/%3E%3Cpath d='M20 172h16M28 164v16' stroke-opacity='0.48'/%3E%3Cpath d='M68 28h16M76 20v16' stroke-opacity='0.28'/%3E%3Cpath d='M68 76h16M76 68v16' stroke-opacity='0.38'/%3E%3Cpath d='M68 124h16M76 116v16' stroke-opacity='0.48'/%3E%3Cpath d='M68 172h16M76 164v16' stroke-opacity='0.18'/%3E%3Cpath d='M116 28h16M124 20v16' stroke-opacity='0.38'/%3E%3Cpath d='M116 76h16M124 68v16' stroke-opacity='0.48'/%3E%3Cpath d='M116 124h16M124 116v16' stroke-opacity='0.18'/%3E%3Cpath d='M116 172h16M124 164v16' stroke-opacity='0.28'/%3E%3Cpath d='M164 28h16M172 20v16' stroke-opacity='0.48'/%3E%3Cpath d='M164 76h16M172 68v16' stroke-opacity='0.18'/%3E%3Cpath d='M164 124h16M172 116v16' stroke-opacity='0.28'/%3E%3Cpath d='M164 172h16M172 164v16' stroke-opacity='0.38'/%3E%3C/g%3E%3C/svg%3E"); }
        :root[data-theme="dark"] .body-deco.bs4 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(143,224,238)' stroke-opacity='.4' stroke-width='4' stroke-linecap='round'%3E%3Cpath d='M60 10 C150 40 150 70 60 100 S-30 160 60 190'/%3E%3Cpath d='M140 10 C50 40 50 70 140 100 S230 160 140 190'/%3E%3C/g%3E%3Cg stroke='rgb(143,224,238)' stroke-opacity='.3' stroke-width='3' stroke-linecap='round'%3E%3Cline x1='62' y1='25' x2='138' y2='25'/%3E%3Cline x1='32' y1='55' x2='168' y2='55'/%3E%3Cline x1='62' y1='85' x2='138' y2='85'/%3E%3Cline x1='62' y1='115' x2='138' y2='115'/%3E%3Cline x1='32' y1='145' x2='168' y2='145'/%3E%3Cline x1='62' y1='175' x2='138' y2='175'/%3E%3C/g%3E%3C/svg%3E"); }
        :root[data-theme="dark"] .body-deco.bs5 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(143,224,238)' stroke-opacity='.38' stroke-width='3.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 40H60V90H110V140H188'/%3E%3Cpath d='M12 100H40V160H90'/%3E%3Cpath d='M60 40V12H150V60H188'/%3E%3Cpath d='M110 90H150V120'/%3E%3C/g%3E%3Cg fill='none' stroke='rgb(143,224,238)' stroke-opacity='.5' stroke-width='3.5'%3E%3Ccircle cx='12' cy='40' r='7'/%3E%3Ccircle cx='188' cy='140' r='7'/%3E%3Ccircle cx='188' cy='60' r='7'/%3E%3Ccircle cx='90' cy='160' r='7'/%3E%3Ccircle cx='150' cy='120' r='7'/%3E%3C/g%3E%3C/svg%3E"); }
        :root[data-theme="dark"] .body-deco.bs6 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(143,224,238)' stroke-opacity='.36' stroke-width='3'%3E%3Ccircle cx='72' cy='120' r='54'/%3E%3Ccircle cx='142' cy='64' r='30'/%3E%3Ccircle cx='150' cy='148' r='20'/%3E%3Ccircle cx='42' cy='42' r='14'/%3E%3C/g%3E%3Cg fill='rgb(143,224,238)' fill-opacity='.3'%3E%3Ccircle cx='72' cy='120' r='16'/%3E%3Ccircle cx='142' cy='64' r='9'/%3E%3Ccircle cx='150' cy='148' r='6'/%3E%3C/g%3E%3C/svg%3E"); }

        .body-deco.bs5 { animation: floatB 12s ease-in-out -3s infinite; }
        .body-deco.bs6 { animation: floatA 11s ease-in-out -6s infinite; }
        .body-deco.glow { animation: floatB 16s ease-in-out infinite; }

        @media(max-width:1000px) {
            .body-deco { transform: none; }
            .body-deco.bs1, .body-deco.bs3, .body-deco.bs5 { left: -120px; width: 200px; height: 200px; }
            .body-deco.bs2, .body-deco.bs4, .body-deco.bs6 { right: -120px; width: 200px; height: 220px; }
        }

        /* Logo teks + kotak kecil */

        /* Jam berbentuk pil */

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

        /* Langkah-langkah */
        .steps { display: grid; gap: 18px; }

        .step {
            --c: #0f9e8a; --cbg: #e4f6f2; --cbd: #bfe6dd;
            position: relative;
            padding: 22px 24px 22px;
            border-radius: 22px;
            background: rgba(255, 255, 255, .95);
            border: 1px solid rgba(255, 255, 255, .95);
            box-shadow: 0 12px 34px rgba(15, 92, 110, .08);
            transition: transform .4s ease, box-shadow .4s ease, border-color .4s ease;
        }
        .step.s2 { --c: #12b886; --cbg: #e3f8ef; --cbd: #bdebd8; }
        .step.s3 { --c: #e8890c; --cbg: #fff3de; --cbd: #f7d9a4; }
        .step.s4 { --c: #5b5fe0; --cbg: #eceefe; --cbd: #cfd2f8; }
        .step.s5 { --c: #ec5b45; --cbg: #fff0ec; --cbd: #f8c9c0; }

        .step:hover { transform: translateY(-5px); box-shadow: 0 20px 44px rgba(15, 92, 110, .14); }
        .step.active {
            border-color: color-mix(in srgb, var(--c) 45%, white);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--c) 14%, transparent), 0 22px 50px rgba(15, 92, 110, .16);
        }

        .st-head { display: flex; align-items: flex-start; gap: 12px; }
        .st-badges { display: flex; gap: 10px; flex-shrink: 0; }
        .num, .st-ic {
            width: 40px; height: 40px;
            display: grid; place-items: center;
            border-radius: 13px;
            background: var(--cbg);
            border: 1px solid var(--cbd);
            color: var(--c);
            transition: background .4s ease, color .4s ease, transform .5s cubic-bezier(.3,1.6,.5,1), box-shadow .4s ease;
        }
        .num { font-family: 'JetBrains Mono', ui-monospace, Menlo, Consolas, monospace; font-size: 14px; font-weight: 700; }
        .st-ic svg { width: 18px; height: 18px; }
        .step.active .num, .step.active .st-ic { background: var(--c); border-color: var(--c); color: #fff; box-shadow: 0 8px 18px color-mix(in srgb, var(--c) 35%, transparent); }
        .step:hover .num { transform: rotate(-8deg) scale(1.08); }
        .step:hover .st-ic { transform: rotate(8deg) scale(1.08); }

        .st-title { flex: 1; min-width: 0; padding-top: 1px; }
        .st-title h3 { font-size: 18px; font-weight: 800; letter-spacing: -.2px; color: #1f2d36; transition: color .4s ease; }
        .step.active .st-title h3 { color: var(--c); }
        .st-title p { margin-top: 2px; font-size: 13.5px; font-weight: 500; line-height: 1.6; color: #4b5560; }
        .st-pill {
            flex-shrink: 0;
            padding: 4px 12px;
            border-radius: 999px;
            background: var(--cbg);
            border: 1px solid var(--cbd);
            color: var(--c);
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .st-body { display: flex; justify-content: space-between; align-items: flex-end; gap: 18px; margin-top: 14px; padding-left: 0; }
        .chips { display: flex; flex-wrap: wrap; gap: 8px; flex: 1; align-content: flex-start; }
        .chip {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 6px 12px;
            border-radius: 10px;
            background: rgba(243, 246, 246, .95);
            border: 1px solid #e6ecec;
            font-size: 10.5px; font-weight: 600; color: #2f3b45;
            transition: transform .25s ease, border-color .25s ease;
        }
        .chip:hover { transform: translateY(-2px); border-color: var(--c); }
        .chip::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: var(--c); flex-shrink: 0; }
        .chip.ok::before { content: '\2713'; width: auto; height: auto; background: none; color: var(--c); font-size: 10px; font-weight: 800; }
        .chip code { font-family: 'JetBrains Mono', ui-monospace, Menlo, Consolas, monospace; font-size: 10px; font-weight: 700; color: var(--c); }
        .chip.mono::before { display: none; }

        /* Panel mini di kanan */
        .panel {
            width: 268px; flex-shrink: 0;
            padding: 10px 12px 11px;
            border-radius: 14px;
            background: linear-gradient(180deg, #ffffff, var(--cbg));
            border: 1px solid var(--cbd);
            font-size: 10px; color: #2f3b45;
        }
        .pn-title { display: flex; align-items: center; justify-content: space-between; gap: 8px; font-weight: 800; color: var(--c); font-size: 10px; margin-bottom: 8px; }
        .pn-title::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: var(--c); margin-right: -2px; animation: badgeDot 2.4s ease-in-out infinite; }
        .pn-title span:first-child { flex: 1; }
        .pn-tag { font-family: 'JetBrains Mono', ui-monospace, Menlo, Consolas, monospace; font-weight: 700; font-size: 9px; color: var(--c); background: var(--cbg); border-radius: 6px; padding: 1px 6px; }
        .pn-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 5px 8px; margin-top: 4px; border-radius: 8px; background: rgba(255,255,255,.85); border: 1px solid #eef1f1; font-weight: 600; }
        .pn-row b { font-weight: 800; color: var(--c); }
        .mono { font-family: 'JetBrains Mono', ui-monospace, Menlo, Consolas, monospace; }
        .bar { height: 5px; border-radius: 4px; background: rgba(0,0,0,.07); overflow: hidden; margin-bottom: 6px; }
        .bar i { display: block; height: 100%; width: var(--w, 100%); border-radius: 4px; background: var(--c); transform-origin: left; }
        .step.in .bar i { animation: barGrow 1.4s cubic-bezier(.2,.7,.2,1) .3s backwards; }
        @keyframes barGrow { from { transform: scaleX(0); } to { transform: scaleX(1); } }
        .bar-row { display: grid; grid-template-columns: 62px 1fr auto; align-items: center; gap: 8px; font-weight: 600; }
        .bar-row .bar { margin: 0; }
        .arrow-down { text-align: center; color: var(--c); font-weight: 800; line-height: 1; margin: 3px 0; }
        .net { display: block; width: 100%; height: 52px; border-radius: 8px; background: rgba(255,255,255,.7); }
        .net circle { fill: var(--c); }
        .net .l { stroke: var(--c); stroke-opacity: .45; stroke-width: 1; }
        .step.in .net .pulse { animation: pulseRing 2.2s ease-in-out infinite; transform-box: fill-box; transform-origin: center; }
        .score { display: flex; align-items: center; gap: 12px; padding: 6px 8px; border-radius: 10px; background: rgba(255,255,255,.85); border: 1px solid #eef1f1; }
        .donut { width: 38px; height: 38px; flex-shrink: 0; }
        .donut .tr { fill: none; stroke: #f4ddd8; stroke-width: 4; }
        .donut .pg { fill: none; stroke: var(--c); stroke-width: 4; stroke-linecap: round; stroke-dasharray: 94.2; stroke-dashoffset: 54.6; transform: rotate(-90deg); transform-origin: center; }
        .step.in .donut .pg { animation: donutIn 1.5s ease .3s backwards; }
        @keyframes donutIn { from { stroke-dashoffset: 94.2; } }
        .donut text { font-size: 11px; font-weight: 800; fill: #1f2d36; }
        .score dl { flex: 1; display: grid; grid-template-columns: auto auto; gap: 2px 8px; font-weight: 600; }
        .score dd { text-align: right; font-weight: 800; color: var(--c); }

        :root[data-theme="dark"] .step { background: rgba(16, 33, 40, .94); border-color: var(--border); box-shadow: none; }
        :root[data-theme="dark"] .step { --cbg: rgba(255,255,255,.06); --cbd: rgba(255,255,255,.14); }
        :root[data-theme="dark"] .step.s1 { --c: #34d3b4; } :root[data-theme="dark"] .step.s2 { --c: #4ade9f; }
        :root[data-theme="dark"] .step.s3 { --c: #fbb54a; } :root[data-theme="dark"] .step.s4 { --c: #8b8ff5; } :root[data-theme="dark"] .step.s5 { --c: #fb8a78; }
        :root[data-theme="dark"] .st-title h3 { color: #fff; }
        :root[data-theme="dark"] .st-title p { color: #b4c4c9; }
        :root[data-theme="dark"] .chip { background: rgba(255,255,255,.06); border-color: var(--border); color: #d3e1e5; }
        :root[data-theme="dark"] .panel { background: rgba(255,255,255,.04); color: #d3e1e5; }
        :root[data-theme="dark"] .pn-row, :root[data-theme="dark"] .score, :root[data-theme="dark"] .net { background: rgba(255,255,255,.05); border-color: var(--border); }
        :root[data-theme="dark"] .donut text { fill: #fff; }

        /* Simulasi pipeline (gelap) */
        .pipeline {
            position: relative;
            margin-top: 30px;
            padding: 30px 30px 28px;
            border-radius: 28px;
            overflow: hidden;
            color: #fff;
            background:
                radial-gradient(520px 260px at 92% 0%, rgba(45, 212, 191, .28), transparent 70%),
                radial-gradient(420px 240px at 0% 100%, rgba(99, 102, 241, .18), transparent 70%),
                linear-gradient(135deg, #0f2231, #0f3a46 70%, #0c4a4f);
            box-shadow: 0 26px 60px rgba(15, 60, 70, .28);
        }
        .pipe-eyebrow { font-family: 'JetBrains Mono', ui-monospace, Menlo, Consolas, monospace; font-size: 10px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #5eead4; }
        .pipeline h2 { margin: 8px 0 8px; font-size: clamp(20px, 3vw, 26px); font-weight: 800; letter-spacing: -.4px; color: #fff; }
        .pipeline > p { max-width: 560px; font-size: 13px; font-weight: 500; line-height: 1.6; color: rgba(255,255,255,.78); }
        .pipe-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; margin-top: 22px; }
        .pipe-tile {
            padding: 16px 8px 14px; text-align: center;
            border-radius: 14px;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.14);
            -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px);
            animation: pipeGlow 5s ease-in-out infinite;
            animation-delay: calc(var(--i) * 1s);
            transition: transform .3s ease;
        }
        .pipe-tile:hover { transform: translateY(-4px); }
        .pipe-n { display: inline-grid; place-items: center; width: 24px; height: 24px; margin-bottom: 8px; border-radius: 50%; font-family: 'JetBrains Mono', ui-monospace, Menlo, Consolas, monospace; font-size: 9px; font-weight: 700; color: #fff; background: var(--pc); }
        .pipe-tile strong { display: block; font-size: 12px; font-weight: 800; line-height: 1.25; }
        .pipe-tile span { display: block; margin-top: 3px; font-size: 9.5px; font-weight: 600; color: rgba(255,255,255,.7); }
        .pipe-tile.last span { color: #5eead4; }
        @keyframes pipeGlow {
            0%, 100% { background: rgba(255,255,255,.08); border-color: rgba(255,255,255,.14); }
            12%, 22% { background: rgba(94,234,212,.18); border-color: rgba(94,234,212,.5); }
            34% { background: rgba(255,255,255,.08); border-color: rgba(255,255,255,.14); }
        }

        @media(max-width:760px) {
            .st-head { flex-wrap: wrap; }
            .st-title { flex-basis: 100%; order: 3; }
            .st-pill { margin-left: auto; }
            .st-body { flex-direction: column; align-items: stretch; }
            .panel { width: 100%; }
            .pipe-grid { grid-template-columns: repeat(2, 1fr); }
            .pipeline { padding: 24px 18px; }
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

        @media(max-width:1000px) { .page-top { width: 100%; }
        }
        @media(max-width:600px) {
            .step { padding: 18px 16px; }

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

        /* ===== NAVBAR ===== */
        .navbar { font-family: "Plus Jakarta Sans", sans-serif; line-height: normal; }
        .navbar {
        --primary: #0f5c6e;
        --primary-hover: #0a404d;
        --title: #0f5c6e;          
        --secondary: #8fded3;
        --accent: #f2b83d;
        --muted: #6b7280;
        --text: #1f2937;
        --text-soft: #4b5560;
        --border: #e3e8e7;
        --bg-light: #f4f8f7;
        --surface: #ffffff;        
        --white: #ffffff;
        --icon-bg: #dcecef;
        --chip: #e1eeee;
        --input-bg: #f9fbfb;
        --track: #e6ecec;
        --close-bg: #f3f6f5;
        --nav-bg: rgba(255, 255, 255, 0.9);
        --glass: rgba(255, 255, 255, 0.95);
        --badge-bg: rgba(255, 255, 255, 0.7);
        --warn-bg: #fdf6e3;        
        --warn-border: #f2b83d;
        --sage: #9bb89f;           
        --sage-hover: #aecbb2;
        --sage-text: #d6e5d4;      
        --font-main: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        --font-accent: "Cormorant Garamond", Georgia, "Times New Roman", serif;
    }
        :root[data-theme="dark"] .navbar {
        color-scheme: dark;
        --primary: #167a91;
        --primary-hover: #1c93ae;
        --title: #8fe0ee;
        --muted: #9fb2b8;
        --text: #e5eef0;
        --text-soft: #b4c4c9;
        --border: #223a42;
        --bg-light: #0b161a;
        --surface: #102128;
        --icon-bg: rgba(143, 224, 238, 0.14);
        --chip: rgba(143, 224, 238, 0.12);
        --input-bg: #0b161a;
        --track: #223a42;
        --close-bg: #1c313a;
        --nav-bg: rgba(11, 22, 26, 0.88);
        --glass: rgba(16, 33, 40, 0.95);
        --badge-bg: rgba(16, 33, 40, 0.7);
        --warn-bg: rgba(242, 184, 61, 0.09);
        --warn-border: rgba(242, 184, 61, 0.6);
    }
        .navbar a { text-decoration: none; color: inherit; }
        .navbar .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        :root[data-theme="dark"] .navbar img { filter: brightness(0.85); }
        :root[data-theme="dark"] .navbar .hero-bg { filter: none; }
        .navbar .btn { display: inline-flex; align-items: center; justify-content: center; padding: 14px 28px; border-radius: 999px; font-size: 16px; font-weight: 600; transition: all 0.3s ease; cursor: pointer; gap: 8px; border: none; font-family: inherit;}
        .navbar .btn-primary { background-color: var(--primary); color: var(--white); box-shadow: 0 4px 15px rgba(15, 92, 110, .2); }
        .navbar .btn-primary:hover { background-color: var(--primary-hover); transform: translateY(-4px); box-shadow: 0 10px 25px rgba(15, 92, 110, .3); }
        .navbar { position: fixed; width: 100%; top: 0; z-index: 1000; background: var(--nav-bg); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border); padding: 12px 0; transition: background 0.4s ease, border-color 0.4s ease; }
        .navbar-container { display: grid; grid-template-columns: auto 1fr auto; align-items: center; gap: 24px; }
        .navbar .logo { font-size: 21px; font-weight: 800; color: var(--title); display: flex; align-items: center; gap: 10px; letter-spacing: -0.3px; }
        .navbar .logo-mark { display: grid; place-items: center; width: 38px; height: 38px; border-radius: 12px; background: #f1ede6; flex-shrink: 0; box-shadow: 0 4px 12px rgba(15, 92, 110, 0.25); }
        .navbar .logo-mark img { width: 32px; height: 32px; }
        :root[data-theme="dark"] .navbar .logo-mark img { filter: none; }
        .navbar .nav-actions { display: flex; align-items: center; justify-content: flex-end; gap: 12px; }
        .navbar .nav-links { display: flex; gap: 28px; align-items: center; justify-content: center; }
        .navbar .nav-links a { color: var(--text); font-size: 14.5px; font-weight: 600; transition: color 0.2s, border-color 0.2s; cursor: pointer; padding-bottom: 4px; border-bottom: 2px solid transparent; }
        .navbar .nav-links a:hover { color: var(--title); }
        .navbar .nav-links a.active { color: var(--title); border-bottom-color: var(--primary); }
        .navbar .nav-login { height: 42px; padding: 0 26px; font-size: 14.5px; font-weight: 700; white-space: nowrap; }
        .navbar .nav-actions a.nav-login { color: var(--white); }
        .navbar .nav-brand { display: flex; align-items: center; gap: 18px; min-width: 0; }
        @media (max-width: 1060px) and (min-width: 961px) {
            .navbar .nav-brand .nav-clock { display: none; }
        }
        @media (max-width: 960px) {
            .navbar .nav-brand { gap: 12px; }
        }
        @media (max-width: 600px) {
            .navbar .nav-brand { gap: 8px; }
        }
        .navbar .nav-toggle { display: none; width: 42px; height: 42px; padding: 0; border-radius: 50%; border: 1px solid var(--border); background: var(--surface); color: var(--title); cursor: pointer; place-items: center; flex-shrink: 0; transition: all 0.3s ease; }
        .navbar .nav-toggle:hover { border-color: var(--secondary); }
        .navbar .nav-toggle svg { width: 20px; height: 20px; }
        .navbar .nav-toggle .icon-close { display: none; }
        .navbar .nav-toggle.open .icon-close { display: block; }
        .navbar .nav-toggle.open .icon-burger { display: none; }
        .navbar .mobile-menu { display: none; position: absolute; top: 100%; left: 0; right: 0; background: var(--surface); border-bottom: 1px solid var(--border); box-shadow: 0 20px 30px rgba(0, 0, 0, 0.12); opacity: 0; visibility: hidden; transform: translateY(-10px); transition: all 0.3s ease; }
        .navbar .mobile-menu.open { opacity: 1; visibility: visible; transform: translateY(0); }
        .navbar .mobile-menu ul { list-style: none; margin: 0; padding: 10px 24px 18px; }
        .navbar .mobile-menu li { border-bottom: 1px solid var(--border); }
        .navbar .mobile-menu li:last-child { border-bottom: none; }
        .navbar .mobile-menu a { display: block; padding: 15px 4px; font-size: 16px; font-weight: 700; color: var(--text); transition: color 0.2s, padding-left 0.2s; }
        .navbar .mobile-menu a:hover, .navbar .mobile-menu a.active { color: var(--title); padding-left: 10px; }
        .navbar .nav-clock { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 42px; box-sizing: border-box; padding: 0 16px; border: 1px solid var(--border); border-radius: 14px; background: var(--surface); line-height: 1.15; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .navbar .nav-clock-date { font-size: 10.5px; font-weight: 600; color: var(--muted); letter-spacing: 0.2px; }
        .navbar .nav-clock-time { font-size: 15px; font-weight: 800; color: var(--title); letter-spacing: 0.5px; }
        .navbar .nav-clock-time .sec { color: var(--primary); }
        :root[data-theme="dark"] .navbar .nav-clock-time .sec { color: var(--secondary); }
        .navbar .theme-toggle { width: 42px; height: 42px; padding: 0; border-radius: 50%; border: 1px solid var(--border); background: var(--surface); color: var(--title); cursor: pointer; display: grid; place-items: center; flex-shrink: 0; transition: all 0.3s ease; }
        .navbar .theme-toggle:hover { transform: rotate(18deg) scale(1.08); border-color: var(--secondary); box-shadow: 0 6px 16px rgba(15, 92, 110, 0.18); }
        .navbar .theme-toggle svg { width: 20px; height: 20px; }
        .navbar .theme-toggle .icon-sun { display: none; }
        :root[data-theme="dark"] .navbar .theme-toggle .icon-sun { display: block; }
        :root[data-theme="dark"] .navbar .theme-toggle .icon-moon { display: none; }
        :root[data-theme="dark"] .navbar .factors { background:
            radial-gradient(620px 320px at 12% 18%, rgba(22, 122, 145, 0.16), transparent 70%),
            radial-gradient(700px 360px at 88% 85%, rgba(22, 122, 145, 0.12), transparent 70%),
            var(--surface); }
        :root[data-theme="dark"] .navbar .factors::before { background-image: radial-gradient(circle, rgba(143, 224, 238, 0.30) 1.2px, transparent 1.7px); }
        :root[data-theme="dark"] .navbar .factor-blob { opacity: 0.20; background: #1c9aa8; }
        .navbar .factors .container { position: relative; z-index: 1; }
        :root[data-theme="dark"] .navbar .factors .section-title { color: #bff0f8; text-shadow: none; }
        :root[data-theme="dark"] .navbar .factors .section-desc { color: #d3e1e5; text-shadow: none; }
        :root[data-theme="dark"] .navbar .ft-search input { background: rgba(255, 255, 255, .06); border-color: var(--border); color: #fff; }
        :root[data-theme="dark"] .navbar .ft-count, :root[data-theme="dark"] .navbar .ft-chip { background: rgba(255, 255, 255, .08); color: #d3e1e5; }
        :root[data-theme="dark"] .navbar .ft-count b { color: #6ee7d7; }
        :root[data-theme="dark"] .navbar .ft-chips > small { color: #b4c4c9; }
        :root[data-theme="dark"] .navbar .ft-clear { background: rgba(255, 255, 255, .12); color: #d3e1e5; }
        :root[data-theme="dark"] .navbar .ms-results { background: rgba(16, 33, 40, .98); border-color: var(--border); }
        :root[data-theme="dark"] .navbar .ms-item:hover, :root[data-theme="dark"] .navbar .ms-item.on { background: rgba(255, 255, 255, .08); }
        :root[data-theme="dark"] .navbar .ms-title { color: #fff; }
        :root[data-theme="dark"] .navbar .ms-snip, :root[data-theme="dark"] .navbar .ms-none { color: #b4c4c9; }
        :root[data-theme="dark"] .navbar .ms-tag { background: rgba(110, 231, 215, .14); color: #6ee7d7; }
        :root[data-theme="dark"] .navbar .factor-card { background: rgba(16, 33, 40, 0.9); border-color: var(--border); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25); }
        :root[data-theme="dark"] .navbar .factor-card:hover { box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4); }
        :root[data-theme="dark"] .navbar .steps { background:
            radial-gradient(620px 320px at 12% 18%, rgba(22, 122, 145, 0.16), transparent 70%),
            radial-gradient(700px 360px at 88% 85%, rgba(22, 122, 145, 0.12), transparent 70%),
            var(--surface); }
        :root[data-theme="dark"] .navbar .steps::before { background-image: radial-gradient(circle, rgba(143, 224, 238, 0.30) 1.2px, transparent 1.7px); }
        :root[data-theme="dark"] .navbar .step-blob { opacity: 0.20; background: #1c9aa8; }
        .navbar .steps .container { position: relative; z-index: 1; }
        :root[data-theme="dark"] .navbar .steps .section-title { color: #bff0f8; text-shadow: none; }
        :root[data-theme="dark"] .navbar .steps .section-desc { color: #d3e1e5; text-shadow: none; }
        :root[data-theme="dark"] .navbar .step-card { background: rgba(16, 33, 40, 0.94); border-color: var(--border); box-shadow: 0 14px 40px rgba(0, 0, 0, 0.35); }
        :root[data-theme="dark"] .navbar .t-green { background: rgba(34, 197, 94, 0.16); color: #86efac; border-color: rgba(34, 197, 94, 0.35); }
        :root[data-theme="dark"] .navbar .t-blue { background: rgba(59, 130, 246, 0.16); color: #93c5fd; border-color: rgba(59, 130, 246, 0.35); }
        :root[data-theme="dark"] .navbar .t-orange { background: rgba(249, 115, 22, 0.16); color: #fdba74; border-color: rgba(249, 115, 22, 0.35); }
        :root[data-theme="dark"] .navbar .i-green { background: rgba(34, 197, 94, 0.16); color: #4ade80; border-color: rgba(34, 197, 94, 0.35); }
        :root[data-theme="dark"] .navbar .i-teal { background: rgba(143, 224, 238, 0.14); color: #8fe0ee; border-color: rgba(143, 224, 238, 0.35); }
        :root[data-theme="dark"] .navbar .i-amber { background: rgba(245, 158, 11, 0.16); color: #fbbf24; border-color: rgba(245, 158, 11, 0.35); }
        :root[data-theme="dark"] .navbar .step-num { border-color: #102128; }
        :root[data-theme="dark"] .navbar .step-card h3 { color: #bff0f8; }
        :root[data-theme="dark"] .navbar .step-card p { color: #e6f1f4; }
        :root[data-theme="dark"] .navbar .steps-note { color: #d3e1e5; text-shadow: none; }
        :root[data-theme="dark"] .navbar .steps-note svg { color: var(--secondary); }
        :root[data-theme="dark"] .navbar .image-section { background:
            radial-gradient(620px 320px at 12% 18%, rgba(22, 122, 145, 0.16), transparent 70%),
            radial-gradient(700px 360px at 88% 85%, rgba(22, 122, 145, 0.12), transparent 70%),
            var(--surface); }
        :root[data-theme="dark"] .navbar .image-section::before { background-image: radial-gradient(circle, rgba(143, 224, 238, 0.30) 1.2px, transparent 1.7px); }
        :root[data-theme="dark"] .navbar .img-blob { opacity: 0.20; background: #1c9aa8; }
        :root[data-theme="dark"] .navbar .factor-blob, :root[data-theme="dark"] .navbar .step-blob, :root[data-theme="dark"] .navbar .img-blob { --rc: 143, 224, 238; opacity: 0.55; background:
            radial-gradient(circle at center, rgba(var(--rc), 0.22) 0 17%, transparent 17.5%),
            repeating-radial-gradient(circle at center, transparent 0 21px, rgba(var(--rc), 0.34) 21px 24px); }
        :root[data-theme="dark"] .navbar .step-blob { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='rgb(143,224,238)' fill-opacity='.34'%3E%3Cellipse cx='72' cy='150' rx='16' ry='34' transform='rotate(-50 72 150)'/%3E%3Cellipse cx='128' cy='140' rx='16' ry='34' transform='rotate(50 128 140)'/%3E%3Cellipse cx='70' cy='98' rx='15' ry='32' transform='rotate(-45 70 98)'/%3E%3Cellipse cx='131' cy='90' rx='15' ry='32' transform='rotate(45 131 90)'/%3E%3Cellipse cx='80' cy='52' rx='12' ry='26' transform='rotate(-35 80 52)'/%3E%3Cellipse cx='122' cy='46' rx='12' ry='26' transform='rotate(35 122 46)'/%3E%3Cellipse cx='100' cy='20' rx='10' ry='22'/%3E%3C/g%3E%3Cpath d='M100 196 C97 150 103 90 100 28' fill='none' stroke='rgb(143,224,238)' stroke-opacity='.5' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E"); background-size: contain; background-repeat: no-repeat; background-position: center; opacity: 0.6; }
        :root[data-theme="dark"] .navbar .img-blob { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='rgb(251,191,36)' fill-opacity='.36'%3E%3Cpath d='M100 38 Q108.68 91.32 162 100 Q108.68 108.68 100 162 Q91.32 108.68 38 100 Q91.32 91.32 100 38 Z'/%3E%3Cpath d='M38 24 Q41.36 44.64 62 48 Q41.36 51.36 38 72 Q34.64 51.36 14 48 Q34.64 44.64 38 24 Z'/%3E%3Cpath d='M162 20 Q164.52 35.48 180 38 Q164.52 40.52 162 56 Q159.48 40.52 144 38 Q159.48 35.48 162 20 Z'/%3E%3Cpath d='M156 134 Q159.92 158.08 184 162 Q159.92 165.92 156 190 Q152.08 165.92 128 162 Q152.08 158.08 156 134 Z'/%3E%3Cpath d='M44 137 Q46.1 149.9 59 152 Q46.1 154.1 44 167 Q41.9 154.1 29 152 Q41.9 149.9 44 137 Z'/%3E%3C/g%3E%3Ccircle cx='100' cy='100' r='88' fill='none' stroke='rgb(251,191,36)' stroke-opacity='.22' stroke-width='2' stroke-dasharray='2 8' stroke-linecap='round'/%3E%3C/svg%3E"); background-size: contain; background-repeat: no-repeat; background-position: center; opacity: 0.6; }
        :root[data-theme="dark"] .navbar .image-wrapper { background: rgba(16, 33, 40, 0.94); }
        :root[data-theme="dark"] .navbar .image-content { background: rgba(16, 33, 40, 0.94); border-color: var(--border); }
        :root[data-theme="dark"] .navbar .img-badge { background: rgba(34, 197, 94, 0.16); color: #86efac; }
        :root[data-theme="dark"] .navbar .image-content h2 { color: #bff0f8; }
        :root[data-theme="dark"] .navbar .image-content p { color: #d3e1e5; }
        :root[data-theme="dark"] .navbar .check-list li { background: rgba(255, 255, 255, 0.04); color: #e6f1f4; }
        :root[data-theme="dark"] .navbar .ci-green { background: rgba(34, 197, 94, 0.16); color: #4ade80; }
        :root[data-theme="dark"] .navbar .ci-amber { background: rgba(245, 158, 11, 0.16); color: #fbbf24; }
        :root[data-theme="dark"] .navbar .ci-rose { background: rgba(244, 63, 94, 0.16); color: #fb7185; }
        :root[data-theme="dark"] .navbar .btn-burnout { color: #bff0f8; background: rgba(143, 224, 238, 0.10); border-color: var(--border); }
        :root[data-theme="dark"] .navbar .dataset-stats { background:
            radial-gradient(620px 320px at 12% 18%, rgba(22, 122, 145, 0.16), transparent 70%),
            radial-gradient(700px 360px at 88% 85%, rgba(22, 122, 145, 0.12), transparent 70%),
            var(--surface); }
        :root[data-theme="dark"] .navbar .dataset-stats::before { background-image: radial-gradient(circle, rgba(143, 224, 238, 0.30) 1.2px, transparent 1.7px); }
        .navbar .dataset-stats .container { position: relative; z-index: 1; }
        :root[data-theme="dark"] .navbar .data-deco { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg stroke='rgb(196,181,253)' stroke-opacity='.38' stroke-width='2.5' stroke-linecap='round'%3E%3Cline x1='40' y1='50' x2='100' y2='28'/%3E%3Cline x1='100' y1='28' x2='160' y2='68'/%3E%3Cline x1='40' y1='50' x2='70' y2='112'/%3E%3Cline x1='100' y1='28' x2='70' y2='112'/%3E%3Cline x1='100' y1='28' x2='132' y2='122'/%3E%3Cline x1='160' y1='68' x2='132' y2='122'/%3E%3Cline x1='70' y1='112' x2='132' y2='122'/%3E%3Cline x1='70' y1='112' x2='28' y2='164'/%3E%3Cline x1='70' y1='112' x2='110' y2='170'/%3E%3Cline x1='132' y1='122' x2='110' y2='170'/%3E%3Cline x1='132' y1='122' x2='172' y2='150'/%3E%3Cline x1='160' y1='68' x2='172' y2='150'/%3E%3Cline x1='110' y1='170' x2='172' y2='150'/%3E%3Cline x1='28' y1='164' x2='110' y2='170'/%3E%3C/g%3E%3Cg fill='rgb(196,181,253)' fill-opacity='.42'%3E%3Ccircle cx='40' cy='50' r='9'/%3E%3Ccircle cx='100' cy='28' r='11'/%3E%3Ccircle cx='160' cy='68' r='8'/%3E%3Ccircle cx='70' cy='112' r='12'/%3E%3Ccircle cx='132' cy='122' r='9'/%3E%3Ccircle cx='28' cy='164' r='8'/%3E%3Ccircle cx='110' cy='170' r='10'/%3E%3Ccircle cx='172' cy='150' r='9'/%3E%3C/g%3E%3C/svg%3E"); opacity: 0.6; }
        :root[data-theme="dark"] .navbar .dataset-stats h2 { color: #bff0f8; text-shadow: none; }
        :root[data-theme="dark"] .navbar .dataset-stats .section-desc { color: #d3e1e5; text-shadow: none; }
        :root[data-theme="dark"] .navbar .stat-item { background: rgba(16, 33, 40, 0.94); border-color: var(--border); box-shadow: 0 14px 40px rgba(0, 0, 0, 0.35); }
        :root[data-theme="dark"] .navbar .stat-item h3 { color: #5eead4; }
        :root[data-theme="dark"] .navbar .stat-item p { color: #e6f1f4; }
        :root[data-theme="dark"] .navbar .stat-item small { color: #b4c4c9; }
        :root[data-theme="dark"] .navbar .blog-section { background:
            radial-gradient(640px 340px at 12% 18%, rgba(244, 114, 90, 0.14), transparent 70%),
            radial-gradient(720px 380px at 88% 85%, rgba(245, 158, 11, 0.10), transparent 70%),
            var(--surface); }
        :root[data-theme="dark"] .navbar .blog-section::before { background-image: radial-gradient(circle, rgba(253, 164, 175, 0.28) 1.2px, transparent 1.7px); }
        :root[data-theme="dark"] .navbar .blog-deco { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='rgb(253,164,175)' fill-opacity='.36'%3E%3Crect x='14' y='26' width='112' height='72' rx='24'/%3E%3Cpath d='M46 94 L34 130 L82 96Z'/%3E%3Crect x='84' y='108' width='100' height='62' rx='22'/%3E%3Cpath d='M150 166 L170 192 L136 166Z'/%3E%3Ccircle cx='152' cy='42' r='15'/%3E%3Ccircle cx='28' cy='156' r='10'/%3E%3Ccircle cx='176' cy='92' r='7'/%3E%3C/g%3E%3Cg fill='none' stroke='rgb(253,164,175)' stroke-opacity='.45' stroke-width='3' stroke-linecap='round'%3E%3Cpath d='M40 54h60M40 70h38'/%3E%3Cpath d='M104 130h56M104 146h34'/%3E%3C/g%3E%3C/svg%3E"); opacity: 0.6; }
        .navbar .blog-section .container { position: relative; z-index: 1; }
        :root[data-theme="dark"] .navbar .blog-header .section-title { color: #bff0f8; text-shadow: none; }
        :root[data-theme="dark"] .navbar .blog-header .section-desc { color: #d3e1e5; text-shadow: none; }
        :root[data-theme="dark"] .navbar .blog-header .section-desc em { color: var(--secondary); }
        :root[data-theme="dark"] .navbar .blog-card { background: rgba(16, 33, 40, 0.94); border-color: var(--border); box-shadow: 0 14px 40px rgba(0, 0, 0, 0.35); }
        :root[data-theme="dark"] .navbar .blog-date { background: rgba(94, 234, 212, 0.12); border-color: rgba(94, 234, 212, 0.3); color: #5eead4; }
        :root[data-theme="dark"] .navbar .blog-content h4 { color: #e6f1f4; }
        :root[data-theme="dark"] .navbar .blog-content p { color: #b4c4c9; }
        :root[data-theme="dark"] .navbar .blog-link { color: var(--secondary); }
        :root[data-theme="dark"] .navbar .testimonial { background:
            radial-gradient(620px 320px at 12% 18%, rgba(22, 122, 145, 0.16), transparent 70%),
            radial-gradient(700px 360px at 88% 85%, rgba(22, 122, 145, 0.12), transparent 70%),
            var(--surface); }
        :root[data-theme="dark"] .navbar .testimonial::before { background-image: radial-gradient(circle, rgba(143, 224, 238, 0.30) 1.2px, transparent 1.7px); }
        :root[data-theme="dark"] .navbar .testi-deco { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='rgb(244,170,214)' fill-opacity='.36'%3E%3Ccircle cx='46' cy='56' r='22'/%3E%3Cpath d='M24 56 C24 84 36 100 58 104 L62 92 C50 88 44 80 46 70Z'/%3E%3Ccircle cx='112' cy='56' r='22'/%3E%3Cpath d='M90 56 C90 84 102 100 124 104 L128 92 C116 88 110 80 112 70Z'/%3E%3Cpath transform='translate(108 108) scale(.8)' d='M50 88 C10 58 18 26 40 28 C46 29 50 36 50 36 C50 36 54 29 60 28 C82 26 90 58 50 88Z'/%3E%3Cpath transform='translate(14 128) scale(.5)' d='M50 88 C10 58 18 26 40 28 C46 29 50 36 50 36 C50 36 54 29 60 28 C82 26 90 58 50 88Z'/%3E%3Ccircle cx='168' cy='40' r='9'/%3E%3Ccircle cx='28' cy='20' r='6'/%3E%3Ccircle cx='176' cy='176' r='7'/%3E%3C/g%3E%3C/svg%3E"); opacity: 0.6; }
        .navbar .testimonial .container { position: relative; z-index: 1; }
        :root[data-theme="dark"] .navbar .testimonial .section-title { color: #bff0f8; text-shadow: none; }
        :root[data-theme="dark"] .navbar .testimonial .section-title em { color: var(--secondary); }
        :root[data-theme="dark"] .navbar .testimonial .section-desc { color: #d3e1e5; text-shadow: none; }
        :root[data-theme="dark"] .navbar .testi-card { background: rgba(16, 33, 40, 0.94); border-color: var(--border); box-shadow: 0 14px 40px rgba(0, 0, 0, 0.35); }
        :root[data-theme="dark"] .navbar .testi-rating { color: #b4c4c9; }
        :root[data-theme="dark"] .navbar .testi-text { color: #e6f1f4; }
        :root[data-theme="dark"] .navbar .testi-info h4 { color: #ffffff; }
        :root[data-theme="dark"] .navbar .testi-info p { color: var(--secondary); }
        :root[data-theme="dark"] .navbar .testi-info p.warm { color: #fdba74; }
        :root[data-theme="dark"] .navbar .faq { background:
            radial-gradient(620px 320px at 12% 18%, rgba(22, 122, 145, 0.16), transparent 70%),
            radial-gradient(700px 360px at 88% 85%, rgba(22, 122, 145, 0.12), transparent 70%),
            var(--surface); }
        :root[data-theme="dark"] .navbar .faq::before { background-image: radial-gradient(circle, rgba(143, 224, 238, 0.30) 1.2px, transparent 1.7px); }
        .navbar .faq .container { position: relative; z-index: 1; }
        :root[data-theme="dark"] .navbar .faq .section-title { color: #bff0f8; text-shadow: none; }
        :root[data-theme="dark"] .navbar .faq .section-desc { color: #d3e1e5; text-shadow: none; }
        :root[data-theme="dark"] .navbar .faq details { background: rgba(16, 33, 40, 0.94); border-color: var(--border); box-shadow: 0 8px 26px rgba(0, 0, 0, 0.3); }
        :root[data-theme="dark"] .navbar .faq summary { color: #e6f1f4; }
        :root[data-theme="dark"] .navbar .fq-teal { --fc: #5eead4; --fb: rgba(94, 234, 212, 0.12); --fbd: rgba(94, 234, 212, 0.3); }
        :root[data-theme="dark"] .navbar .fq-amber { --fc: #fbbf24; --fb: rgba(245, 158, 11, 0.14); --fbd: rgba(245, 158, 11, 0.32); }
        :root[data-theme="dark"] .navbar .fq-indigo { --fc: #a5b4fc; --fb: rgba(99, 102, 241, 0.16); --fbd: rgba(99, 102, 241, 0.34); }
        :root[data-theme="dark"] .navbar .fq-rose { --fc: #fb7185; --fb: rgba(244, 63, 94, 0.14); --fbd: rgba(244, 63, 94, 0.32); }
        :root[data-theme="dark"] .navbar .fq-green { --fc: #4ade80; --fb: rgba(34, 197, 94, 0.14); --fbd: rgba(34, 197, 94, 0.32); }
        :root[data-theme="dark"] .navbar .fq-cyan { --fc: #67e8f9; --fb: rgba(6, 182, 212, 0.14); --fbd: rgba(6, 182, 212, 0.32); }
        :root[data-theme="dark"] .navbar .fq-orange { --fc: #fdba74; --fb: rgba(249, 115, 22, 0.14); --fbd: rgba(249, 115, 22, 0.32); }
        :root[data-theme="dark"] .navbar .faq-content { color: #d3e1e5; }
        :root[data-theme="dark"] .navbar .btn-faq-alt { color: #e6f1f4; background: rgba(16, 33, 40, 0.94); }
        :root[data-theme="dark"] .navbar .help { background:
            radial-gradient(620px 320px at 12% 18%, rgba(22, 122, 145, 0.16), transparent 70%),
            radial-gradient(700px 360px at 88% 85%, rgba(22, 122, 145, 0.12), transparent 70%),
            var(--surface); }
        :root[data-theme="dark"] .navbar .help::before { background-image: radial-gradient(circle, rgba(143, 224, 238, 0.30) 1.2px, transparent 1.7px); }
        .navbar .help .container { position: relative; z-index: 1; }
        :root[data-theme="dark"] .navbar .help-deco { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='rgb(147,197,253)' fill-opacity='.36' fill-rule='evenodd'%3E%3Cpath d='M100 20 C75 40 50 42 30 42 C30 100 50 150 100 184 C150 150 170 100 170 42 C150 42 125 40 100 20Z M92 76h16v20h20v16h-20v20H92v-20H72V96h20Z'/%3E%3Cpath d='M172 140h8v-8h8v8h8v8h-8v8h-8v-8h-8z'/%3E%3Cpath d='M8 112h6v-6h6v6h6v6h-6v6h-6v-6H8z'/%3E%3Ccircle cx='20' cy='40' r='8'/%3E%3Ccircle cx='184' cy='84' r='6'/%3E%3Ccircle cx='150' cy='190' r='5'/%3E%3C/g%3E%3C/svg%3E"); opacity: 0.6; }
        :root[data-theme="dark"] .navbar .help .section-title { color: #bff0f8; text-shadow: none; }
        :root[data-theme="dark"] .navbar .help .section-desc { color: #d3e1e5; text-shadow: none; }
        :root[data-theme="dark"] .navbar .help-card { background: rgba(16, 33, 40, 0.94); border-color: var(--border); }
        :root[data-theme="dark"] .navbar .help-card.emergency { background: rgba(48, 38, 16, 0.92); }
        :root[data-theme="dark"] .navbar .help-card.emergency .help-icon { color: #f2b83d; }
        :root[data-theme="dark"] .navbar .text-danger { color: #f87171; }
        @media (max-width: 1180px) {
            .navbar .nav-clock-date { display: none; }
            .navbar .nav-clock-time { font-size: 16px; }
        }
        @media (max-width: 1024px) {
            .navbar .nav-links { gap: 14px; }
            .navbar .nav-links a { font-size: 14px; }
            .navbar-container { gap: 14px; }
        }
        @media (max-width: 960px) {
            .navbar .nav-links { display: none; }
            .navbar .nav-toggle { display: grid; }
            .navbar .mobile-menu { display: block; }
            .navbar-container { grid-template-columns: 1fr auto; }
        }
        @media (max-width: 600px) {
            .navbar .nav-actions { gap: 8px; }
            .navbar .nav-clock { padding: 0 10px; }
            .navbar .nav-clock-time { font-size: 14px; }
            .navbar .nav-login { padding: 0 16px; font-size: 14px; }
            .navbar .theme-toggle, .navbar .nav-toggle { width: 38px; height: 38px; }
            .navbar .nav-clock, .navbar .nav-login { height: 38px; }
            .navbar .logo { font-size: 18px; gap: 8px; }
            .navbar .logo-mark { width: 32px; height: 32px; border-radius: 10px; }
            .navbar .logo-mark img { width: 27px; height: 27px; }
            .navbar-container { gap: 8px; }
            .navbar .nav-clock { padding: 0 8px; }
            .navbar .nav-login { padding: 0 14px; }
            .navbar .faq-actions .btn { width: 100%; }
        }
        @media (max-width: 420px) {
            .navbar .nav-clock { display: none; }
            .navbar .nav-login { padding: 0 11px; font-size: 12.5px; }
            .navbar .logo { font-size: 17px; }
            .navbar .nav-actions { gap: 6px; }
        }
        @media (max-width: 380px) {
            .navbar .logo { font-size: 16px; }
            .navbar .nav-login { padding: 0 10px; font-size: 11.5px; }
            .navbar .container { padding-left: 10px; padding-right: 10px; }
            .navbar .logo { gap: 6px; }
            .navbar .nav-actions { gap: 5px; }
            .navbar .theme-toggle, .navbar .nav-toggle { width: 34px; height: 34px; }
            .navbar .nav-login { height: 34px; }
        }
        .navbar a { text-decoration: none; }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="nav-brand">
            <a href="{{ route('beranda') }}" class="logo">
                <span class="logo-mark">
                    <img src="data:image/png;base64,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" alt="">
                </span>
                Mindset
            </a>

            <!-- JAM DIGITAL: hari, tanggal, jam : menit : detik -->
                <div class="nav-clock" id="navClock" aria-live="off" title="Waktu saat ini">
                    <span class="nav-clock-date" id="clockDate">--, -- --- ----</span>
                    <span class="nav-clock-time"><span id="clockHM">--:--</span><span class="sec">:<span id="clockS">--</span></span></span>
                </div>
            </div>

            <!-- MENU TENGAH (desktop) -->
            <div class="nav-links">
                <a href="{{ route('beranda') }}">Beranda</a>
                <a href="{{ route('detail.faktor') }}" data-section="faktor">Faktor</a>
                <a href="{{ route('detail.cara-kerja') }}" data-section="cara-kerja" class="active" aria-current="page">Cara Kerja</a>
                <a href="{{ route('detail.dataset') }}" data-section="dataset">Dataset</a>
                <a href="{{ route('detail.artikel') }}" data-section="artikel">Artikel</a>
                <a href="{{ route('detail.testimoni') }}" data-section="testimoni">Testimoni</a>
                <a href="{{ route('detail.faq') }}" data-section="faq">FAQ</a>
            </div>

            <!-- AKSI KANAN: jam, mode gelap/terang, login, hamburger -->
            <div class="nav-actions">
                

                <!-- TOMBOL MODE GELAP / TERANG -->
                <button type="button" id="themeToggle" class="theme-toggle" onclick="toggleTheme()" aria-label="Ganti ke mode gelap" title="Ganti ke mode gelap">
                    <!-- Ikon bulan (tampil di mode terang) -->
                    <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <!-- Ikon matahari (tampil di mode gelap) -->
                    <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                </button>

                <!-- Kondisi Laravel: Mengecek apakah user sudah login -->
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary nav-login">Dashboard</a>
                @else
                    <!-- Belum login: menuju halaman login -->
                    <a href="{{ route('login') }}" class="btn btn-primary nav-login">
                        Tes Tingkat Stres
                    </a>
                @endauth

                <!-- TOMBOL HAMBURGER (hanya tampil di HP/tablet) -->
                <button type="button" id="navToggle" class="nav-toggle" aria-label="Buka menu" aria-expanded="false" aria-controls="mobileMenu">
                    <svg class="icon-burger" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    <svg class="icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
        </div>

        <!-- MENU DROPDOWN UNTUK HP -->
        <div class="mobile-menu" id="mobileMenu">
            <ul>
                <li><a href="{{ route('beranda') }}">Beranda</a></li>
                <li><a href="{{ route('detail.faktor') }}" data-section="faktor">Faktor</a></li>
                <li><a href="{{ route('detail.cara-kerja') }}" data-section="cara-kerja" class="active" aria-current="page">Cara Kerja</a></li>
                <li><a href="{{ route('detail.dataset') }}" data-section="dataset">Dataset</a></li>
                <li><a href="{{ route('detail.artikel') }}" data-section="artikel">Artikel</a></li>
                <li><a href="{{ route('detail.testimoni') }}" data-section="testimoni">Testimoni</a></li>
                <li><a href="{{ route('detail.faq') }}" data-section="faq">FAQ</a></li>
            </ul>
        </div>
    </nav>

<div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

<!-- KONTEN CARA KERJA -->
<main class="content-container">

    <div class="page-top">
        <a class="back" href="{{ route('beranda') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Kembali ke Beranda Utama
        </a>
    </div>

    <!-- HERO FOTO + HIASAN DI BELAKANGNYA -->
    <div class="hero-wrap">
        <span class="hero-deco blob" aria-hidden="true"></span>
        <span class="hero-deco ripple" aria-hidden="true"></span>
        <span class="hero-deco leaf dl1" aria-hidden="true"></span>
        <span class="hero-deco leaf dl2" aria-hidden="true"></span>

        <section class="faktor-hero">
            <!-- Ganti foto di public/images/cara-kerja-hero.jpg -->
            <img class="faktor-hero-bg" src="{{ asset('images/cara-kerja-hero.jpg') }}"
                onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=1600&q=80'"
                alt="Danau tenang dikelilingi hutan pinus saat matahari terbit" draggable="false">

            <span class="hero-badge">Proses Sistem</span>

            <div class="hero-main">
                <h1>Bagaimana <em>MindStat</em> Bekerja?</h1>
                <p class="hero-desc">
                    MindStat dirancang untuk membantu memberikan gambaran tingkat stres
                    mahasiswa melalui data yang dimasukkan dan proses analisis menggunakan
                    <span class="mint">machine learning</span> secara objektif, aman, dan terpercaya.
                </p>
            </div>

            <div class="hero-stats">
                <div class="stat-tile st-white"><strong>~3 Menit</strong><span>Durasi Asesmen Cepat</span></div>
                <div class="stat-tile st-mint"><strong>100% Anonim</strong><span>Tanpa Pengambilan Nama/NIM</span></div>
                <div class="stat-tile st-gold"><strong>Ensemble AI</strong><span>Algoritma Terverifikasi</span></div>
                <div class="stat-tile st-white"><strong>Privasi Terenkripsi</strong><span>Protokol SHA-256</span></div>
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

        <section class="steps">

            <!-- 01 -->
            <article class="step s1 active">
                <div class="st-head">
                    <div class="st-badges"><span class="num">01</span><span class="st-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/></svg></span></div>
                    <div class="st-title"><h3>Pengisian Data</h3><p>Mahasiswa mengisi informasi dan indikator yang diminta pada formulir prediksi secara mandiri.</p></div>
                    <span class="st-pill">Input Form Mahasiswa</span>
                </div>
                <div class="st-body">
                    <div class="chips">
                        <span class="chip">Jam Tidur &amp; Kualitas Istirahat</span>
                        <span class="chip">SKS &amp; Beban Tugas Kuliah</span>
                        <span class="chip">Kondisi Fisik &amp; Finansial</span>
                        <span class="chip">Dukungan Sosial</span>
                    </div>
                    <div class="panel">
                        <div class="pn-title"><span>Form Progress</span><span class="pn-tag">4/4 (100%)</span></div>
                        <div class="bar"><i></i></div>
                        <div class="pn-row"><span>Jam Tidur Harian</span><b class="mono">6.5 Jam</b></div>
                        <div class="pn-row"><span>Beban SKS Semester</span><b class="mono">21 SKS</b></div>
                    </div>
                </div>
            </article>

            <!-- 02 -->
            <article class="step s2">
                <div class="st-head">
                    <div class="st-badges"><span class="num">02</span><span class="st-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg></span></div>
                    <div class="st-title"><h3>Validasi Data</h3><p>Sistem memeriksa kelengkapan dan kesesuaian data sebelum diproses.</p></div>
                    <span class="st-pill">Data Quality &amp; Sanity Check</span>
                </div>
                <div class="st-body">
                    <div class="chips">
                        <span class="chip ok">Deteksi Rentang Nilai Ekstrem (Outlier)</span>
                        <span class="chip ok">Verifikasi Data Kosong (Null Value Elimination)</span>
                        <span class="chip ok">Konsistensi Logika Respon</span>
                    </div>
                    <div class="panel">
                        <div class="pn-title"><span>Validation Stream</span><span class="pn-tag">PASS: 100%</span></div>
                        <div class="pn-row mono"><span>Null Check (16 Vars)</span><b>0 Null &#10003;</b></div>
                        <div class="pn-row mono"><span>Z-Score Outlier</span><b>Safe (&lt; 3&sigma;) &#10003;</b></div>
                    </div>
                </div>
            </article>

            <!-- 03 -->
            <article class="step s3">
                <div class="st-head">
                    <div class="st-badges"><span class="num">03</span><span class="st-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg></span></div>
                    <div class="st-title"><h3>Pengolahan Data</h3><p>Data dipersiapkan sesuai format dan tahapan preprocessing yang digunakan oleh model.</p></div>
                    <span class="st-pill">Preprocessing &amp; Normalization</span>
                </div>
                <div class="st-body">
                    <div class="chips">
                        <span class="chip mono"><code>MinMaxScaler</code> Normalisasi Skala 0 s/d 1</span>
                        <span class="chip mono"><code>Encoding</code> Transformasi Variabel Kategorik</span>
                        <span class="chip mono"><code>Feature Weight</code> Pembobotan Dimensi Multivariat</span>
                    </div>
                    <div class="panel">
                        <div class="pn-title"><span>Feature Normalizer</span><span class="pn-tag">f(x) = (x-min)/(max-min)</span></div>
                        <div class="bar-row mono"><span>Raw (0-16)</span><div class="bar" style="--w:68%"><i></i></div><b>68.0</b></div>
                        <div class="arrow-down">&darr;</div>
                        <div class="bar-row mono"><span>Scaled [0,1]</span><div class="bar" style="--w:68%"><i></i></div><b>0.68</b></div>
                    </div>
                </div>
            </article>

            <!-- 04 -->
            <article class="step s4">
                <div class="st-head">
                    <div class="st-badges"><span class="num">04</span><span class="st-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="12" rx="2"/><path d="M9 20h6M12 16v4M9 9h.01M15 9h.01M9.5 12.5c1.5 1 3.5 1 5 0"/></svg></span></div>
                    <div class="st-title"><h3>Analisis Machine Learning</h3><p>Model machine learning memproses data masukan untuk menghasilkan prediksi.</p></div>
                    <span class="st-pill">Inference &amp; Pattern Recognition</span>
                </div>
                <div class="st-body">
                    <div class="chips">
                        <span class="chip">Random Forest Classifier (Akurasi Teruji)</span>
                        <span class="chip">Multi-layer Perceptron (Analisis Kompleks)</span>
                        <span class="chip">Cross-validation 5-Fold Terkalibrasi</span>
                    </div>
                    <div class="panel">
                        <div class="pn-title"><span>Ensemble Architecture</span><span class="pn-tag">RF + MLP</span></div>
                        <svg class="net" viewBox="0 0 240 52" aria-hidden="true">
                            <g class="l"><line x1="30" y1="12" x2="90" y2="14"/><line x1="30" y1="12" x2="90" y2="26"/><line x1="30" y1="26" x2="90" y2="14"/><line x1="30" y1="26" x2="90" y2="26"/><line x1="30" y1="40" x2="90" y2="26"/><line x1="30" y1="40" x2="90" y2="38"/><line x1="90" y1="14" x2="150" y2="22"/><line x1="90" y1="26" x2="150" y2="22"/><line x1="90" y1="38" x2="150" y2="34"/><line x1="90" y1="26" x2="150" y2="34"/><line x1="150" y1="22" x2="210" y2="28"/><line x1="150" y1="34" x2="210" y2="28"/></g>
                            <circle cx="30" cy="12" r="3.5"/><circle cx="30" cy="26" r="3.5"/><circle cx="30" cy="40" r="3.5"/>
                            <circle class="pulse" cx="90" cy="14" r="4"/><circle cx="90" cy="26" r="4"/><circle class="pulse" cx="90" cy="38" r="4"/>
                            <circle cx="150" cy="22" r="4.5"/><circle class="pulse" cx="150" cy="34" r="4.5"/>
                            <circle cx="210" cy="28" r="7"/>
                        </svg>
                    </div>
                </div>
            </article>

            <!-- 05 -->
            <article class="step s5">
                <div class="st-head">
                    <div class="st-badges"><span class="num">05</span><span class="st-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg></span></div>
                    <div class="st-title"><h3>Hasil Prediksi</h3><p>Sistem menampilkan kategori hasil prediksi berdasarkan keluaran model.</p></div>
                    <span class="st-pill">Insight &amp; Tindak Lanjut</span>
                </div>
                <div class="st-body">
                    <div class="chips">
                        <span class="chip">Kategori: Rendah / Sedang / Perlu Perhatian</span>
                        <span class="chip">Pemetaan Faktor Pemicu Utama (Root Cause)</span>
                        <span class="chip">Saran Koping Stres &amp; Rekomendasi Konseling</span>
                    </div>
                    <div class="panel">
                        <div class="pn-title"><span>Output Scorecard</span><span class="pn-tag">Sedang / Moderat</span></div>
                        <div class="score">
                            <svg class="donut" viewBox="0 0 36 36" aria-hidden="true"><circle class="tr" cx="18" cy="18" r="15"/><circle class="pg" cx="18" cy="18" r="15"/><text x="18" y="21.5" text-anchor="middle">42</text></svg>
                            <dl><dt>Pemicu Utama:</dt><dd>Beban SKS (62%)</dd><dt>Aksi Cepat:</dt><dd>Koping Relaksasi</dd></dl>
                        </div>
                    </div>
                </div>
            </article>
        </section>

        <!-- SIMULASI PIPELINE -->
        <section class="pipeline">
            <div class="pipe-eyebrow">Simulasi Pipeline Real-Time</div>
            <h2>Bagaimana AI Memproses Data Secara Transparan</h2>
            <p>Setiap tahapan dikalkulasi secara terisolasi tanpa menyimpan riwayat identitas mahasiswa, memprioritaskan privasi data kesehatan mental 100%.</p>
            <div class="pipe-grid">
                <div class="pipe-tile" style="--i:0;--pc:#0f9e8a"><span class="pipe-n">01</span><strong>Input Kuesioner</strong><span>16 Variabel Kunci</span></div>
                <div class="pipe-tile" style="--i:1;--pc:#12b886"><span class="pipe-n">02</span><strong>Validasi Skema</strong><span>Zero-Noise Filter</span></div>
                <div class="pipe-tile" style="--i:2;--pc:#b7791f"><span class="pipe-n">03</span><strong>Vektorisasi</strong><span>Normalisasi Bobot</span></div>
                <div class="pipe-tile" style="--i:3;--pc:#5b5fe0"><span class="pipe-n">04</span><strong>Inferensi Model</strong><span>Ensemble Decision</span></div>
                <div class="pipe-tile last" style="--i:4;--pc:#14b8a6"><span class="pipe-n">05</span><strong>Klasifikasi Stres</strong><span>Solusi &amp; Koping</span></div>
            </div>
        </section>

        <div class="note">
            <strong>Perlu diketahui:</strong>
            Hasil sistem merupakan informasi pendukung dan bukan diagnosis
            atau pengganti konsultasi dengan tenaga profesional.
        </div>

    </div>

</main>

<footer>
    © {{ date('Y') }} MindStat. Informasi dan edukasi kesehatan mahasiswa.
</footer>

<script>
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
        const targets = document.querySelectorAll('.step, .pipeline, .note');
        targets.forEach(function (el, i) {
            el.classList.add('reveal');
            el.style.setProperty('--d', (Math.min(i, 3) * 0.08) + 's');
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

<!-- SCRIPT NAVBAR -->
<script>
    (function () {
        /* 0. MODE GELAP / TERANG */
        function applyTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            const btn = document.getElementById('themeToggle');
            if (btn) {
                const label = theme === 'dark' ? 'Ganti ke mode terang' : 'Ganti ke mode gelap';
                btn.setAttribute('aria-label', label);
                btn.setAttribute('title', label);
            }
        }

        function toggleTheme() {
            const current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            applyTheme(next);
            try { localStorage.setItem('mindstat-theme', next); } catch (e) {}
        }

        // Sinkronkan label tombol dengan tema awal
        document.addEventListener('DOMContentLoaded', function () {
            applyTheme(document.documentElement.getAttribute('data-theme') || 'light');
        });

        /* 0a. JAM, MENIT, DETIK & HARI DI NAVBAR */
        (function () {
            const dateEl = document.getElementById('clockDate');
            const hmEl = document.getElementById('clockHM');
            const sEl = document.getElementById('clockS');
            if (!dateEl) return;

            const hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const pad = function (n) { return String(n).padStart(2, '0'); };

            function tick() {
                const d = new Date(); // memakai zona waktu perangkat pengunjung
                dateEl.textContent = hari[d.getDay()] + ', ' + d.getDate() + ' ' + bulan[d.getMonth()] + ' ' + d.getFullYear();
                hmEl.textContent = pad(d.getHours()) + ':' + pad(d.getMinutes());
                sEl.textContent = pad(d.getSeconds());
            }
            tick();
            setInterval(tick, 1000);
        })();

        /* 0c. MENU HAMBURGER (HP/TABLET) */
        (function () {
            const toggle = document.getElementById('navToggle');
            const menu = document.getElementById('mobileMenu');
            if (!toggle || !menu) return;

            function setMenu(open) {
                menu.classList.toggle('open', open);
                toggle.classList.toggle('open', open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
            }

            toggle.addEventListener('click', function (e) {
                e.stopPropagation();
                setMenu(!menu.classList.contains('open'));
            });

            // Tutup menu setelah salah satu link diklik
            menu.querySelectorAll('a').forEach(function (a) {
                a.addEventListener('click', function () { setMenu(false); });
            });

            // Tutup saat klik di luar menu
            document.addEventListener('click', function (e) {
                if (!menu.contains(e.target) && !toggle.contains(e.target)) setMenu(false);
            });

            // Tutup dengan tombol Escape
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') setMenu(false);
            });

            // Tutup otomatis jika layar dilebarkan ke ukuran desktop
            window.addEventListener('resize', function () {
                if (window.innerWidth > 960) setMenu(false);
            });
        })();

        window.toggleTheme = toggleTheme;
    })();
</script>

</body>
</html>