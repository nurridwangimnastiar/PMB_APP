<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminMahasiswaBaruController;
use App\Http\Middleware\AuthenticateAdmin;

Route::get('/', [PageController::class, 'index'])->name('index');
Route::get('/pmb-info', [PageController::class, 'pmbInfo'])->name('pmb_info');

// Rute untuk login dan logout admin
Route::get('/login', [AdminController::class, 'loginPage'])->name('login_page');
Route::post('/login', [AdminController::class, 'postLogin'])->name('post_login');
Route::get('/logout', [AdminController::class, 'logout'])->name('logout');

// Rute untuk halaman dashboard admin (membutuhkan middleware auth.admin)
Route::middleware([AuthenticateAdmin::class])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // Rute untuk CRUD Mahasiswa Baru
    Route::resource('admin/mahasiswa', AdminMahasiswaBaruController::class)->except('destroy')->names([
        'index' => 'admin.mahasiswa.index',
        'create' => 'admin.mahasiswa.create',
        'store' => 'admin.mahasiswa.store',
        'show' => 'admin.mahasiswa.show',
        'edit' => 'admin.mahasiswa.edit',
        'update' => 'admin.mahasiswa.update',
    ]);

    Route::delete('admin/mahasiswa/{NIM}', [AdminMahasiswaBaruController::class, 'destroy'])->name('admin.mahasiswa.destroy');
});