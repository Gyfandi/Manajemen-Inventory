<?php

use App\Http\Controllers\Api\MaterialKeluarController;
use App\Http\Controllers\Api\MaterialMasukController;
use Illuminate\Support\Facades\Route;

// Pilihan material untuk form transaksi (sekretaris tidak punya akses master data).
Route::get('material-options', fn () => response()->json([
    'data' => \App\Models\Material::orderBy('nama_material')->get(['id', 'kode_material', 'nama_material', 'satuan', 'stok']),
]));

Route::apiResource('material-masuk', MaterialMasukController::class);
Route::apiResource('material-keluar', MaterialKeluarController::class);
