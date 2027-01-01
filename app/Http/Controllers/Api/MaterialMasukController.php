<?php

namespace App\Http\Controllers\Api;

use App\Models\MaterialMasuk;

class MaterialMasukController extends TransaksiController
{
    protected string $model = MaterialMasuk::class;

    protected int $arah = 1;

    protected string $label = 'Material masuk';
}
