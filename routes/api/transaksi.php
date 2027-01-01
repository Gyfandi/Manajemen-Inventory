<?php

use App\Http\Controllers\Api\MaterialKeluarController;
use App\Http\Controllers\Api\MaterialMasukController;
use Illuminate\Support\Facades\Route;

Route::apiResource('material-masuk', MaterialMasukController::class);
Route::apiResource('material-keluar', MaterialKeluarController::class);
