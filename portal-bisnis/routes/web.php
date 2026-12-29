<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\StartupController as AdminStartupController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StartupController;
use App\Http\Controllers\StudyProgramController;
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

// Autentikasi
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Panel Admin & Editor
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('berita', AdminNewsController::class)
            ->except('show')
            ->parameters(['berita' => 'news'])
            ->names('news');

        Route::resource('pengumuman', AdminAnnouncementController::class)
            ->except('show')
            ->parameters(['pengumuman' => 'announcement'])
            ->names('announcements');

        Route::resource('program-studi', AdminStudyProgramController::class)
            ->except('show')
            ->parameters(['program-studi' => 'program'])
            ->names('programs');

        Route::resource('fasilitas', AdminFacilityController::class)
            ->except('show')
            ->parameters(['fasilitas' => 'facility'])
            ->names('facilities');

        Route::resource('startup', AdminStartupController::class)
            ->except('show')
            ->parameters(['startup' => 'startup'])
            ->names('startups');

        Route::resource('produk', AdminProductController::class)
            ->except('show')
            ->parameters(['produk' => 'product'])
            ->names('products');

        // Khusus Admin (Editor akan menerima HTTP 403)
        Route::resource('pengguna', AdminUserController::class)
            ->except('show')
            ->parameters(['pengguna' => 'user'])
            ->names('users')
            ->middleware('role:admin');
    });
