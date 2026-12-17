
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa | TenangKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f4f7f9;
            color: #19313b;
        }

        .navbar {
            background: #0a4756;
            color: white;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand {
            font-size: 22px;
            font-weight: 800;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 27px;
            margin: 0 0 8px;
        }

        .muted {
            color: #71818a;
            font-size: 13px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            border: 1px solid #e5ecef;
            box-shadow: 0 5px 20px rgba(20, 55, 65, .04);
            margin-bottom: 22px;
        }

        .stat {
            font-size: 30px;
            color: #0f7180;
            font-weight: 800;
            margin-top: 10px;
        }

        .search {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
        }

        input {
            width: 100%;
            max-width: 360px;
            padding: 12px 14px;
            border: 1px solid #dce5e8;
            border-radius: 9px;
            font: inherit;
        }

        button, .btn {
            display: inline-block;
            border: 0;
            border-radius: 9px;
            padding: 12px 16px;
            background: #0f5c6e;
            color: white;
            text-decoration: none;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-light {
            background: #eaf2f4;
            color: #0a4756;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th, td {
            text-align: left;
            padding: 15px 12px;
            border-bottom: 1px solid #edf1f3;
            font-size: 13px;
        }

        th {
            color: #6b7e87;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .badge {
            background: #e5f7ef;
            color: #17734c;
            border-radius: 20px;
            padding: 6px 10px;
            font-size: 11px;
            font-weight: 700;
        }

        .pagination {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        .pagination a, .pagination span {
            padding: 8px 12px;
            border-radius: 7px;
            background: #edf3f5;
            color: #0a4756;
            text-decoration: none;
            font-size: 12px;
        }

        .pagination .active span {
            background: #0f5c6e;
            color: white;
        }

        @media (max-width: 600px) {
            .navbar a {
                margin-left: 0;
                margin-right: 12px;
            }

            .card {
                padding: 17px;
            }

            h1 {
                font-size: 22px;
            }

            .search {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="brand">🧠 TenangKu <span style="font-weight:400;font-size:12px">ADMIN</span></div>

    <div>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.mahasiswa.index') }}">Mahasiswa</a>
        <a href="{{ route('beranda') }}">Beranda</a>
    </div>
</nav>

<main class="container">

    <div class="heading">
        <div>
            <h1>Data Mahasiswa</h1>
            <div class="muted">Kelola dan lihat akun mahasiswa yang terdaftar di TenangKu.</div>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-light">
            ← Kembali ke Dashboard
        </a>
    </div>

    <section class="card">
        <div class="muted">Total mahasiswa terdaftar</div>
        <div class="stat">{{ number_format($totalMahasiswa) }}</div>
    </section>

    <section class="card">
        <form method="GET" action="{{ route('admin.mahasiswa.index') }}" class="search">
            <input
                type="text"
                name="cari"
                value="{{ $cari }}"
                placeholder="Cari nama atau email mahasiswa..."
            >

            <button type="submit">Cari</button>

            @if($cari)
                <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-light">
                    Reset
                </a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Mahasiswa</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Terdaftar</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($mahasiswa as $item)
                        <tr>
                            <td>{{ $mahasiswa->firstItem() + $loop->index }}</td>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->email }}</td>
                            <td><span class="badge">Mahasiswa</span></td>
                            <td>{{ $item->created_at?->format('d-m-Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:30px">
                                Tidak ada data mahasiswa yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $mahasiswa->links() }}
        </div>
    </section>

</main>

</body>
</html>
