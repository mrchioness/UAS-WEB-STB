<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StartupController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', HomeController::class)->name('home');
Route::get('/profil', ProfileController::class)->name('profile');

Route::get('/program-studi', StudyProgramController::class)->name('programs.index');
Route::get('/fasilitas', FacilityController::class)->name('facilities.index');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{news:slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{announcement:slug}', [AnnouncementController::class, 'show'])->name('announcements.show');

// Modul Khusus: Inkubator Bisnis Mahasiswa & Produk
Route::get('/startup', [StartupController::class, 'index'])->name('startups.index');
Route::get('/startup/{startup:slug}', [StartupController::class, 'show'])->name('startups.show');

Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// Halaman Login (selaras dengan tautan navbar pada desain Stitch)
Route::view('/login', 'pages.auth.login')->name('login');
Route::post('/login', function (Request $request): RedirectResponse {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ], [
        'email.required' => 'Email institusi wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'password.required' => 'Password wajib diisi.',
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('status', 'Berhasil masuk ke portal sebagai '.Auth::user()->name.'.');
    }

    return back()->withErrors([
        'email' => 'Email atau password tidak sesuai dengan data akun.',
    ])->onlyInput('email');
})->name('login.attempt');

Route::post('/logout', function (Request $request): RedirectResponse {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home')->with('status', 'Anda telah keluar dari sesi.');
})->name('logout');
