<?php

namespace App\Http\Controllers\Api;

use App\Models\MaterialKeluar;

class MaterialKeluarController extends TransaksiController
{
    protected string $model = MaterialKeluar::class;

    protected int $arah = -1;

    protected string $label = 'Material keluar';
}
