<?php

namespace App\Http\Controllers\Admin;



use App\Http\Controllers\Controller;
use App\Models\Prediksi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();

        $totalPrediksi = Prediksi::count();

        $prediksiSelesai = Prediksi::whereNotNull('hasil_prediksi')->count();

        return view('admin.dashboard', compact(
            'totalMahasiswa',
            'totalPrediksi',
            'prediksiSelesai'
        ));
    }
}
