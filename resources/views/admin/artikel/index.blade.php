
{{-- =====================================================
    HALAMAN ARTIKEL & KONTEN ADMIN
===================================================== --}}

<style>
    .artikel-admin {
        color: #243746;
    }

    .artikel-admin .artikel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .artikel-admin .artikel-header h2 {
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 6px;
    }

    .artikel-admin .artikel-header p {
        color: #7b8b98;
        margin: 0;
        font-size: 13px;
    }

    .artikel-admin .btn-tambah {
        background: #087f78;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 11px 18px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .artikel-admin .btn-tambah:hover {
        background: #06665f;
    }

    .artikel-admin .artikel-statistik {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .artikel-admin .stat-card {
        background: #fff;
        padding: 20px;
        border-radius: 13px;
        border: 1px solid #e8eef0;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .artikel-admin .stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .artikel-admin .stat-icon.total {
        background: #e4f1ff;
        color: #3478c5;
    }

    .artikel-admin .stat-icon.publikasi {
        background: #e0f6ec;
        color: #16845b;
    }

    .artikel-admin .stat-icon.draft {
        background: #fff2dc;
        color: #d18b22;
    }

    .artikel-admin .stat-card small {
        display: block;
        color: #8795a0;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .artikel-admin .stat-card strong {
        font-size: 23px;
        font-weight: 800;
    }

    .artikel-admin .artikel-panel {
        background: #fff;
        border: 1px solid #e8eef0;
        border-radius: 13px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .artikel-admin .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .artikel-admin .panel-heading h3 {
        font-size: 16px;
        font-weight: 800;
        margin: 0;
    }

    .artikel-admin .artikel-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .artikel-admin .artikel-table th {
        text-align: left;
        background: #f7fafb;
        color: #7b8b98;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 13px 12px;
        border-bottom: 1px solid #e9eff1;
    }

    .artikel-admin .artikel-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf1f2;
        font-size: 12px;
        vertical-align: middle;
    }

    .artikel-admin .artikel-table tr:last-child td {
        border-bottom: none;
    }

    .artikel-admin .judul-artikel {
        font-weight: 700;
        color: #263d4c;
    }

    .artikel-admin .kategori {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 6px;
        background: #eaf4f3;
        color: #087f78;
        font-size: 11px;
        font-weight: 700;
    }

    .artikel-admin .status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .artikel-admin .status-publikasi {
        background: #e1f7eb;
        color: #138653;
    }

    .artikel-admin .status-draft {
        background: #fff2dc;
        color: #bd801e;
    }

    .artikel-admin .btn-hapus {
        border: none;
        background: #fff0f0;
        color: #d74747;
        border-radius: 7px;
        padding: 7px 10px;
        cursor: pointer;
    }

    .artikel-admin .btn-hapus:hover {
        background: #ffe0e0;
    }

    .artikel-admin .form-artikel {
        display: none;
        margin-bottom: 22px;
    }

    .artikel-admin .form-artikel.aktif {
        display: block;
    }

    .artikel-admin .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .artikel-admin .form-group {
        margin-bottom: 16px;
    }

    .artikel-admin .form-group.full {
        grid-column: 1 / -1;
    }

    .artikel-admin .form-group label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .artikel-admin .form-group input,
    .artikel-admin .form-group select,
    .artikel-admin .form-group textarea {
        width: 100%;
        border: 1px solid #dce5e8;
        border-radius: 8px;
        padding: 11px 12px;
        font-size: 12px;
        outline: none;
        background: #fff;
        color: #344b59;
    }

    .artikel-admin .form-group input:focus,
    .artikel-admin .form-group select:focus,
    .artikel-admin .form-group textarea:focus {
        border-color: #087f78;
    }

    .artikel-admin .form-group textarea {
        min-height: 130px;
        resize: vertical;
    }

    .artikel-admin .btn-simpan {
        background: #087f78;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 11px 20px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .artikel-admin .btn-batal {
        background: #edf1f3;
        color: #526673;
        border: none;
        border-radius: 8px;
        padding: 11px 20px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .artikel-admin .alert-success {
        padding: 12px 15px;
        border-radius: 8px;
        background: #e1f7eb;
        color: #138653;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .artikel-admin .alert-error {
        padding: 12px 15px;
        border-radius: 8px;
        background: #fff0f0;
        color: #c33;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .artikel-admin .artikel-kosong {
        text-align: center;
        padding: 45px 15px;
        color: #8795a0;
    }

    .artikel-admin .artikel-kosong i {
        font-size: 35px;
        margin-bottom: 12px;
    }

    .artikel-admin .pagination-wrapper {
        margin-top: 20px;
    }

    @media(max-width: 768px) {
        .artikel-admin .artikel-statistik {
            grid-template-columns: 1fr;
        }

        .artikel-admin .form-grid {
            grid-template-columns: 1fr;
        }

        .artikel-admin .form-group.full {
            grid-column: auto;
        }
    }
</style>

<div class="artikel-admin">

    {{-- HEADER --}}
    <div class="artikel-header">
        <div>
            <h2>Artikel & Konten</h2>
            <p>Kelola artikel edukasi dan informasi kesehatan mental mahasiswa.</p>
        </div>

        <button type="button"
                class="btn-tambah"
                onclick="document.getElementById('formArtikel').classList.toggle('aktif')">
            <i class="fa-solid fa-plus"></i>
            Tambah Artikel
        </button>
    </div>


    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 7px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- STATISTIK --}}
    <div class="artikel-statistik">

        <div class="stat-card">
            <div class="stat-icon total">
                <i class="fa-solid fa-newspaper"></i>
            </div>
            <div>
                <small>Total Artikel</small>
                <strong>{{ $totalArtikel }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon publikasi">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <small>Dipublikasikan</small>
                <strong>{{ $artikelPublikasi }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon draft">
                <i class="fa-solid fa-file-pen"></i>
            </div>
            <div>
                <small>Draft</small>
                <strong>{{ $artikelDraft }}</strong>
            </div>
        </div>

    </div>


    {{-- FORM TAMBAH ARTIKEL --}}
    <div class="artikel-panel form-artikel" id="formArtikel">

        <div class="panel-heading">
            <h3><i class="fa-solid fa-pen-to-square"></i> Tambah Artikel Baru</h3>
        </div>

        <form action="{{ route('admin.artikel.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Judul Artikel *</label>
                    <input type="text"
                           name="judul"
                           value="{{ old('judul') }}"
                           placeholder="Masukkan judul artikel"
                           required>
                </div>

                <div class="form-group">
                    <label>Kategori *</label>
                    <select name="kategori" required>
                        <option value="">Pilih kategori</option>
                        <option value="Kesehatan Mental">Kesehatan Mental</option>
                        <option value="Manajemen Stres">Manajemen Stres</option>
                        <option value="Pendidikan">Pendidikan</option>
                        <option value="Gaya Hidup">Gaya Hidup</option>
                        <option value="Tips Mahasiswa">Tips Mahasiswa</option>
                    </select>
                </div>

                <div class="form-group full">
                    <label>Gambar Artikel</label>
                    <input type="file"
                           name="gambar"
                           accept="image/png,image/jpeg,image/webp">
                    <small style="color:#8795a0;">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>
                </div>

                <div class="form-group full">
                    <label>Ringkasan Artikel</label>
                    <textarea name="ringkasan"
                              placeholder="Tuliskan ringkasan artikel...">{{ old('ringkasan') }}</textarea>
                </div>

                <div class="form-group full">
                    <label>Isi Artikel *</label>
                    <textarea name="isi"
                              placeholder="Tuliskan isi artikel secara lengkap..."
                              required>{{ old('isi') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Status Artikel *</label>
                    <select name="status" required>
                        <option value="draft">Draft</option>
                        <option value="publikasi">Publikasi</option>
                    </select>
                </div>

            </div>

            <button type="submit" class="btn-simpan">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Artikel
            </button>

            <button type="button"
                    class="btn-batal"
                    onclick="document.getElementById('formArtikel').classList.remove('aktif')">
                Batal
            </button>

        </form>
    </div>


    {{-- DAFTAR ARTIKEL --}}
    <div class="artikel-panel">

        <div class="panel-heading">
            <h3>Daftar Artikel</h3>
            <span style="font-size:12px;color:#8795a0;">
                {{ $artikel->total() }} artikel ditemukan
            </span>
        </div>

        <div style="overflow-x:auto;">

            <table class="artikel-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Artikel</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($artikel as $index => $item)

                        <tr>
                            <td>{{ $artikel->firstItem() + $index }}</td>

                            <td>
                                <div class="judul-artikel">
                                    {{ $item->judul }}
                                </div>
                                <small style="color:#8795a0;">
                                    {{ $item->slug }}
                                </small>
                            </td>

                            <td>
                                <span class="kategori">
                                    {{ $item->kategori }}
                                </span>
                            </td>

                            <td>
                                @if($item->status === 'publikasi')
                                    <span class="status status-publikasi">
                                        Dipublikasikan
                                    </span>
                                @else
                                    <span class="status status-draft">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $item->created_at->format('d/m/Y') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">
                                <div class="artikel-kosong">
                                    <i class="fa-regular fa-newspaper"></i>
                                    <p>Belum ada artikel.</p>
                                    <small>Silakan tambahkan artikel pertama Anda.</small>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination-wrapper">
            {{ $artikel->links() }}
        </div>

    </div>

</div>
