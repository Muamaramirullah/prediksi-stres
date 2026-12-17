<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use App\Models\Prediksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrediksiController extends Controller
{
    /**
     * Menampilkan form prediksi stres.
     */
    public function index()
    {
        return view('prediksi.index');
    }

    /**
     * Menyimpan input prediksi mahasiswa.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'usia' => [
                'required',
                'integer',
                'min:15',
                'max:100',
            ],
            'jenis_kelamin' => [
                'required',
                'in:Laki-laki,Perempuan',
            ],
            'jam_tidur' => [
                'required',
                'numeric',
                'min:0',
                'max:24',
            ],
            'jam_belajar' => [
                'required',
                'numeric',
                'min:0',
                'max:24',
            ],
            'beban_akademik' => [
                'required',
                'integer',
                'min:1',
                'max:10',
            ],
            'tingkat_kecemasan' => [
                'required',
                'integer',
                'min:1',
                'max:10',
            ],
        ]);

        Prediksi::create([
            'user_id' => Auth::id(),
            'data_input' => $validated,
            'hasil_prediksi' => null,
            'confidence' => null,
        ]);

        return redirect()
            ->route('prediksi.riwayat')
            ->with(
                'success',
                'Data berhasil disimpan. Hasil prediksi akan tersedia setelah model Machine Learning terintegrasi.'
            );
    }

    /**
     * Menampilkan riwayat prediksi milik mahasiswa yang login.
     */
    public function riwayat()
    {
        $user = Auth::user();

        $prediksis = Prediksi::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view(
            'user.riwayat-kuis',
            compact('user', 'prediksis')
        );
    }
}