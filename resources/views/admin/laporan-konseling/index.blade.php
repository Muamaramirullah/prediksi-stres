
<div class="content-section">

    <div style="margin-bottom: 25px;">
        <h2 style="font-size: 24px; font-weight: 700; color: #173b46;">
            Laporan & Konseling
        </h2>
        <p style="color: #71858b; margin-top: 5px;">
            Ringkasan dan laporan hasil prediksi tingkat stres mahasiswa.
        </p>
    </div>

    {{-- KARTU STATISTIK --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 18px; margin-bottom: 25px;">

        <div style="background: white; padding: 22px; border-radius: 14px; border: 1px solid #e5eeee;">
            <p style="color: #71858b; font-size: 13px;">Total Prediksi</p>
            <h2 style="font-size: 28px; color: #176b78; margin-top: 8px;">
                {{ $totalPrediksi }}
            </h2>
        </div>

        <div style="background: white; padding: 22px; border-radius: 14px; border: 1px solid #e5eeee;">
            <p style="color: #71858b; font-size: 13px;">Stres Rendah</p>
            <h2 style="font-size: 28px; color: #249b70; margin-top: 8px;">
                {{ $totalRendah }}
            </h2>
        </div>

        <div style="background: white; padding: 22px; border-radius: 14px; border: 1px solid #e5eeee;">
            <p style="color: #71858b; font-size: 13px;">Stres Sedang</p>
            <h2 style="font-size: 28px; color: #d99a32; margin-top: 8px;">
                {{ $totalSedang }}
            </h2>
        </div>

        <div style="background: white; padding: 22px; border-radius: 14px; border: 1px solid #e5eeee;">
            <p style="color: #71858b; font-size: 13px;">Stres Tinggi</p>
            <h2 style="font-size: 28px; color: #d9534f; margin-top: 8px;">
                {{ $totalTinggi }}
            </h2>
        </div>

    </div>

    {{-- FILTER LAPORAN --}}
    <div style="background: white; padding: 22px; border-radius: 14px; margin-bottom: 22px; border: 1px solid #e5eeee;">

        <h3 style="font-size: 16px; font-weight: 700; color: #173b46; margin-bottom: 18px;">
            Filter Laporan
        </h3>

        <form action="{{ route('admin.laporan-konseling.index') }}" method="GET"
              style="display: flex; flex-wrap: wrap; gap: 12px; align-items: end;">

            <div style="flex: 1; min-width: 170px;">
                <label style="display: block; font-size: 13px; margin-bottom: 7px;">Hasil Prediksi</label>
                <select name="hasil_prediksi" style="width: 100%; padding: 10px; border: 1px solid #dce5e7; border-radius: 8px;">
                    <option value="">Semua Tingkat Stres</option>
                    <option value="rendah" {{ request('hasil_prediksi') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                    <option value="sedang" {{ request('hasil_prediksi') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="tinggi" {{ request('hasil_prediksi') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                </select>
            </div>

            <div style="flex: 1; min-width: 150px;">
                <label style="display: block; font-size: 13px; margin-bottom: 7px;">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}"
                       style="width: 100%; padding: 10px; border: 1px solid #dce5e7; border-radius: 8px;">
            </div>

            <div style="flex: 1; min-width: 150px;">
                <label style="display: block; font-size: 13px; margin-bottom: 7px;">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}"
                       style="width: 100%; padding: 10px; border: 1px solid #dce5e7; border-radius: 8px;">
            </div>

            <button type="submit" style="padding: 11px 20px; background: #176b78; color: white; border: none; border-radius: 8px; cursor: pointer;">
                Terapkan
            </button>

            <a href="{{ route('admin.laporan-konseling.index') }}"
               style="padding: 11px 20px; background: #edf2f3; color: #52666b; border-radius: 8px; text-decoration: none;">
                Reset
            </a>

        </form>
    </div>

    {{-- TABEL LAPORAN --}}
    <div style="background: white; padding: 22px; border-radius: 14px; border: 1px solid #e5eeee;">

        <h3 style="font-size: 16px; font-weight: 700; color: #173b46; margin-bottom: 18px;">
            Data Prediksi Mahasiswa
        </h3>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 750px;">

                <thead>
                    <tr style="background: #f3f8f8; text-align: left;">
                        <th style="padding: 13px;">No.</th>
                        <th style="padding: 13px;">Nama Mahasiswa</th>
                        <th style="padding: 13px;">Hasil Prediksi</th>
                        <th style="padding: 13px;">Confidence</th>
                        <th style="padding: 13px;">Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($prediksi as $item)
                        <tr style="border-bottom: 1px solid #edf1f2;">
                            <td style="padding: 13px;">
                                {{ $prediksi->firstItem() + $loop->index }}
                            </td>

                            <td style="padding: 13px;">
                                {{ $item->user->name ?? 'Pengguna tidak ditemukan' }}
                            </td>

                            <td style="padding: 13px;">
                                @if ($item->hasil_prediksi)
                                    {{ $item->hasil_prediksi }}
                                @else
                                    <span style="color: #9aa8ab;">Belum tersedia</span>
                                @endif
                            </td>

                            <td style="padding: 13px;">
                                {{ $item->confidence !== null ? $item->confidence . '%' : '-' }}
                            </td>

                            <td style="padding: 13px;">
                                {{ $item->created_at ? $item->created_at->format('d-m-Y H:i') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 25px; text-align: center; color: #89999d;">
                                Belum ada data prediksi mahasiswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div style="margin-top: 20px;">
            {{ $prediksi->links() }}
        </div>

    </div>

</div>
