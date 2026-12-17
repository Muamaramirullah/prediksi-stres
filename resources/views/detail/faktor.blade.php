<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Faktor | MindStat</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

        .body-deco.bs1 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='rgb(15,118,110)' fill-opacity='.34'%3E%3Cpath d='M100 38 Q108.68 91.32 162 100 Q108.68 108.68 100 162 Q91.32 108.68 38 100 Q91.32 91.32 100 38 Z'/%3E%3Cpath d='M38 24 Q41.36 44.64 62 48 Q41.36 51.36 38 72 Q34.64 51.36 14 48 Q34.64 44.64 38 24 Z'/%3E%3Cpath d='M162 20 Q164.52 35.48 180 38 Q164.52 40.52 162 56 Q159.48 40.52 144 38 Q159.48 35.48 162 20 Z'/%3E%3Cpath d='M156 134 Q159.92 158.08 184 162 Q159.92 165.92 156 190 Q152.08 165.92 128 162 Q152.08 158.08 156 134 Z'/%3E%3Cpath d='M44 137 Q46.1 149.9 59 152 Q46.1 154.1 44 167 Q41.9 154.1 29 152 Q41.9 149.9 44 137 Z'/%3E%3C/g%3E%3Ccircle cx='100' cy='100' r='88' fill='none' stroke='rgb(15,118,110)' stroke-opacity='.22' stroke-width='2' stroke-dasharray='2 8' stroke-linecap='round'/%3E%3C/svg%3E"); width: 320px; height: 320px; left: -190px; top: 6%; transform: rotate(-12deg); }
        .body-deco.bs2 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg stroke='rgb(15,118,110)' stroke-opacity='.38' stroke-width='2.5' stroke-linecap='round'%3E%3Cline x1='40' y1='50' x2='100' y2='28'/%3E%3Cline x1='100' y1='28' x2='160' y2='68'/%3E%3Cline x1='40' y1='50' x2='70' y2='112'/%3E%3Cline x1='100' y1='28' x2='70' y2='112'/%3E%3Cline x1='100' y1='28' x2='132' y2='122'/%3E%3Cline x1='160' y1='68' x2='132' y2='122'/%3E%3Cline x1='70' y1='112' x2='132' y2='122'/%3E%3Cline x1='70' y1='112' x2='28' y2='164'/%3E%3Cline x1='70' y1='112' x2='110' y2='170'/%3E%3Cline x1='132' y1='122' x2='110' y2='170'/%3E%3Cline x1='132' y1='122' x2='172' y2='150'/%3E%3Cline x1='160' y1='68' x2='172' y2='150'/%3E%3Cline x1='110' y1='170' x2='172' y2='150'/%3E%3Cline x1='28' y1='164' x2='110' y2='170'/%3E%3C/g%3E%3Cg fill='rgb(15,118,110)' fill-opacity='.42'%3E%3Ccircle cx='40' cy='50' r='9'/%3E%3Ccircle cx='100' cy='28' r='11'/%3E%3Ccircle cx='160' cy='68' r='8'/%3E%3Ccircle cx='70' cy='112' r='12'/%3E%3Ccircle cx='132' cy='122' r='9'/%3E%3Ccircle cx='28' cy='164' r='8'/%3E%3Ccircle cx='110' cy='170' r='10'/%3E%3Ccircle cx='172' cy='150' r='9'/%3E%3C/g%3E%3C/svg%3E"); width: 340px; height: 340px; right: -200px; top: 30%; transform: rotate(10deg); }
        .body-deco.bs3 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(15,118,110)' stroke-opacity='.38' stroke-width='5' stroke-linecap='round'%3E%3Cpath d='M10 44 C40 18 60 70 100 44 S160 18 190 44'/%3E%3Cpath d='M10 84 C40 58 60 110 100 84 S160 58 190 84'/%3E%3Cpath d='M10 124 C40 98 60 150 100 124 S160 98 190 124'/%3E%3Cpath d='M10 164 C40 138 60 190 100 164 S160 138 190 164'/%3E%3C/g%3E%3C/svg%3E"); width: 300px; height: 300px; left: -180px; top: 58%; transform: rotate(-8deg); }
        .body-deco.bs4 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='rgb(15,118,110)' fill-opacity='.34'%3E%3Cpath d='M100 38 Q108.68 91.32 162 100 Q108.68 108.68 100 162 Q91.32 108.68 38 100 Q91.32 91.32 100 38 Z'/%3E%3Cpath d='M38 24 Q41.36 44.64 62 48 Q41.36 51.36 38 72 Q34.64 51.36 14 48 Q34.64 44.64 38 24 Z'/%3E%3Cpath d='M162 20 Q164.52 35.48 180 38 Q164.52 40.52 162 56 Q159.48 40.52 144 38 Q159.48 35.48 162 20 Z'/%3E%3Cpath d='M156 134 Q159.92 158.08 184 162 Q159.92 165.92 156 190 Q152.08 165.92 128 162 Q152.08 158.08 156 134 Z'/%3E%3Cpath d='M44 137 Q46.1 149.9 59 152 Q46.1 154.1 44 167 Q41.9 154.1 29 152 Q41.9 149.9 44 137 Z'/%3E%3C/g%3E%3Ccircle cx='100' cy='100' r='88' fill='none' stroke='rgb(15,118,110)' stroke-opacity='.22' stroke-width='2' stroke-dasharray='2 8' stroke-linecap='round'/%3E%3C/svg%3E"); width: 280px; height: 280px; right: -170px; top: 82%; transform: scaleX(-1) rotate(14deg); }

        :root[data-theme="dark"] .body-deco { opacity: 0.6; }
        :root[data-theme="dark"] .body-deco.bs1 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='rgb(143,224,238)' fill-opacity='.34'%3E%3Cpath d='M100 38 Q108.68 91.32 162 100 Q108.68 108.68 100 162 Q91.32 108.68 38 100 Q91.32 91.32 100 38 Z'/%3E%3Cpath d='M38 24 Q41.36 44.64 62 48 Q41.36 51.36 38 72 Q34.64 51.36 14 48 Q34.64 44.64 38 24 Z'/%3E%3Cpath d='M162 20 Q164.52 35.48 180 38 Q164.52 40.52 162 56 Q159.48 40.52 144 38 Q159.48 35.48 162 20 Z'/%3E%3Cpath d='M156 134 Q159.92 158.08 184 162 Q159.92 165.92 156 190 Q152.08 165.92 128 162 Q152.08 158.08 156 134 Z'/%3E%3Cpath d='M44 137 Q46.1 149.9 59 152 Q46.1 154.1 44 167 Q41.9 154.1 29 152 Q41.9 149.9 44 137 Z'/%3E%3C/g%3E%3Ccircle cx='100' cy='100' r='88' fill='none' stroke='rgb(143,224,238)' stroke-opacity='.22' stroke-width='2' stroke-dasharray='2 8' stroke-linecap='round'/%3E%3C/svg%3E"); }
        :root[data-theme="dark"] .body-deco.bs2 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg stroke='rgb(143,224,238)' stroke-opacity='.38' stroke-width='2.5' stroke-linecap='round'%3E%3Cline x1='40' y1='50' x2='100' y2='28'/%3E%3Cline x1='100' y1='28' x2='160' y2='68'/%3E%3Cline x1='40' y1='50' x2='70' y2='112'/%3E%3Cline x1='100' y1='28' x2='70' y2='112'/%3E%3Cline x1='100' y1='28' x2='132' y2='122'/%3E%3Cline x1='160' y1='68' x2='132' y2='122'/%3E%3Cline x1='70' y1='112' x2='132' y2='122'/%3E%3Cline x1='70' y1='112' x2='28' y2='164'/%3E%3Cline x1='70' y1='112' x2='110' y2='170'/%3E%3Cline x1='132' y1='122' x2='110' y2='170'/%3E%3Cline x1='132' y1='122' x2='172' y2='150'/%3E%3Cline x1='160' y1='68' x2='172' y2='150'/%3E%3Cline x1='110' y1='170' x2='172' y2='150'/%3E%3Cline x1='28' y1='164' x2='110' y2='170'/%3E%3C/g%3E%3Cg fill='rgb(143,224,238)' fill-opacity='.42'%3E%3Ccircle cx='40' cy='50' r='9'/%3E%3Ccircle cx='100' cy='28' r='11'/%3E%3Ccircle cx='160' cy='68' r='8'/%3E%3Ccircle cx='70' cy='112' r='12'/%3E%3Ccircle cx='132' cy='122' r='9'/%3E%3Ccircle cx='28' cy='164' r='8'/%3E%3Ccircle cx='110' cy='170' r='10'/%3E%3Ccircle cx='172' cy='150' r='9'/%3E%3C/g%3E%3C/svg%3E"); }
        :root[data-theme="dark"] .body-deco.bs3 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='none' stroke='rgb(143,224,238)' stroke-opacity='.38' stroke-width='5' stroke-linecap='round'%3E%3Cpath d='M10 44 C40 18 60 70 100 44 S160 18 190 44'/%3E%3Cpath d='M10 84 C40 58 60 110 100 84 S160 58 190 84'/%3E%3Cpath d='M10 124 C40 98 60 150 100 124 S160 98 190 124'/%3E%3Cpath d='M10 164 C40 138 60 190 100 164 S160 138 190 164'/%3E%3C/g%3E%3C/svg%3E"); }
        :root[data-theme="dark"] .body-deco.bs4 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cg fill='rgb(143,224,238)' fill-opacity='.34'%3E%3Cpath d='M100 38 Q108.68 91.32 162 100 Q108.68 108.68 100 162 Q91.32 108.68 38 100 Q91.32 91.32 100 38 Z'/%3E%3Cpath d='M38 24 Q41.36 44.64 62 48 Q41.36 51.36 38 72 Q34.64 51.36 14 48 Q34.64 44.64 38 24 Z'/%3E%3Cpath d='M162 20 Q164.52 35.48 180 38 Q164.52 40.52 162 56 Q159.48 40.52 144 38 Q159.48 35.48 162 20 Z'/%3E%3Cpath d='M156 134 Q159.92 158.08 184 162 Q159.92 165.92 156 190 Q152.08 165.92 128 162 Q152.08 158.08 156 134 Z'/%3E%3Cpath d='M44 137 Q46.1 149.9 59 152 Q46.1 154.1 44 167 Q41.9 154.1 29 152 Q41.9 149.9 44 137 Z'/%3E%3C/g%3E%3Ccircle cx='100' cy='100' r='88' fill='none' stroke='rgb(143,224,238)' stroke-opacity='.22' stroke-width='2' stroke-dasharray='2 8' stroke-linecap='round'/%3E%3C/svg%3E"); }

        @media(max-width:1000px) {
            .body-deco.bs1 { left: -110px; width: 220px; height: 220px; }
            .body-deco.bs2 { right: -120px; width: 240px; height: 240px; }
            .body-deco.bs3 { left: -110px; width: 210px; height: 210px; }
            .body-deco.bs4 { right: -100px; width: 200px; height: 200px; }
        }

        /* Filter kategori */
        .filter-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 26px;
            padding-bottom: 4px;
            overflow-x: auto;
            scrollbar-width: none;
            -webkit-mask-image: linear-gradient(90deg, #000 0, #000 92%, transparent 100%);
            mask-image: linear-gradient(90deg, #000 0, #000 92%, transparent 100%);
        }

        .filter-row::-webkit-scrollbar { display: none; }

        .filter-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
            padding: 9px 18px;
            border: none;
            border-radius: 999px;
            background: rgba(226, 234, 233, 0.85);
            color: var(--text);
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: background .25s ease, transform .25s ease, color .25s ease;
        }

        .filter-chip svg { width: 15px; height: 15px; }

        .filter-chip:hover { transform: translateY(-2px); background: rgba(210, 226, 224, 0.95); }

        .filter-chip.active {
            background: transparent;
            font-weight: 800;
            color: var(--title);
        }

        :root[data-theme="dark"] .filter-chip { background: rgba(255, 255, 255, 0.08); }
        :root[data-theme="dark"] .filter-chip:hover { background: rgba(255, 255, 255, 0.14); }

        /* Kartu faktor 01 - 06 */
        .faktor-card {
            display: flex;
            flex-direction: column;
            padding: 22px 20px 20px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(255, 255, 255, 0.95);
            box-shadow: 0 14px 40px rgba(15, 92, 110, 0.10);
            transition: transform .4s ease, box-shadow .4s ease, background .4s ease;
        }

        .faktor-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 24px 50px rgba(15, 92, 110, 0.16);
        }

        :root[data-theme="dark"] .faktor-card {
            background: rgba(16, 33, 40, 0.94);
            border-color: var(--border);
            box-shadow: none;
        }

        .fc-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .fc-no {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #1f2d36;
        }

        :root[data-theme="dark"] .fc-no { color: #ffffff; }

        .fc-ic { color: #4b5560; display: grid; place-items: center; }
        .fc-ic svg { width: 17px; height: 17px; }
        :root[data-theme="dark"] .fc-ic { color: var(--muted); }

        .fc-photo {
            height: 124px;
            margin-bottom: 16px;
            border-radius: 14px;
            overflow: hidden;
            background: linear-gradient(135deg, #cfe3e0, #e8efe9);
        }

        .fc-photo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }

        .faktor-card:hover .fc-photo img { transform: scale(1.06); }

        .faktor-card h3 {
            margin: 0 0 6px;
            font-size: 14px;
            font-weight: 800;
            color: #1f2d36;
        }

        :root[data-theme="dark"] .faktor-card h3 { color: #ffffff; }

        .faktor-card .fc-desc {
            margin: 0 0 18px;
            font-size: 14px;
            font-weight: 500;
            line-height: 1.65;
            color: #4b5560;
        }

        :root[data-theme="dark"] .faktor-card .fc-desc { color: #b4c4c9; }

        .fc-key {
            margin-top: auto;
            padding: 14px 14px 12px;
            border-radius: 16px;
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.7);
            text-align: center;
        }

        :root[data-theme="dark"] .fc-key { background: rgba(255, 255, 255, 0.03); }

        .fc-key-title {
            margin-bottom: 10px;
            text-align: left;
            font-size: 12.5px;
            font-weight: 800;
            letter-spacing: 0.2px;
            text-transform: uppercase;
            color: #1f2d36;
        }

        :root[data-theme="dark"] .fc-key-title { color: #e6f1f4; }

        .fc-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 14px;
            text-align: left;
        }

        .fc-tag {
            padding: 4px 10px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: #ffffff;
            font-size: 10.5px;
            font-weight: 600;
            color: #2f3b45;
        }

        :root[data-theme="dark"] .fc-tag { background: rgba(255, 255, 255, 0.06); color: #d3e1e5; }

        .fc-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 800;
            color: #1f2d36;
            transition: gap .25s ease, color .25s ease;
        }

        .fc-link:hover { gap: 10px; color: var(--primary); }
        .fc-link svg { width: 13px; height: 13px; }
        :root[data-theme="dark"] .fc-link { color: var(--secondary); }

        .grid {
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 20px;
        }

        .item {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 18px;
            padding: 24px;
            box-shadow: var(--card-shadow);
            transition: background .4s ease, border-color .4s ease;
        }

        .number {
            color: var(--accent);
            font-size: 13px;
            font-weight: 800;
        }

        .item h3 {
            margin: 12px 0 8px;
            font-size: 18px;
            color: var(--text);
        }

        .item p {
            color: var(--muted);
            font-size: 13px;
        }

        .note {
            margin-top: 30px;
            padding: 22px;
            border-radius: 15px;
            background: var(--note-bg);
            border: 1px solid var(--note-border);
            color: var(--note-text);
            transition: background .4s ease, color .4s ease, border-color .4s ease;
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
            .grid {
                grid-template-columns: repeat(2,1fr);
            }

            .hero-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width:600px) {
            .grid {
                grid-template-columns: 1fr;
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

        /* Filter */
        .filter-row { animation: riseIn .8s cubic-bezier(.2,.7,.2,1) 1.1s both; }
        .filter-chip { position: relative; }
        .filter-chip:active { transform: scale(.95); }
        .filter-chip.active::after {
            content: '';
            position: absolute;
            left: 18px;
            right: 18px;
            bottom: 3px;
            height: 2px;
            border-radius: 2px;
            background: linear-gradient(90deg, #0f766e, #7de8d8);
            transform-origin: left;
            animation: underlineIn .45s ease both;
        }
        @keyframes underlineIn { from { transform: scaleX(0); } to { transform: scaleX(1); } }

        /* Kartu: muncul saat di-scroll (diatur lewat JS) */
        .js .reveal:not(.in) { opacity: 0; }
        .reveal.in { animation: riseIn .8s cubic-bezier(.2,.7,.2,1) var(--d, 0s) backwards; }

        /* Efek hover kartu */
        .faktor-card { position: relative; overflow: hidden; }
        .faktor-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: -80%;
            width: 50%;
            height: 100%;
            pointer-events: none;
            background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .55), transparent);
            transform: skewX(-18deg);
        }
        .faktor-card:hover::after { left: 140%; transition: left .9s ease; }
        .fc-ic { transition: transform .5s cubic-bezier(.3,1.6,.5,1); }
        .faktor-card:hover .fc-ic { transform: rotate(-14deg) scale(1.25); color: var(--primary); }
        .fc-tag { transition: transform .25s ease, background .25s ease, border-color .25s ease; }
        .fc-tag:hover { transform: translateY(-2px); border-color: var(--primary); }
        .fc-link svg { transition: transform .3s ease; }
        .fc-link:hover svg { transform: translateX(4px); }

        .note { animation: none; }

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
                <a href="{{ route('detail.faktor') }}" data-section="faktor" class="active" aria-current="page">Faktor</a>
                <a href="{{ route('detail.cara-kerja') }}" data-section="cara-kerja">Cara Kerja</a>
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
                <li><a href="{{ route('detail.faktor') }}" data-section="faktor" class="active" aria-current="page">Faktor</a></li>
                <li><a href="{{ route('detail.cara-kerja') }}" data-section="cara-kerja">Cara Kerja</a></li>
                <li><a href="{{ route('detail.dataset') }}" data-section="dataset">Dataset</a></li>
                <li><a href="{{ route('detail.artikel') }}" data-section="artikel">Artikel</a></li>
                <li><a href="{{ route('detail.testimoni') }}" data-section="testimoni">Testimoni</a></li>
                <li><a href="{{ route('detail.faq') }}" data-section="faq">FAQ</a></li>
            </ul>
        </div>
    </nav>

<div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

<!-- KONTEN FAKTOR -->
<main class="content-container">

    <!-- HERO FOTO + HIASAN DI BELAKANGNYA -->
    <div class="hero-wrap">
        <span class="hero-deco blob" aria-hidden="true"></span>
        <span class="hero-deco ripple" aria-hidden="true"></span>
        <span class="hero-deco leaf dl1" aria-hidden="true"></span>
        <span class="hero-deco leaf dl2" aria-hidden="true"></span>

        <section class="faktor-hero">
            <!-- Ganti foto di public/images/faktor-hero.jpg -->
            <img class="faktor-hero-bg" src="{{ asset('images/faktor-hero.jpg') }}"
                onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'"
                alt="Sekelompok mahasiswa tertawa bersama di kampus" draggable="false">

            <span class="hero-badge">Memahami Stres Mahasiswa &bull; 12 Variabel Holistik AI</span>

            <div class="hero-main">
                <h1>12 Faktor yang Dapat <em>Mempengaruhi Tingkat Stres</em></h1>
                <p class="hero-desc">
                    Kenali faktor akademik dan personal yang memicu stres mahasiswa
                    untuk analisis AI yang lebih akurat.
                </p>
            </div>

            <div class="hero-stats">
                <div class="stat-tile st-mint"><strong data-count="12">12</strong><span>Variabel Utama</span></div>
                <div class="stat-tile st-gold"><strong data-count="94.8" data-dec="1" data-suf="%">94.8%</strong><span>Akurasi Prediksi AI</span></div>
                <div class="stat-tile st-coral"><strong data-count="3" data-suf=" Menit">3 Menit</strong><span>Waktu Asesmen</span></div>
                <div class="stat-tile st-cyan"><strong data-count="100" data-suf="%">100%</strong><span>Privasi Terenkripsi</span></div>
            </div>
        </section>
    </div>

    <div class="faktor-body">

        <!-- HIASAN LATAR -->
        <span class="body-deco bs1" aria-hidden="true"></span>
        <span class="body-deco bs2" aria-hidden="true"></span>
        <span class="body-deco bs3" aria-hidden="true"></span>
        <span class="body-deco bs4" aria-hidden="true"></span>

        <!-- FILTER KATEGORI -->
        <div class="filter-row" id="filterRow" role="tablist" aria-label="Filter kategori faktor">
            <button type="button" class="filter-chip active" data-filter="all">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Semua Faktor (12)
            </button>
            <button type="button" class="filter-chip" data-filter="akademik">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg>
                Akademik &amp; Karir
            </button>
            <button type="button" class="filter-chip" data-filter="kesehatan">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>
                Kesehatan &amp; Fisik
            </button>
            <button type="button" class="filter-chip" data-filter="psikologis">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 15s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
                Psikologis &amp; Emosi
            </button>
            <button type="button" class="filter-chip" data-filter="lingkungan">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Lingkungan &amp; Sosial
            </button>
        </div>

        <section class="grid" id="faktorGrid">
            @php
            /*
             | Faktor 01 - 12: kartu lengkap (foto, indikator kunci, tautan).
             | Foto: public/images/faktor-01.jpg ... faktor-12.jpg
             */
            $utama = [
                ['01', 'Kualitas Tidur',
                 'Pola dan kualitas tidur berkaitan langsung dengan daya konsentrasi, stabilitas energi, dan ketahanan emosional saat menghadapi beban harian.',
                 ['Durasi tidur', 'Fase insomnia', 'Kualitas REM'], 'kesehatan', 'moon',
                 'https://images.unsplash.com/photo-1541781774459-bb2af2f05b55?auto=format&fit=crop&w=700&q=75'],
                ['02', 'Beban Akademik',
                 'Jumlah tugas kuliah, materi ujian yang padat, praktikum berturut-turut, serta target IPK tinggi yang memicu kelelahan kognitif.',
                 ['Deadline tugas', 'Beban SKS', 'Ekspektasi IPK'], 'akademik', 'book',
                 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=700&q=75'],
                ['03', 'Karier dan Finansial',
                 'Kekhawatiran biaya semester, pengelolaan uang saku bulanan, persiapan magang kompetitif, dan bayangan masa depan pascakampus.',
                 ['Kecemasan UKT', 'Magang/Kerja', 'Tabungan darurat'], 'akademik', 'cash',
                 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=700&q=75'],
                ['04', 'Kesehatan Fisik',
                 'Kebugaran tubuh, keluhan psikosomatis seperti migrain, asam lambung kambuh, dan kelelahan kronis yang membatasi mobilitas.',
                 ['Lelah kronis', 'Migrain berulang', 'Asam lambung'], 'kesehatan', 'pulse',
                 'https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?auto=format&fit=crop&w=700&q=75'],
                ['05', 'Lingkungan Tinggal',
                 'Kenyamanan kamar kos atau asrama, sirkulasi udara, pencahayaan alami, kebisingan sekitar, serta fasilitas pendukung studi mandiri.',
                 ['Kebisingan kos', 'Sirkulasi udara', 'Akses fasilitas'], 'lingkungan', 'home',
                 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=700&q=75'],
                ['06', 'Dukungan Sosial',
                 'Kehadiran lingkaran teman kampus yang suportif, relasi keluarga harmonis, keterbukaan pasangan, dan rasa diterima apa adanya.',
                 ['Teman curhat', 'Hubungan keluarga', 'Rasa aman sosial'], 'lingkungan', 'users',
                 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=700&q=75'],
                ['07', 'Manajemen Waktu',
                 'Keterampilan menata prioritas antara kuliah, praktikum lab, rapat organisasi BEM/Himpunan, serta jeda istirahat yang berkualitas.',
                 ['Prokrastinasi', 'Jadwal tabrakan', 'Waktu luang'], 'akademik', 'clock',
                 'https://images.unsplash.com/photo-1506784365847-bbad939e9335?auto=format&fit=crop&w=700&q=75'],
                ['08', 'Dampak Digital & Medsos',
                 'Kecenderungan membandingkan pencapaian di medsos (social comparison), sindrom FOMO, dan durasi screen-time berlebih menjelang tidur.',
                 ['Screen-time >6 jam', 'FOMO feed', 'Notifikasi malam'], 'psikologis', 'phone',
                 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?auto=format&fit=crop&w=700&q=75'],
                ['09', 'Regulasi Emosi',
                 'Kemampuan menenangkan diri dari overthinking, meredakan kepanikan spontan, serta mengenali pemicu ledakan emosi negatif.',
                 ['Overthinking', 'Mood swing', 'Respon panik'], 'psikologis', 'calm',
                 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=700&q=75'],
                ['10', 'Pola Makan & Nutrisi',
                 'Keteraturan jadwal makan, konsumsi cairan harian, serta asupan nutrisi mikronutrien yang memengaruhi kestabilan glukosa otak.',
                 ['Jadwal teratur', 'Asupan hidrasi', 'Fast food intake'], 'kesehatan', 'food',
                 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=700&q=75'],
                ['11', 'Rekreasi & Minat',
                 'Alokasi waktu santai untuk hobi seni, musik, olahraga rekreasi, jalan santai di ruang hijau, serta eksplorasi passion non-akademik.',
                 ['Waktu hobi bebas', 'Aktivitas rekreasi', 'Eksplorasi kreatif'], 'psikologis', 'palette',
                 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=700&q=75'],
                ['12', 'Penerimaan Diri & Makna',
                 'Rasa bangga terhadap perjuangan pribadi, pengampunan atas kegagalan masa lalu, dan kejelasan tujuan hidup yang memberi makna.',
                 ['Self-compassion', 'Apresiasi diri', 'Tujuan hidup'], 'psikologis', 'growth',
                 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=700&q=75'],
            ];

            $icons = [
                'moon' => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
                'book' => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
                'cash' => '<rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/>',
                'pulse' => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
                'home' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
                'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
                'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
                'phone' => '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
                'calm' => '<circle cx="12" cy="5" r="2"/><path d="M5 12c3 1 5 1 7 1s4 0 7-1M8 21l4-8 4 8"/>',
                'food' => '<path d="M7 3v8M4 3v5a3 3 0 0 0 6 0V3M7 11v10M17 21V3c-2 1-3 4-3 8h3"/>',
                'palette' => '<path d="M12 3a9 9 0 1 0 0 18 2 2 0 0 0 2-2c0-1.2-1-1.6-1-2.6s.8-1.4 2-1.4h2a4 4 0 0 0 4-4c0-4.4-4-8-9-8Z"/><circle cx="7.5" cy="11" r="1"/><circle cx="10.5" cy="7" r="1"/><circle cx="15.5" cy="7.5" r="1"/>',
                'growth' => '<rect x="3" y="14" width="5" height="7" rx="1"/><rect x="9.5" y="9" width="5" height="12" rx="1"/><rect x="16" y="3" width="5" height="18" rx="1"/>',
            ];
            @endphp

            @foreach($utama as $f)
                <article class="faktor-card" data-cat="{{ $f[4] }}">
                    <div class="fc-head">
                        <span class="fc-no">FAKTOR {{ $f[0] }}</span>
                        <span class="fc-ic" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$f[5]] !!}</svg>
                        </span>
                    </div>

                    <div class="fc-photo">
                        <img src="{{ asset('images/faktor-' . $f[0] . '.jpg') }}"
                            onerror="this.onerror=null;this.src='{{ $f[6] }}'"
                            alt="Ilustrasi {{ $f[1] }}" loading="lazy" draggable="false">
                    </div>

                    <h3>{{ $f[1] }}</h3>
                    <p class="fc-desc">{{ $f[2] }}</p>

                    <div class="fc-key">
                        <div class="fc-key-title">Indikator Kunci AI:</div>
                        <div class="fc-tags">
                            @foreach($f[3] as $tag)
                                <span class="fc-tag">{{ $tag }}</span>
                            @endforeach
                        </div>
                        <a href="{{ route('detail.cara-kerja') }}" class="fc-link">
                            Pelajari Analisis AI
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </section>

        <div class="note">
            <strong>Informasi penting:</strong>
            Faktor-faktor di atas merupakan penjelasan umum. Pastikan indikator
            dan nama variabel yang digunakan dalam model machine learning
            disesuaikan dengan dataset serta fitur model yang sebenarnya.
        </div>

    </div>

</main>

<footer>
    © {{ date('Y') }} MindStat. Informasi dan edukasi kesehatan mahasiswa.
</footer>

<script>
    // FILTER KATEGORI FAKTOR
    (function () {
        const chips = document.querySelectorAll('.filter-chip');
        const cards = document.querySelectorAll('#faktorGrid [data-cat]');

        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                const f = chip.getAttribute('data-filter');

                chips.forEach(function (c) { c.classList.toggle('active', c === chip); });

                cards.forEach(function (card) {
                    const show = f === 'all' || card.getAttribute('data-cat') === f;
                    card.style.display = show ? '' : 'none';
                });
            });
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
        const targets = document.querySelectorAll('#faktorGrid .faktor-card, .note');
        targets.forEach(function (el, i) {
            el.classList.add('reveal');
            el.style.setProperty('--d', ((i % 3) * 0.12) + 's');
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