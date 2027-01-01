<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Api\CategoryController as Api;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends CrudController
{
    protected string $api = Api::class;
    protected string $model = Category::class;
    protected string $route = 'web.kategori';
    protected string $judul = 'Kategori';

    public function update(Request $request, Category $kategori)
    {
        return $this->selesai(app($this->api)->update($request, $kategori));
    }

    public function destroy(Category $kategori)
    {
        return $this->selesai(app($this->api)->destroy($kategori));
    }

    protected function cari($query, string $kata): void
    {
        $query->where('nama_kategori', 'like', $kata);
    }

    protected function kolom(): array
    {
        return ['Nama Kategori' => 'nama_kategori', 'Deskripsi' => 'deskripsi'];
    }

    protected function fields(): array
    {
        return [
            'nama_kategori' => ['Nama Kategori', 'text', true],
            'deskripsi' => ['Deskripsi', 'textarea', false],
        ];
    }
}
