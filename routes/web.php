<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SupplierController;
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

    Route::middleware('role:admin,sekretaris,owner')->prefix('laporan')->name('laporan.')->group(function () {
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

        // Manajemen Supplier (sesuai activity diagram: Read + Update Data Supplier)
        Route::resource('admin/suppliers', SupplierController::class)->names('admin.suppliers');

        // Manajemen Sekretaris
        Route::resource('admin/secretaries', SecretaryController::class)->names('admin.secretaries');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Frontend CRUD master data (admin)
Route::name('web.')->middleware(['auth', 'aktif', 'role:admin'])->group(function () {
    Route::resource('material', \App\Http\Controllers\Web\MaterialController::class)->except('show');
    Route::resource('kategori', \App\Http\Controllers\Web\CategoryController::class)->except('show')->parameters(['kategori' => 'kategori']);
});

// Form transaksi (admin dan sekretaris)
Route::name('web.')->middleware(['auth', 'aktif', 'role:admin,sekretaris'])->group(function () {
    Route::resource('material-masuk', \App\Http\Controllers\Web\MaterialMasukController::class)->except('show')->parameters(['material-masuk' => 'id']);
    Route::resource('material-keluar', \App\Http\Controllers\Web\MaterialKeluarController::class)->except('show')->parameters(['material-keluar' => 'id']);
});

require __DIR__.'/auth.php';
