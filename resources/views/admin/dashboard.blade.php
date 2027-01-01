@extends('layouts.shell')
@section('title', 'Dashboard Admin')

@section('content')
<x-page-header
    title="Dashboard Admin"
    description="Ringkasan inventaris, nilai transaksi bulan berjalan, dan aktivitas terbaru gudang."
    :breadcrumbs="[['label' => 'Dashboard']]"
>
    <x-slot name="actions">
        <a href="{{ route('web.material-masuk.create') }}" class="ui-btn ui-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            <span>Catat Material Masuk</span>
        </a>
        <a href="{{ route('laporan.index') }}" class="ui-btn ui-btn-secondary">
            <x-icon name="report" class="h-4 w-4" />
            <span>Buka Laporan</span>
        </a>
    </x-slot>
</x-page-header>

@if($stokMenipis->isNotEmpty())
    <x-alert type="warning" class="mb-6" :dismissible="false">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <span>
                Terdapat <strong class="font-semibold">{{ $stokMenipis->count() }} material</strong> dengan stok menipis (5 unit atau kurang) yang perlu segera diperhatikan.
            </span>
            <a href="{{ route('web.material.index') }}" class="font-semibold text-amber-900 underline underline-offset-2 hover:text-amber-950 shrink-0">
                Periksa stok material
            </a>
        </div>
    </x-alert>
@endif

<!-- Primary financial metrics (wider hierarchy) -->
<div class="grid gap-4 md:grid-cols-2">
    <x-stat-card
        label="Nilai Barang Masuk Bulan Ini"
        :value="'Rp ' . number_format($masukBulanIni, 0, ',', '.')"
        :meta="'Periode ' . now()->translatedFormat('F Y')"
        icon="masuk"
        tone="success"
        size="lg"
    />
    <x-stat-card
        label="Nilai Barang Keluar Bulan Ini"
        :value="'Rp ' . number_format($keluarBulanIni, 0, ',', '.')"
        :meta="'Periode ' . now()->translatedFormat('F Y')"
        icon="keluar"
        tone="brand"
        size="lg"
    />
</div>

<!-- Operational counts strip (structured, avoids cluttered identical card grid) -->
<section class="ui-card mt-4 overflow-hidden" aria-label="Ringkasan data master dan stok">
    <dl class="grid grid-cols-2 divide-y divide-line sm:grid-cols-3 sm:divide-y-0 lg:grid-cols-5 lg:divide-x">
        <div class="px-5 py-4">
            <dt class="text-xs font-medium text-ink-muted">Total Stok Unit</dt>
            <dd class="mt-1.5 text-xl font-bold num text-ink">{{ number_format($totalStok, 0, ',', '.') }}</dd>
        </div>
        <div class="px-5 py-4 border-l border-line sm:border-l">
            <dt class="text-xs font-medium text-ink-muted">Total Material</dt>
            <dd class="mt-1.5 text-xl font-bold num text-ink">
                <a href="{{ route('web.material.index') }}" class="hover:text-accent hover:underline">{{ number_format($totalMaterial, 0, ',', '.') }}</a>
            </dd>
        </div>
        <div class="px-5 py-4 sm:border-l sm:border-line">
            <dt class="text-xs font-medium text-ink-muted">Total Kategori</dt>
            <dd class="mt-1.5 text-xl font-bold num text-ink">
                <a href="{{ route('web.kategori.index') }}" class="hover:text-accent hover:underline">{{ number_format($totalKategori, 0, ',', '.') }}</a>
            </dd>
        </div>
        <div class="px-5 py-4 border-l border-line">
            <dt class="text-xs font-medium text-ink-muted">Total Supplier</dt>
            <dd class="mt-1.5 text-xl font-bold num text-ink">
                <a href="{{ route('admin.suppliers.index') }}" class="hover:text-accent hover:underline">{{ number_format($totalSupplier, 0, ',', '.') }}</a>
            </dd>
        </div>
        <div class="col-span-2 px-5 py-4 sm:col-span-1 lg:border-l lg:border-line">
            <dt class="text-xs font-medium text-ink-muted">Total Pengguna</dt>
            <dd class="mt-1.5 text-xl font-bold num text-ink">
                <a href="{{ route('admin.users.index') }}" class="hover:text-accent hover:underline">{{ number_format($totalUser, 0, ',', '.') }}</a>
            </dd>
        </div>
    </dl>
</section>

<!-- Detail Panels (asymmetric 7/5 rhythm) -->
<div class="mt-6 grid gap-6 xl:grid-cols-12">
    <section class="ui-card xl:col-span-7 overflow-hidden">
        <div class="ui-card-header">
            <h2 class="text-base font-semibold text-ink">Aktivitas Transaksi Terbaru</h2>
            <a href="{{ route('laporan.index') }}" class="text-xs font-semibold text-accent hover:text-accent-hover hover:underline">
                Lihat semua laporan
            </a>
        </div>

        @if($transaksiTerbaru->isEmpty())
            <x-empty-state
                icon="report"
                title="Belum ada transaksi tercatat"
                description="Transaksi material masuk atau keluar yang Anda simpan akan muncul di sini."
                :actionHref="route('web.material-masuk.create')"
                actionLabel="Catat Transaksi Pertama"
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
                                <td class="whitespace-nowrap num text-ink-muted">{{ \Illuminate\Support\Carbon::parse($row['tanggal'])->format('d M Y') }}</td>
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
            <a href="{{ route('web.material.index') }}" class="text-xs font-semibold text-accent hover:text-accent-hover hover:underline">
                Kelola material
            </a>
        </div>

        @if($stokMenipis->isEmpty())
            <x-empty-state
                icon="check-circle"
                title="Semua stok dalam batas aman"
                description="Tidak ada material dengan sisa stok 5 unit atau kurang saat ini."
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
