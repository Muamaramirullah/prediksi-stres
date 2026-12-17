<?php

namespace App\Http\Controllers\Auth;


use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses login pengguna.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Memverifikasi email dan password pengguna.
        $request->authenticate();

        // Memperbarui session setelah login berhasil.
        $request->session()->regenerate();

        // Mengambil pengguna yang berhasil login.
        $user = $request->user();

        // Dashboard khusus admin.
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Jika login dilakukan untuk melanjutkan proses kuis.
        if ($request->session()->pull('mulai_kuis', false)) {
            return redirect()->route('kuis.index');
        }

        // Mengarahkan pengguna ke halaman yang sebelumnya dituju.
        $intendedUrl = $request->session()->pull('url.intended');

        if ($intendedUrl) {
            return redirect()->to($intendedUrl);
        }

        // Dashboard default untuk mahasiswa.
        return redirect()->route('dashboard');
    }

    /**
     * Logout pengguna.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        // Menghapus session login.
        $request->session()->invalidate();

        // Membuat token CSRF baru.
        $request->session()->regenerateToken();

        // Kembali ke halaman beranda.
        return redirect()->route('beranda');
    }
}
