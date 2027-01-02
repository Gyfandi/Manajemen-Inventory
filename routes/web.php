<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SecretaryController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\LaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard per role
Route::middleware(['auth', 'aktif'])->group(function () {

    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->role.'.dashboard'))
        ->name('dashboard');

    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')->name('admin.dashboard');

    Route::get('/sekretaris/dashboard', [DashboardController::class, 'sekretaris'])
        ->middleware('role:sekretaris')->name('sekretaris.dashboard');

    Route::get('/owner/dashboard', [DashboardController::class, 'owner'])
        ->middleware('role:owner')->name('owner.dashboard');

    Route::middleware('role:sekretaris,owner')->prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/export', [LaporanController::class, 'export'])->name('export');
    });

    // Manajemen Owner (Daftar, Detail, dan Edit Profil oleh Owner/Admin; Create & Delete dibatasi di Controller)
    Route::middleware(['role:admin,owner'])->group(function () {
        Route::resource('owner', \App\Http\Controllers\OwnerController::class);
    });

    // Modul Master Data & Manajemen yang Khusus untuk Admin
    Route::middleware('role:admin')->group(function () {
        // Manajemen User
        Route::resource('admin/users', UserController::class)->names('admin.users');

        // Manajemen Sekretaris
        Route::resource('admin/secretaries', SecretaryController::class)->names('admin.secretaries');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Halaman CRUD: hanya menampilkan kerangka, datanya diambil dari /api lewat Fetch.
$halaman = function (string $url, string $nama, string $kunci) {
    Route::view($url, 'panel.crud', ['halaman' => $kunci, 'baru' => false])->name("{$nama}.index");
    Route::view("{$url}/create", 'panel.crud', ['halaman' => $kunci, 'baru' => true])->name("{$nama}.create");
};

Route::middleware(['auth', 'aktif', 'role:admin'])->group(function () use ($halaman) {
    $halaman('material', 'web.material', 'material');
    $halaman('kategori', 'web.kategori', 'kategori');
    $halaman('admin/suppliers', 'admin.suppliers', 'supplier');
});

Route::middleware(['auth', 'aktif', 'role:sekretaris'])->group(function () use ($halaman) {
    $halaman('material-masuk', 'web.material-masuk', 'masuk');
    $halaman('material-keluar', 'web.material-keluar', 'keluar');
});

require __DIR__.'/auth.php';
