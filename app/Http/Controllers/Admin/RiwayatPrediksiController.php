<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prediksi;
use Illuminate\Http\Request;

class RiwayatPrediksiController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        $prediksi = Prediksi::with('user')
            ->when($cari, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('hasil_prediksi', 'like', "%{$cari}%")
                      ->orWhereHas('user', function ($userQuery) use ($cari) {
                          $userQuery->where('name', 'like', "%{$cari}%")
                              ->orWhere('email', 'like', "%{$cari}%");
                      });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPrediksi = Prediksi::count();

        $prediksiSelesai = Prediksi::whereNotNull('hasil_prediksi')->count();

        return view('admin.riwayat-prediksi.index', compact(
            'prediksi',
            'totalPrediksi',
            'prediksiSelesai',
            'cari'
        ));
    }
}
