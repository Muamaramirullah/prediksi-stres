<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Prediksi;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalPrediksi = Prediksi::where(
            'user_id',
            $user->id
        )->count();

        $totalHasil = Prediksi::where(
            'user_id',
            $user->id
        )->whereNotNull('hasil_prediksi')->count();

        $prediksiTerakhir = Prediksi::where(
            'user_id',
            $user->id
        )->latest()->first();

        return view('user.dashboard', compact(
            'user',
            'totalPrediksi',
            'totalHasil',
            'prediksiTerakhir'
        ));
    }
}
