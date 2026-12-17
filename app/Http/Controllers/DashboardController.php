<?php

namespace App\Http\Controllers;

use App\Models\Prediksi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil pengguna yang sedang login.
        $user = Auth::user();

        // 2. Jika belum login, arahkan ke halaman login.
        if (!$user) {
            return redirect()->route('login');
        }

        // 3. Admin diarahkan ke dashboard admin.
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // 4. Batasi dashboard ini untuk mahasiswa.
        abort_unless(
            $user->role === 'mahasiswa',
            403,
            'Anda tidak memiliki akses ke dashboard ini.'
        );

        // 5. Query prediksi milik mahasiswa yang sedang login.
        $queryPrediksi = Prediksi::where('user_id', $user->id);

        // 6. Hitung total seluruh prediksi.
        $totalPrediksi = (clone $queryPrediksi)->count();

        // 7. Ambil prediksi terbaru.
        $prediksiTerakhir = (clone $queryPrediksi)
            ->latest()
            ->first();

        // 8. Ambil lima riwayat prediksi terbaru.
        $riwayatPrediksi = (clone $queryPrediksi)
            ->latest()
            ->take(5)
            ->get();

        // 9. Hitung prediksi yang sudah memiliki hasil.
        $prediksiSelesai = (clone $queryPrediksi)
            ->whereNotNull('hasil_prediksi')
            ->count();

        // 10. Hitung prediksi yang belum memiliki hasil.
        $prediksiBelumDiproses = (clone $queryPrediksi)
            ->whereNull('hasil_prediksi')
            ->count();

        // 11. Kirim data ke halaman dashboard mahasiswa.
        return view('user.dashboard', [
            'user' => $user,
            'totalPrediksi' => $totalPrediksi,
            'prediksiTerakhir' => $prediksiTerakhir,
            'riwayatPrediksi' => $riwayatPrediksi,
            'prediksiSelesai' => $prediksiSelesai,
            'prediksiBelumDiproses' => $prediksiBelumDiproses,
        ]);
    }
}