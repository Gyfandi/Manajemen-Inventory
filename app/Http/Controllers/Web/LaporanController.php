<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\MaterialKeluar;
use App\Models\MaterialMasuk;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class LaporanController extends Controller
{
    private function transaksi(Request $request): array
    {
        $request->validate([
            'mulai' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:mulai'],
            'jenis' => ['nullable', 'in:semua,masuk,keluar'],
        ]);

        $mulai = $request->input('mulai');
        $sampai = $request->input('sampai');
        $jenis = $request->input('jenis', 'semua');
        $rows = collect();

        if ($jenis !== 'keluar') {
            $rows = $rows->concat(MaterialMasuk::with('material', 'user')
                ->when($mulai, fn ($q) => $q->whereDate('tanggal', '>=', $mulai))
                ->when($sampai, fn ($q) => $q->whereDate('tanggal', '<=', $sampai))
                ->get()->map(fn ($row) => $this->format($row, 'Masuk')));
        }

        if ($jenis !== 'masuk') {
            $rows = $rows->concat(MaterialKeluar::with('material', 'user')
                ->when($mulai, fn ($q) => $q->whereDate('tanggal', '>=', $mulai))
                ->when($sampai, fn ($q) => $q->whereDate('tanggal', '<=', $sampai))
                ->get()->map(fn ($row) => $this->format($row, 'Keluar')));
        }

        return [$rows->sortByDesc('tanggal')->values(), $mulai, $sampai, $jenis];
    }

    private function format($row, string $jenis): array
    {
        return [
            'tanggal' => \Illuminate\Support\Carbon::parse($row->tanggal)->format('Y-m-d'),
            'jenis' => $jenis,
            'kode' => $row->material?->kode_material ?? '-',
            'material' => $row->material?->nama_material ?? '-',
            'jumlah' => $row->jumlah,
            'satuan' => $row->material?->satuan ?? '-',
            'harga_satuan' => $row->harga_satuan,
            'total_harga' => $row->total_harga,
            'pengguna' => $row->user?->name ?? '-',
            'keterangan' => $row->keterangan ?? '-',
        ];
    }

    public function index(Request $request): View
    {
        [$rows, $mulai, $sampai, $jenis] = $this->transaksi($request);
        return view('laporan.index', compact('rows', 'mulai', 'sampai', 'jenis'));
    }

    public function export(Request $request): StreamedResponse
    {
        [$rows] = $this->transaksi($request);
        $filename = 'laporan-inventory-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Tanggal', 'Jenis', 'Kode Material', 'Material', 'Jumlah', 'Satuan', 'Harga Satuan', 'Total Harga', 'Pengguna', 'Keterangan'], ';');
            foreach ($rows as $row) {
                fputcsv($out, array_map(fn ($value) => is_string($value) && preg_match('/^[=+@\-\t\r]/', $value) ? "'".$value : $value, array_values($row)), ';');
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
