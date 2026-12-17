
@extends('layouts.app')

@section('title', 'Analisis & Prediksi AI | MindStat')

@section('content')

<style>
    .riwayat-container {
        padding: 30px;
        color: #1e293b;
    }

    .riwayat-header {
        margin-bottom: 25px;
    }

    .riwayat-header h1 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .riwayat-header p {
        color: #64748b;
    }

    .riwayat-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }

    .riwayat-stat {
        background: white;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 3px 12px rgba(0,0,0,.05);
    }

    .riwayat-stat span {
        color: #64748b;
        font-size: 14px;
    }

    .riwayat-stat h2 {
        font-size: 28px;
        margin-top: 10px;
        font-weight: 700;
    }

    .riwayat-card {
        background: white;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 3px 12px rgba(0,0,0,.05);
    }

    .riwayat-card h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .riwayat-search {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    .riwayat-search input {
        flex: 1;
        padding: 11px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }

    .riwayat-search button {
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        color: white;
        background: #0f5c6e;
        cursor: pointer;
    }

    .riwayat-table-wrapper {
        overflow-x: auto;
    }

    .riwayat-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .riwayat-table th,
    .riwayat-table td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #edf0f4;
        font-size: 13px;
        vertical-align: top;
    }

    .riwayat-table th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
    }

    .riwayat-table small {
        color: #64748b;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-selesai {
        background: #dcfce7;
        color: #15803d;
    }

    .status-pending {
        background: #fef3c7;
        color: #b45309;
    }

    .riwayat-pagination {
        margin-top: 20px;
    }

    .riwayat-empty {
        text-align: center !important;
        padding: 35px !important;
        color: #64748b;
    }

    @media(max-width: 768px) {
        .riwayat-stats {
            grid-template-columns: 1fr;
        }

        .riwayat-container {
            padding: 15px;
        }
    }
</style>

<div class="riwayat-container">

    <div class="riwayat-header">
        <h1>Analisis & Prediksi AI</h1>
        <p>Riwayat hasil prediksi tingkat stres seluruh mahasiswa.</p>
    </div>

    {{-- Statistik --}}
    <div class="riwayat-stats">

        <div class="riwayat-stat">
            <span>Total Prediksi</span>
            <h2>{{ number_format($totalPrediksi ?? 0) }}</h2>
        </div>

        <div class="riwayat-stat">
            <span>Prediksi Selesai</span>
            <h2>{{ number_format($totalSelesai ?? 0) }}</h2>
        </div>

        <div class="riwayat-stat">
            <span>Menunggu Hasil</span>
            <h2>{{ number_format($totalBelumDiproses ?? 0) }}</h2>
        </div>

    </div>

    {{-- Tabel --}}
    <div class="riwayat-card">

        <h3>Riwayat Prediksi Mahasiswa</h3>

        <form action="{{ route('admin.riwayat-prediksi.index') }}"
              method="GET"
              class="riwayat-search">

            <input
                type="text"
                name="search"
                placeholder="Cari nama atau hasil prediksi..."
                value="{{ $keyword ?? request('search') }}"
            >

            <button type="submit">Cari</button>

        </form>

        <div class="riwayat-table-wrapper">

            <table class="riwayat-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Mahasiswa</th>
                        <th>Data Input</th>
                        <th>Hasil Prediksi</th>
                        <th>Confidence</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($prediksi as $index => $item)

                        @php
                            $input = $item->data_input ?? [];
                        @endphp

                        <tr>

                            <td>
                                {{ $prediksi->firstItem() + $index }}
                            </td>

                            <td>
                                <strong>
                                    {{ $item->user->name ?? 'Tidak ditemukan' }}
                                </strong>
                                <br>
                                <small>
                                    {{ $item->user->email ?? '-' }}
                                </small>
                            </td>

                            <td>
                                <small>
                                    Usia: {{ $input['usia'] ?? '-' }} tahun
                                    <br>
                                    Jenis kelamin: {{ $input['jenis_kelamin'] ?? '-' }}
                                    <br>
                                    Jam tidur: {{ $input['jam_tidur'] ?? '-' }}
                                    <br>
                                    Jam belajar: {{ $input['jam_belajar'] ?? '-' }}
                                    <br>
                                    Beban akademik: {{ $input['beban_akademik'] ?? '-' }}
                                    <br>
                                    Kecemasan: {{ $input['tingkat_kecemasan'] ?? '-' }}
                                </small>
                            </td>

                            <td>
                                @if(!empty($item->hasil_prediksi))
                                    <span class="status status-selesai">
                                        {{ $item->hasil_prediksi }}
                                    </span>
                                @else
                                    <span class="status status-pending">
                                        Menunggu Hasil
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($item->confidence !== null)
                                    {{ number_format((float) $item->confidence, 2) }}%
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ $item->created_at
                                    ? $item->created_at->format('d/m/Y H:i')
                                    : '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="riwayat-empty">
                                Belum ada data riwayat prediksi.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="riwayat-pagination">
            {{ $prediksi->links() }}
        </div>

    </div>

</div>

@endsection
