
{{-- =====================================================
     HALAMAN MANAJEMEN KUIS
===================================================== --}}

<section class="page-heading">
    <div>
        <h1>Manajemen Kuis <span>.</span></h1>
        <p>
            Kelola daftar kuis, pertanyaan, dan status kuis
            yang tersedia untuk mahasiswa.
        </p>
    </div>
</section>

{{-- STATISTIK KUIS --}}
<section class="stats-grid">

    <div class="stat-card">
        <div class="stat-info">
            <span>Total Kuis</span>
            <h2>{{ $totalKuis ?? 0 }}</h2>
        </div>
        <i class="fa-solid fa-clipboard-list"></i>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <span>Kuis Aktif</span>
            <h2>{{ $kuisAktif ?? 0 }}</h2>
        </div>
        <i class="fa-solid fa-circle-check"></i>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <span>Total Pertanyaan</span>
            <h2>{{ $totalPertanyaan ?? 0 }}</h2>
        </div>
        <i class="fa-solid fa-circle-question"></i>
    </div>

</section>

{{-- DAFTAR KUIS --}}
<section class="content-card">

    <div class="section-header">
        <div>
            <h2>Daftar Kuis</h2>
            <p>Kelola kuis yang tersedia di aplikasi MindStat.</p>
        </div>

        <button type="button" class="btn-primary"
            onclick="document.getElementById('formTambahKuis').style.display='block'">
            <i class="fa-solid fa-plus"></i>
            Tambah Kuis
        </button>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM TAMBAH KUIS --}}
    <div id="formTambahKuis"
         style="display:none; margin-bottom:25px; padding:20px; background:#f7fafb; border-radius:12px;">

        <h3>Tambah Kuis Baru</h3>

        <form action="{{ route('admin.manajemen-kuis.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Jenis Kuis (Slug)</label>
                    <input type="text" name="jenis_kuis"
                        placeholder="contoh: manajemen-waktu" required>
                </div>

                <div class="form-group">
                    <label>Judul Kuis</label>
                    <input type="text" name="judul"
                        placeholder="Masukkan judul kuis" required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori"
                        placeholder="Contoh: Akademik" required>
                </div>

                <div class="form-group">
                    <label>Durasi</label>
                    <input type="text" name="durasi"
                        value="5-7 menit" required>
                </div>

                <div class="form-group">
                    <label>Icon</label>
                    <input type="text" name="icon"
                        placeholder="Contoh: bi-journal-bookmark">
                </div>

                <div class="form-group">
                    <label>Warna</label>
                    <select name="warna" required>
                        <option value="teal">Teal</option>
                        <option value="purple">Purple</option>
                        <option value="blue">Blue</option>
                    </select>
                </div>

            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                    placeholder="Masukkan deskripsi kuis"></textarea>
            </div>

            <label>
                <input type="checkbox" name="aktif" value="1" checked>
                Aktifkan kuis
            </label>

            <div style="margin-top:15px;">
                <button type="submit" class="btn-primary">
                    Simpan Kuis
                </button>

                <button type="button" class="btn-secondary"
                    onclick="document.getElementById('formTambahKuis').style.display='none'">
                    Batal
                </button>
            </div>
        </form>
    </div>

    {{-- TABEL KUIS --}}
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Kuis</th>
                    <th>Kategori</th>
                    <th>Durasi</th>
                    <th>Jumlah Pertanyaan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kuis as $item)
                    <tr>
                        <td>{{ $kuis->firstItem() + $loop->index }}</td>

                        <td>
                            <strong>{{ $item->judul }}</strong>
                            <br>
                            <small>{{ $item->jenis_kuis }}</small>
                        </td>

                        <td>{{ $item->kategori }}</td>

                        <td>{{ $item->durasi }}</td>

                        <td>{{ $item->pertanyaan_count }}</td>

                        <td>
                            @if($item->aktif)
                                <span class="status-active">Aktif</span>
                            @else
                                <span class="status-inactive">Nonaktif</span>
                            @endif
                        </td>

                        <td>
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">

                                <button type="button" class="btn-secondary"
                                    onclick="document.getElementById('pertanyaan-{{ $item->id }}').style.display =
                                    document.getElementById('pertanyaan-{{ $item->id }}').style.display === 'none' ? 'block' : 'none'">
                                    Pertanyaan
                                </button>

                                <form action="{{ route('admin.manajemen-kuis.status', $item->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn-secondary">
                                        {{ $item->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <form action="{{ route('admin.manajemen-kuis.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kuis ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-danger">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                    {{-- PANEL PERTANYAAN --}}
                    <tr>
                        <td colspan="7">
                            <div id="pertanyaan-{{ $item->id }}"
                                 style="display:none; padding:20px; background:#f7fafb; border-radius:10px;">

                                <h3>Pertanyaan: {{ $item->judul }}</h3>

                                {{-- FORM TAMBAH PERTANYAAN --}}
                                <form action="{{ route('admin.manajemen-kuis.pertanyaan.store', $item->id) }}"
                                      method="POST"
                                      style="margin:15px 0;">
                                    @csrf

                                    <div class="form-group">
                                        <label>Tambah Pertanyaan</label>
                                        <textarea name="pertanyaan" rows="2"
                                            placeholder="Masukkan pertanyaan kuis"
                                            required></textarea>
                                    </div>

                                    <button type="submit" class="btn-primary">
                                        <i class="fa-solid fa-plus"></i>
                                        Tambah Pertanyaan
                                    </button>
                                </form>

                                <hr>

                                {{-- DAFTAR PERTANYAAN --}}
                                @forelse($item->pertanyaan as $pertanyaan)
                                    <div style="padding:12px 0; border-bottom:1px solid #ddd;
                                                display:flex; justify-content:space-between;
                                                align-items:center; gap:10px;">

                                        <div>
                                            <strong>{{ $pertanyaan->urutan }}.</strong>
                                            {{ $pertanyaan->pertanyaan }}
                                        </div>

                                        <form action="{{ route('admin.manajemen-kuis.pertanyaan.destroy', $pertanyaan->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus pertanyaan ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-danger">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                @empty
                                    <p>Belum ada pertanyaan untuk kuis ini.</p>
                                @endforelse

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:25px;">
                            Belum ada data kuis.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="student-pagination">
        {{ $kuis->links() }}
    </div>

</section>
