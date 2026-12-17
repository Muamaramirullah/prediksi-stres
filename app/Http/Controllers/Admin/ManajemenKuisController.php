<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Kuis;
use App\Models\PertanyaanKuis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ManajemenKuisController extends Controller
{
    /**
     * Menampilkan daftar kuis pada dashboard admin.
     */
    public function index()
{
    $kuis = Kuis::withCount('pertanyaan')
        ->with('pertanyaan')
        ->orderByDesc('created_at')
        ->paginate(10);

    $totalKuis = Kuis::count();

    $kuisAktif = Kuis::where('aktif', true)->count();

    $totalPertanyaan = PertanyaanKuis::count();

    return view('admin.dashboard', [
        'halaman' => 'manajemen-kuis',
        'kontenHalaman' => 'admin.manajemen-kuis.index',
        'kuis' => $kuis,
        'totalKuis' => $totalKuis,
        'kuisAktif' => $kuisAktif,
        'totalPertanyaan' => $totalPertanyaan,
    ]);
}

    /**
     * Menambahkan kuis baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_kuis' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                'unique:kuis,jenis_kuis',
            ],
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'durasi' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:255'],
            'warna' => ['required', 'string', 'max:255'],
        ]);

        $validated['aktif'] = $request->boolean('aktif');

        Kuis::create($validated);

        return redirect()
            ->route('admin.manajemen-kuis.index')
            ->with('success', 'Kuis berhasil ditambahkan.');
    }

    /**
     * Memperbarui informasi kuis.
     */
    public function update(Request $request, Kuis $kuis)
    {
        $validated = $request->validate([
            'jenis_kuis' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('kuis', 'jenis_kuis')->ignore($kuis->id),
            ],
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'durasi' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:255'],
            'warna' => ['required', 'string', 'max:255'],
        ]);

        $validated['aktif'] = $request->boolean('aktif');

        $kuis->update($validated);

        return redirect()
            ->route('admin.manajemen-kuis.index')
            ->with('success', 'Kuis berhasil diperbarui.');
    }

    /**
     * Menghapus kuis beserta seluruh pertanyaannya.
     */
    public function destroy(Kuis $kuis)
    {
        $kuis->delete();

        return redirect()
            ->route('admin.manajemen-kuis.index')
            ->with('success', 'Kuis berhasil dihapus.');
    }

    /**
     * Menambahkan pertanyaan ke dalam kuis.
     */
    public function storePertanyaan(Request $request, Kuis $kuis)
    {
        $validated = $request->validate([
            'pertanyaan' => ['required', 'string'],
        ]);

        $urutan = ($kuis->pertanyaan()->max('urutan') ?? 0) + 1;

        $kuis->pertanyaan()->create([
            'pertanyaan' => $validated['pertanyaan'],
            'urutan' => $urutan,
        ]);

        return redirect()
            ->route('admin.manajemen-kuis.index')
            ->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    /**
     * Memperbarui pertanyaan.
     */
    public function updatePertanyaan(
        Request $request,
        PertanyaanKuis $pertanyaanKuis
    ) {
        $validated = $request->validate([
            'pertanyaan' => ['required', 'string'],
            'urutan' => ['required', 'integer', 'min:1'],
        ]);

        $pertanyaanKuis->update($validated);

        return redirect()
            ->route('admin.manajemen-kuis.index')
            ->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    /**
     * Menghapus pertanyaan.
     */
    public function destroyPertanyaan(PertanyaanKuis $pertanyaanKuis)
    {
        $pertanyaanKuis->delete();

        return redirect()
            ->route('admin.manajemen-kuis.index')
            ->with('success', 'Pertanyaan berhasil dihapus.');
    }

    /**
     * Mengubah status aktif/nonaktif kuis.
     */
    public function toggleStatus(Kuis $kuis)
    {
        $kuis->update([
            'aktif' => !$kuis->aktif,
        ]);

        return redirect()
            ->route('admin.manajemen-kuis.index')
            ->with('success', 'Status kuis berhasil diperbarui.');
    }
}
