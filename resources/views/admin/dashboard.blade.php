
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | TenangKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0f5c6e;
            --primary-dark: #0a4756;
            --bg: #f4f7fa;
            --text: #182d3b;
            --muted: #718096;
            --border: #e5ebf0;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            background: var(--bg);
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 250px;
            padding: 28px 18px;
            background: var(--primary-dark);
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            padding: 0 12px 30px;
            font-size: 23px;
            font-weight: 800;
        }

        .brand span { color: #9fe3d6; }

        .menu-label {
            padding: 0 12px;
            margin: 8px 0 12px;
            color: #a9c7ce;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .nav-link {
            display: flex;
            gap: 12px;
            align-items: center;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 10px;
            color: #d6e6e9;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-link.active,
        .nav-link:hover {
            color: white;
            background: #176577;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #376572;
            padding-top: 18px;
        }

        .sidebar-bottom form { margin: 0; }

        .logout {
            width: 100%;
            padding: 12px;
            border: 0;
            border-radius: 9px;
            background: #ffffff14;
            color: white;
            font: inherit;
            font-size: 13px;
            text-align: left;
            cursor: pointer;
        }

        .logout:hover { background: #ffffff25; }

        .main {
            margin-left: 250px;
            padding: 30px 36px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 32px;
        }

        .eyebrow {
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        h1 {
            margin: 8px 0;
            font-size: 28px;
            letter-spacing: -1px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
        }

        .avatar {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: white;
            background: var(--primary);
            font-weight: 800;
        }

        .profile-name { font-size: 12px; font-weight: 800; }
        .profile-role { margin-top: 4px; color: var(--muted); font-size: 11px; }

        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 28px;
            border-radius: 18px;
            color: white;
            background: linear-gradient(115deg, #0a4756, #11778a);
            margin-bottom: 24px;
        }

        .welcome h2 { margin: 0 0 10px; font-size: 21px; }
        .welcome p { margin: 0; color: #d4e9ed; font-size: 12px; line-height: 1.8; }

        .welcome-icon {
            display: grid;
            place-items: center;
            width: 70px;
            height: 70px;
            flex-shrink: 0;
            border-radius: 20px;
            background: #ffffff18;
            font-size: 32px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 30px 0 16px;
        }

        .section-heading h2 { margin: 0; font-size: 16px; }
        .section-heading span { color: var(--muted); font-size: 11px; }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            padding: 22px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-label { color: var(--muted); font-size: 12px; font-weight: 600; }
        .stat-icon {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #e7f3f5;
            font-size: 19px;
        }

        .stat-number {
            margin-top: 17px;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .stat-note { margin-top: 7px; color: var(--muted); font-size: 11px; }

        .content-card {
            padding: 22px;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: white;
        }

        .quick-links {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .quick-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px;
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--text);
            text-decoration: none;
        }

        .quick-link:hover { border-color: var(--primary); background: #f7fbfc; }

        .quick-icon {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #e7f3f5;
            font-size: 19px;
        }

        .quick-title { font-size: 12px; font-weight: 800; }
        .quick-desc { margin-top: 5px; color: var(--muted); font-size: 11px; line-height: 1.6; }

        .footer {
            padding: 28px 0 8px;
            color: var(--muted);
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 1000px) {
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .main { padding: 24px; }
        }

        @media (max-width: 700px) {
            .sidebar {
                position: static;
                width: 100%;
                padding: 18px;
            }

            .brand { padding-bottom: 15px; }
            .sidebar-bottom { margin-top: 15px; }
            .main { margin-left: 0; padding: 20px 15px; }
            .topbar { align-items: flex-start; flex-direction: column; }
            .welcome { padding: 22px; }
            .welcome-icon { display: none; }
            .stats, .quick-links { grid-template-columns: 1fr; }
            h1 { font-size: 23px; }
        }
    </style>
</head>

<body>
    <aside class="sidebar">
        <div class="brand">🧠 Tenang<span>Ku</span></div>

        <div class="menu-label">MENU ADMIN</div>

        <a href="{{ route('admin.dashboard') }}" class="nav-link active">
            <span>▦</span> Dashboard Admin
        </a>

        <a href="{{ route('beranda') }}" class="nav-link">
            <span>⌂</span> Halaman Website
        </a>

        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout">↪ &nbsp; Keluar dari akun</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <div class="eyebrow">Administrator Panel</div>
                <h1>Dashboard Admin</h1>
                <div class="subtitle">
                    Pantau aktivitas sistem prediksi tingkat stres mahasiswa.
                </div>
            </div>

            <div class="admin-profile">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="profile-name">{{ auth()->user()->name }}</div>
                    <div class="profile-role">Administrator</div>
                </div>
            </div>
        </header>

        <section class="welcome">
            <div>
                <h2>Selamat datang, {{ auth()->user()->name }} 👋</h2>
                <p>
                    Kelola dan pantau penggunaan TenangKu melalui halaman
                    administrator. Data ringkasan di bawah diperbarui dari database.
                </p>
            </div>
            <div class="welcome-icon">📊</div>
        </section>

        <div class="section-heading">
            <h2>Ringkasan Sistem</h2>
            <span>Data saat ini</span>
        </div>

        <section class="stats">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Total Mahasiswa</div>
                    <div class="stat-icon">🎓</div>
                </div>
                <div class="stat-number">{{ number_format($totalMahasiswa ?? 0) }}</div>
                <div class="stat-note">Akun dengan role mahasiswa</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Total Prediksi</div>
                    <div class="stat-icon">📈</div>
                </div>
                <div class="stat-number">{{ number_format($totalPrediksi ?? 0) }}</div>
                <div class="stat-note">Seluruh catatan prediksi tersimpan</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Prediksi Tercatat</div>
                    <div class="stat-icon">🧠</div>
                </div>
                <div class="stat-number">{{ number_format($prediksiSelesai ?? 0) }}</div>
                <div class="stat-note">Prediksi yang memiliki hasil</div>
            </div>
        </section>

        <div class="section-heading">
            <h2>Akses Cepat</h2>
            <span>Navigasi administrator</span>
        </div>

        <section class="content-card">
            <div class="quick-links">
                <a href="{{ route('admin.dashboard') }}" class="quick-link">
                    <div class="quick-icon">📊</div>
                    <div>
                        <div class="quick-title">Dashboard Admin</div>
                        <div class="quick-desc">Lihat ringkasan sistem.</div>
                    </div>
                </a>

                <a href="{{ route('beranda') }}" class="quick-link">
                    <div class="quick-icon">🌐</div>
                    <div>
                        <div class="quick-title">Halaman Publik</div>
                        <div class="quick-desc">Buka halaman utama TenangKu.</div>
                    </div>
                </a>
            </div>
        </section>

        <footer class="footer">
            TenangKu · Sistem Prediksi Tingkat Stres Mahasiswa
        </footer>
    </main>
</body>
</html>
