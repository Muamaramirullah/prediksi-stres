<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        $mahasiswa = User::where('role', 'mahasiswa')
            ->when($cari, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('name', 'like', "%{$cari}%")
                      ->orWhere('email', 'like', "%{$cari}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalMahasiswa = User::where('role', 'mahasiswa')->count();

        return view('admin.mahasiswa.index', compact(
            'mahasiswa',
            'totalMahasiswa',
            'cari'
        ));
    }
}
