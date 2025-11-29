<?php
// routes/api.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;

Route::get('/', [PageController::class, 'index'])->name('index');
Route::get('/pmb-info', [PageController::class, 'pmbInfo'])->name('pmb_info');
Route::get('/login', [PageController::class, 'loginPage'])->name('login_page');
Route::post('/login', [PageController::class, 'postLogin'])->name('post_login'); // Rute untuk form login
Route::get('/logout', [PageController::class, 'logout'])->name('logout');

// Rute untuk halaman dashboard admin (membutuhkan middleware auth.admin)
Route::middleware(['auth.admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
});