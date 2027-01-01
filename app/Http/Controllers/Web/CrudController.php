<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Material;
use App\Models\Supplier;
use Illuminate\Http\Request;

// Halaman web CRUD. Validasi dan aturan stok memakai controller API yang sudah ada.
abstract class CrudController extends Controller
{
    protected string $api;      // controller API
    protected string $model;
    protected string $route;    // prefix nama route
    protected string $judul;
    protected array $relasi = [];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $query = $this->model::query()->with($this->relasi)->latest('id');

        if ($search !== '') {
            $this->cari($query, "%{$search}%");
        }

        return view('panel.index', $this->data([
            'items' => $query->paginate(10)->withQueryString(),
            'search' => $search,
        ]));
    }

    public function create()
    {
        return view('panel.form', $this->data(['item' => null]));
    }

    public function edit(int $id)
    {
        return view('panel.form', $this->data(['item' => $this->model::findOrFail($id)]));
    }

    public function store(Request $request)
    {
        return $this->selesai(app($this->api)->store($request));
    }

    protected function selesai($response)
    {
        $pesan = $response->getData()->message;

        return redirect()->route("{$this->route}.index")
            ->with($response->isSuccessful() ? 'success' : 'error', $pesan);
    }

    private function data(array $tambahan): array
    {
        return $tambahan + [
            'route' => $this->route,
            'judul' => $this->judul,
            'kolom' => $this->kolom(),
            'fields' => $this->fields(),
        ];
    }

    protected function opsiMaterial(): array
    {
        return Material::orderBy('nama_material')->get()
            ->mapWithKeys(fn ($m) => [$m->id => "{$m->kode_material} - {$m->nama_material} (stok {$m->stok} {$m->satuan})"])
            ->all();
    }

    protected function opsiKategori(): array
    {
        return Category::orderBy('nama_kategori')->pluck('nama_kategori', 'id')->all();
    }

    protected function opsiSupplier(): array
    {
        return Supplier::orderBy('nama_supplier')->pluck('nama_supplier', 'id')->all();
    }

    abstract protected function cari($query, string $kata): void;

    /** @return array<string, string> [judul kolom => atribut, boleh pakai titik] */
    abstract protected function kolom(): array;

    /** @return array<string, array> [nama input => [label, tipe, wajib, opsi]] */
    abstract protected function fields(): array;
}
