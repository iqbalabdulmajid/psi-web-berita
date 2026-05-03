<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\KegiatanPublicController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\IklanController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PesanController;

// Public Pages
Route::get('/', [HomeController::class, 'index']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/kontak', [PageController::class, 'contact']);
Route::post('/kontak', [PageController::class, 'submitContact']);
Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{id}', [NewsController::class, 'show']);
Route::get('/kegiatan', [KegiatanPublicController::class, 'index']);

// Authentication
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Panel
Route::prefix('admin')->middleware(\App\Http\Middleware\AdminAuth::class)->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Resource routes for CRUD
    Route::resource('berita', BeritaController::class)->except(['show']);
    Route::resource('kegiatan', KegiatanController::class)->except(['show']);
    Route::resource('pengumuman', PengumumanController::class)->except(['show']);
    Route::resource('galeri', GaleriController::class)->except(['show']);
    Route::resource('kategori', KategoriController::class)->except(['show']);
    Route::resource('iklan', IklanController::class)->except(['show']);

    // Pengaturan
    Route::get('pengaturan', [PengaturanController::class, 'index']);
    Route::post('pengaturan', [PengaturanController::class, 'update']);

    // Pesan Masuk
    Route::get('pesan', [PesanController::class, 'index']);
    Route::get('pesan/{pesan}', [PesanController::class, 'show']);
    Route::delete('pesan/{pesan}', [PesanController::class, 'destroy']);
});

