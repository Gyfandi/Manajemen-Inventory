@extends('layouts.shell')
@section('title', 'Dashboard Sekretaris')

@section('content')
<x-page-header
    title="Dashboard Sekretaris"
    description="Catat transaksi harian material masuk/keluar dan pantau ketersediaan stok gudang."
    :breadcrumbs="[['label' => 'Dashboard']]"
/>

<!-- Quick Operational Actions (Workflow-first for Sekretaris) -->
<section class="ui-card p-4 sm:p-5 mb-6" aria-label="Aksi cepat transaksi">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-sm font-semibold text-ink">Aksi Cepat Transaksi</h2>
            <p class="text-xs text-ink-muted mt-0.5">Pilih jenis pergerakan barang untuk mencatat transaksi baru.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('web.material-masuk.create') }}" class="ui-btn ui-btn-primary">
                <x-icon name="masuk" class="h-4 w-4" />
                <span>Material Masuk</span>
            </a>
            <a href="{{ route('web.material-keluar.create') }}" class="ui-btn ui-btn-outline">
                <x-icon name="keluar" class="h-4 w-4" />
                <span>Material Keluar</span>
            </a>
            <a href="{{ route('laporan.index') }}" class="ui-btn ui-btn-secondary">
                <x-icon name="download" class="h-4 w-4" />
                <span>Laporan &amp; Ekspor</span>
            </a>
        </div>
    </div>
</section>

<!-- Key Metrics -->
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <x-stat-card
        label="Jenis Material"
        :value="number_format($totalMaterial, 0, ',', '.')"
        meta="Item terdaftar di gudang"
        icon="material"
    />
    <x-stat-card
        label="Total Stok Unit"
        :value="number_format($totalStok, 0, ',', '.')"
        meta="Akumulasi seluruh material"
        icon="box"
        tone="accent"
    />
    <x-stat-card
        label="Nilai Masuk Bulan Ini"
        :value="'Rp ' . number_format($masukBulanIni, 0, ',', '.')"
        :meta="now()->translatedFormat('F Y')"
        icon="masuk"
        tone="success"
        size="sm"
    />
    <x-stat-card
        label="Nilai Keluar Bulan Ini"
        :value="'Rp ' . number_format($keluarBulanIni, 0, ',', '.')"
        :meta="now()->translatedFormat('F Y')"
        icon="keluar"
        tone="brand"
        size="sm"
    />
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-12">
    <section class="ui-card xl:col-span-7 overflow-hidden">
        <div class="ui-card-header">
            <h2 class="text-base font-semibold text-ink">Transaksi Terbaru</h2>
            <a href="{{ route('laporan.index') }}" class="text-xs font-semibold text-accent hover:text-accent-hover hover:underline">
                Lihat laporan
            </a>
        </div>

        @if($transaksiTerbaru->isEmpty())
            <x-empty-state
                icon="report"
                title="Belum ada transaksi tercatat"
                description="Mulai catat material masuk atau keluar melalui tombol di atas."
                :actionHref="route('web.material-masuk.create')"
                actionLabel="Catat Material Masuk"
            />
        @else
            <div class="ui-table-wrap">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Material</th>
                            <th class="text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksiTerbaru as $row)
                            <tr>
                                <td class="whitespace-nowrap num text-ink-muted">{{ \Illuminate\Support\Carbon::parse($row['tanggal'])->translatedFormat('d M Y') }}</td>
                                <td>
                                    @if($row['jenis'] === 'Masuk')
                                        <x-badge tone="success">Masuk</x-badge>
                                    @else
                                        <x-badge tone="brand">Keluar</x-badge>
                                    @endif
                                </td>
                                <td class="font-medium text-ink">{{ $row['material'] }}</td>
                                <td class="text-right num font-semibold text-ink">{{ number_format($row['jumlah'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="ui-card xl:col-span-5 overflow-hidden">
        <div class="ui-card-header">
            <div class="flex items-center gap-2">
                <h2 class="text-base font-semibold text-ink">Stok Menipis</h2>
                <x-badge :tone="$stokMenipis->isNotEmpty() ? 'warning' : 'success'">&le; 5 unit</x-badge>
            </div>
            <a href="{{ route('web.material-masuk.index') }}" class="text-xs font-semibold text-accent hover:text-accent-hover hover:underline">
                Restock masuk
            </a>
        </div>

        @if($stokMenipis->isEmpty())
            <x-empty-state
                icon="check-circle"
                title="Tidak ada stok menipis"
                description="Seluruh material memiliki jumlah stok di atas batas minimum."
            />
        @else
            <ul class="divide-y divide-line">
                @foreach($stokMenipis as $material)
                    <li class="flex items-center justify-between gap-3 px-5 py-3.5 hover:bg-slate-50/80 transition-colors">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-ink">{{ $material->nama_material }}</p>
                            <p class="mt-0.5 text-xs text-ink-muted num">{{ $material->kode_material }}</p>
                        </div>
                        <x-badge :tone="$material->stok == 0 ? 'danger' : 'warning'" class="num shrink-0">
                            {{ number_format($material->stok, 0, ',', '.') }} {{ $material->satuan }}
                        </x-badge>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
@endsection
