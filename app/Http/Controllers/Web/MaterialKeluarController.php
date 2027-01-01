<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Api\MaterialKeluarController as Api;
use App\Models\MaterialKeluar;

class MaterialKeluarController extends TransaksiController
{
    protected string $api = Api::class;
    protected string $model = MaterialKeluar::class;
    protected string $route = 'web.material-keluar';
    protected string $judul = 'Material Keluar';
}
