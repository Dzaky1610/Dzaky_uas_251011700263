<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

// ---------- Halaman publik ----------
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', [HomeController::class, 'about'])->name('about');

Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::get('/projects', [HomeController::class, 'projects'])->name('project');


// ---------- Autentikasi ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('admin')
    ->name('logout');

// ---------- Area admin (wajib login) ----------
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Harus didefinisikan SEBELUM resource agar tidak tertangkap route show {produk}
    Route::get('/produk/export/pdf', [ProdukController::class, 'exportPdf'])->name('produk.pdf');

    Route::resource('produk', ProdukController::class);
});
