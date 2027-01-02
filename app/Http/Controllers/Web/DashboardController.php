<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Material;
use App\Models\MaterialKeluar;
use App\Models\MaterialMasuk;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private function data(): array
    {
        return [
            'totalMaterial' => Material::count(),
            'jumlahMenipis' => Material::where('stok', '<=', 5)->count(),
            'stokMenipis' => Material::where('stok', '<=', 5)->orderBy('stok')->take(5)->get(),
            'totalStok' => (int) Material::sum('stok'),
            'masukBulanIni' => MaterialMasuk::whereBetween('tanggal', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])->sum('total_harga'),
            'keluarBulanIni' => MaterialKeluar::whereBetween('tanggal', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])->sum('total_harga'),
            'transaksiTerbaru' => MaterialMasuk::with('material')->latest('tanggal')->latest('id')->take(5)->get()
                ->map(fn ($row) => ['jenis' => 'Masuk', 'tanggal' => $row->tanggal, 'material' => $row->material?->nama_material ?? '-', 'jumlah' => $row->jumlah])
                ->concat(MaterialKeluar::with('material')->latest('tanggal')->latest('id')->take(5)->get()
                    ->map(fn ($row) => ['jenis' => 'Keluar', 'tanggal' => $row->tanggal, 'material' => $row->material?->nama_material ?? '-', 'jumlah' => $row->jumlah]))
                ->sortByDesc('tanggal')->take(6),
        ];
    }

    public function admin(): View
    {
        return view('admin.dashboard', $this->data() + [
            'totalUser' => User::count(),
            'totalSupplier' => Supplier::count(),
            'totalKategori' => Category::count(),
        ]);
    }

    public function sekretaris(): View
    {
        return view('sekretaris.dashboard', $this->data());
    }

    public function owner(): View
    {
        return view('owner.dashboard', $this->data());
    }
}
