
<div class="content-header">
    <div>
        <h2>Pengaturan Sistem</h2>
        <p>Kelola informasi dan konfigurasi aplikasi MindStat.</p>
    </div>
</div>

<style>
    .pengaturan-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
    }

    .pengaturan-card {
        background: #fff;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }

    .pengaturan-card h3 {
        font-size: 17px;
        margin-bottom: 7px;
        color: #173b45;
    }

    .pengaturan-card .deskripsi {
        color: #7b8b90;
        font-size: 13px;
        margin-bottom: 22px;
    }

    .pengaturan-form-group {
        margin-bottom: 17px;
    }

    .pengaturan-form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
        color: #344f56;
    }

    .pengaturan-form-group input,
    .pengaturan-form-group textarea,
    .pengaturan-form-group select {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #dce5e7;
        border-radius: 8px;
        font-size: 13px;
        outline: none;
        background: #fff;
    }

    .pengaturan-form-group input:focus,
    .pengaturan-form-group textarea:focus,
    .pengaturan-form-group select:focus {
        border-color: #0f7180;
    }

    .pengaturan-info {
        display: flex;
        justify-content: space-between;
        padding: 13px 0;
        border-bottom: 1px solid #edf1f2;
        font-size: 13px;
    }

    .pengaturan-info:last-child {
        border-bottom: none;
    }

    .pengaturan-info span:first-child {
        color: #718187;
    }

    .pengaturan-info span:last-child {
        font-weight: 600;
        color: #24434b;
    }

    .pengaturan-btn {
        background: #0f7180;
        color: white;
        border: none;
        padding: 11px 19px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 13px;
    }

    .pengaturan-btn:hover {
        background: #0b5864;
    }

    @media(max-width: 850px) {
        .pengaturan-wrapper {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="pengaturan-wrapper">

    {{-- IDENTITAS APLIKASI --}}
    <div class="pengaturan-card">
        <h3><i class="fa-solid fa-building"></i> Identitas Aplikasi</h3>
        <p class="deskripsi">Informasi dasar aplikasi MindStat.</p>

        <form action="#" method="POST">
            @csrf

            <div class="pengaturan-form-group">
                <label>Nama Aplikasi</label>
                <input type="text" value="MindStat" readonly>
            </div>

            <div class="pengaturan-form-group">
                <label>Deskripsi Aplikasi</label>
                <textarea rows="3" readonly>Sistem Prediksi Tingkat Stres Mahasiswa Berbasis Web Menggunakan Machine Learning.</textarea>
            </div>

            <div class="pengaturan-form-group">
                <label>Versi Aplikasi</label>
                <input type="text" value="1.0.0" readonly>
            </div>

            <p style="font-size:12px;color:#87969a;">
                Identitas aplikasi saat ini hanya ditampilkan sebagai informasi.
            </p>
        </form>
    </div>

    {{-- INFORMASI SISTEM --}}
    <div class="pengaturan-card">
        <h3><i class="fa-solid fa-server"></i> Informasi Sistem</h3>
        <p class="deskripsi">Informasi lingkungan aplikasi yang sedang berjalan.</p>

        <div class="pengaturan-info">
            <span>Nama Sistem</span>
            <span>MindStat</span>
        </div>

        <div class="pengaturan-info">
            <span>Framework</span>
            <span>Laravel</span>
        </div>

        <div class="pengaturan-info">
            <span>Bahasa Pemrograman</span>
            <span>PHP</span>
        </div>

        <div class="pengaturan-info">
            <span>Database</span>
            <span>MySQL / MariaDB</span>
        </div>

        <div class="pengaturan-info">
            <span>Zona Waktu</span>
            <span>Asia/Jakarta</span>
        </div>

        <div class="pengaturan-info">
            <span>Status Aplikasi</span>
            <span style="color:#15966b;">Aktif</span>
        </div>
    </div>

    {{-- PREFERENSI SISTEM --}}
    <div class="pengaturan-card">
        <h3><i class="fa-solid fa-sliders"></i> Preferensi Sistem</h3>
        <p class="deskripsi">Informasi preferensi dasar aplikasi.</p>

        <div class="pengaturan-form-group">
            <label>Bahasa Aplikasi</label>
            <select disabled>
                <option selected>Bahasa Indonesia</option>
            </select>
        </div>

        <div class="pengaturan-form-group">
            <label>Zona Waktu</label>
            <select disabled>
                <option selected>WIB (Asia/Jakarta)</option>
            </select>
        </div>

        <p style="font-size:12px;color:#87969a;">
            Pengaturan ini masih bersifat informatif dan belum mengubah konfigurasi aplikasi.
        </p>
    </div>

    {{-- KEAMANAN --}}
    <div class="pengaturan-card">
        <h3><i class="fa-solid fa-shield-halved"></i> Keamanan Sistem</h3>
        <p class="deskripsi">Informasi dasar keamanan aplikasi.</p>

        <div class="pengaturan-info">
            <span>Autentikasi Pengguna</span>
            <span style="color:#15966b;">Aktif</span>
        </div>

        <div class="pengaturan-info">
            <span>Hak Akses Admin</span>
            <span style="color:#15966b;">Aktif</span>
        </div>

        <div class="pengaturan-info">
            <span>Proteksi CSRF</span>
            <span style="color:#15966b;">Aktif</span>
        </div>

        <div class="pengaturan-info">
            <span>Manajemen Role</span>
            <span style="color:#15966b;">Aktif</span>
        </div>
    </div>

</div>
