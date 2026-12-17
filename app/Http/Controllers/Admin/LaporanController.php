<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Prediksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Prediksi::with('user')->latest();

        // Filter berdasarkan hasil prediksi
        if ($request->filled('hasil_prediksi')) {
            $query->where(
                'hasil_prediksi',
                $request->hasil_prediksi
            );
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'created_at',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'created_at',
                '<=',
                $request->tanggal_selesai
            );
        }

        $prediksi = $query->paginate(10)->withQueryString();

        // Statistik seluruh data prediksi
        $totalPrediksi = Prediksi::count();

        $totalRendah = Prediksi::where(
            'hasil_prediksi',
            'like',
            '%rendah%'
        )->count();

        $totalSedang = Prediksi::where(
            'hasil_prediksi',
            'like',
            '%sedang%'
        )->count();

        $totalTinggi = Prediksi::where(
            'hasil_prediksi',
            'like',
            '%tinggi%'
        )->count();

        return view('admin.dashboard', [
            'halaman' => 'laporan-konseling',
            'kontenHalaman' => 'admin.laporan-konseling.index',
            'prediksi' => $prediksi,
            'totalPrediksi' => $totalPrediksi,
            'totalRendah' => $totalRendah,
            'totalSedang' => $totalSedang,
            'totalTinggi' => $totalTinggi,
        ]);
    }
}
