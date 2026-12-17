<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArtikelController extends Controller
{
    /**
     * Menampilkan halaman artikel dan konten.
     */
    public function index()
    {
        $artikel = Artikel::latest()->paginate(10);

        $totalArtikel = Artikel::count();

        $artikelPublikasi = Artikel::where('status', 'publikasi')->count();

        $artikelDraft = Artikel::where('status', 'draft')->count();

        return view('admin.dashboard', [
            'halaman' => 'artikel',
            'kontenHalaman' => 'admin.artikel.index',
            'artikel' => $artikel,
            'totalArtikel' => $totalArtikel,
            'artikelPublikasi' => $artikelPublikasi,
            'artikelDraft' => $artikelDraft,
        ]);
    }

    /**
     * Menyimpan artikel baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'ringkasan' => 'nullable|string',
            'isi' => 'required|string',
            'status' => 'required|in:draft,publikasi',
        ]);

        $validated['slug'] = Str::slug($validated['judul']);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('artikel', 'public');
        }

        if ($validated['status'] === 'publikasi') {
            $validated['tanggal_publikasi'] = now();
        }

        Artikel::create($validated);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }
}
