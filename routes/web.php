
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\RiwayatPrediksiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PrediksiController;
use App\Http\Controllers\KuisController;


// ==================================================
// 1. HALAMAN PUBLIK
// ==================================================

Route::get('/', function () {
    return view('beranda');
})->name('beranda');

Route::get('/cara-kerja', function () {
    return view('cara-kerja');
})->name('cara-kerja');

Route::get('/faktor', function () {
    return view('faktor');
})->name('faktor');

Route::get('/privasi', function () {
    return view('privasi');
})->name('privasi');


// ==================================================
// 2. PINTU MASUK KUIS
// ==================================================

Route::get('/quiz', function () {

    // Pengguna yang belum login.
    if (!auth()->check()) {
        session(['mulai_kuis' => true]);

        return redirect()
            ->route('beranda')
            ->with('showLoginModal', true);
    }

    // Admin tidak mengikuti kuis mahasiswa.
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // Hanya mahasiswa yang diarahkan ke halaman kuis.
    abort_unless(
        auth()->user()->role === 'mahasiswa',
        403,
        'Role akun tidak diizinkan.'
    );

    return redirect()->route('kuis.index');

})->name('quiz');


// ==================================================
// 3. ROUTE YANG MEMERLUKAN LOGIN
// ==================================================

Route::middleware('auth')->group(function () {

    // ----------------------------------------------
    // DASHBOARD MAHASISWA
    // ----------------------------------------------

    Route::get('/dashboard', function () {

        $user = auth()->user();

        // Admin diarahkan ke dashboard admin.
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Dashboard ini khusus mahasiswa.
        abort_unless(
            $user->role === 'mahasiswa',
            403,
            'Role akun tidak diizinkan.'
        );

        return app(UserDashboardController::class)->index();

    })->name('dashboard');


    // ----------------------------------------------
    // PROFIL PENGGUNA
    // ----------------------------------------------

    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');


    // ==================================================
    // 4. FITUR KHUSUS MAHASISWA
    // ==================================================

    Route::middleware('role:mahasiswa')->group(function () {

        // ----------------------------------------------
        // FORM PREDIKSI STRES
        // ----------------------------------------------

        Route::get('/prediksi', [
            PrediksiController::class,
            'index'
        ])->name('prediksi.index');

        Route::post('/prediksi', [
            PrediksiController::class,
            'store'
        ])->name('prediksi.store');


        // ----------------------------------------------
        // RIWAYAT PREDIKSI MAHASISWA
        // ----------------------------------------------
        // View: resources/views/user/riwayat-kuis.blade.php

        Route::get('/riwayat-prediksi', [
            PrediksiController::class,
            'riwayat'
        ])->name('prediksi.riwayat');


        // ----------------------------------------------
        // KUIS PSIKOLOGI MAHASISWA
        // ----------------------------------------------

        Route::get('/kuis', [
            KuisController::class,
            'index'
        ])->name('kuis.index');

        Route::post('/kuis/hasil', [
            KuisController::class,
            'hasil'
        ])->name('kuis.hasil');

    });

});


// ==================================================
// 5. FITUR KHUSUS ADMIN
// ==================================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard admin.
        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index'
        ])->name('dashboard');


        // Daftar mahasiswa.
        Route::get('/mahasiswa', [
            MahasiswaController::class,
            'index'
        ])->name('mahasiswa.index');


        // Riwayat prediksi seluruh mahasiswa.
        Route::get('/riwayat-prediksi', [
            RiwayatPrediksiController::class,
            'index'
        ])->name('riwayat-prediksi.index');

    });


// ==================================================
// 6. AUTENTIKASI LARAVEL BREEZE
// ==================================================

require __DIR__ . '/auth.php';
