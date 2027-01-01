<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Api\MaterialMasukController as Api;
use App\Models\MaterialMasuk;

class MaterialMasukController extends TransaksiController
{
    protected string $api = Api::class;
    protected string $model = MaterialMasuk::class;
    protected string $route = 'web.material-masuk';
    protected string $judul = 'Material Masuk';
}
