<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware(['auth:sanctum', 'aktif'])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Anggota 2: Material, Kategori, Supplier
    Route::middleware('role:admin')->group(base_path('routes/api/master.php'));

    // Anggota 3: Material Masuk & Keluar
    Route::middleware('role:admin,sekretaris')->group(base_path('routes/api/transaksi.php'));
});
