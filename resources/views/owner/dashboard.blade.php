@extends('layouts.shell')
@section('title', 'Dashboard Owner')

@section('content')
@php
    $totalArus = (float) $masukBulanIni + (float) $keluarBulanIni;
    $persenMasuk = $totalArus > 0 ? round(((float) $masukBulanIni / $totalArus) * 100) : 0;
    $persenKeluar = $totalArus > 0 ? 100 - $persenMasuk : 0;
@endphp

<x-page-header
    title="Ringkasan Inventory"
    description="Pantauan kondisi stok material dan nilai pergerakan barang periode {{ now()->translatedFormat('F Y') }}."
    :breadcrumbs="[['label' => 'Dashboard']]"
>
    <x-slot name="actions">
        <a href="{{ route('laporan.index') }}" class="ui-btn ui-btn-primary">
            <x-icon name="report" class="h-4 w-4" />
            <span>Buka Laporan Lengkap</span>
        </a>
        <a href="{{ route('owner.index') }}" class="ui-btn ui-btn-secondary">
            <x-icon name="owner" class="h-4 w-4" />
            <span>Data Owner</span>
        </a>
    </x-slot>
</x-page-header>

<!-- Monitoring Summary: Stock Counts + Real Monthly Flow Comparison -->
<div class="grid gap-4 lg:grid-cols-12">
    <div class="grid gap-4 sm:grid-cols-2 lg:col-span-5">
        <x-stat-card
            label="Jenis Material"
            :value="number_format($totalMaterial, 0, ',', '.')"
            meta="Item aktif tercatat"
            icon="material"
        />
        <x-stat-card
            label="Total Stok Unit"
            :value="number_format($totalStok, 0, ',', '.')"
            meta="Total unit tersedia"
            icon="box"
            tone="accent"
        />
    </div>

    <section class="ui-card p-5 lg:col-span-7 flex flex-col justify-between">
        <div class="flex flex-wrap items-start justify-between gap-2">
            <div>
                <h2 class="text-sm font-semibold text-ink">Perbandingan Nilai Masuk vs Keluar Bulan Ini</h2>
                <p class="text-xs text-ink-muted mt-0.5">Periode {{ now()->translatedFormat('F Y') }}</p>
            </div>
            <span class="text-xs font-medium text-ink-muted num">Total Rp {{ number_format($totalArus, 0, ',', '.') }}</span>
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <p class="text-xs font-medium text-ink-muted">Nilai Barang Masuk</p>
                <p class="mt-1 text-xl font-bold num text-green-800">Rp {{ number_format($masukBulanIni, 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-xs font-medium text-ink-muted">Nilai Barang Keluar</p>
                <p class="mt-1 text-xl font-bold num text-brand">Rp {{ number_format($keluarBulanIni, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="mt-4">
            <div class="flex h-2.5 w-full overflow-hidden rounded bg-subtle" role="img" aria-label="Proporsi barang masuk {{ $persenMasuk }} persen dan keluar {{ $persenKeluar }} persen">
                @if($totalArus > 0)
                    <div class="bg-green-700" style="width: {{ $persenMasuk }}%"></div>
                    <div class="bg-brand" style="width: {{ $persenKeluar }}%"></div>
                @endif
            </div>
            <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-xs text-ink-muted">
                @if($totalArus > 0)
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-sm bg-green-700" aria-hidden="true"></span>
                        Masuk <strong class="num text-ink">{{ $persenMasuk }}%</strong>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-sm bg-brand" aria-hidden="true"></span>
                        Keluar <strong class="num text-ink">{{ $persenKeluar }}%</strong>
                    </span>
                @else
                    <span>Belum ada transaksi bernilai pada bulan ini.</span>
                @endif
            </div>
        </div>
    </section>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-12">
    <section class="ui-card xl:col-span-5 overflow-hidden">
        <div class="ui-card-header">
            <div class="flex items-center gap-2">
                <h2 class="text-base font-semibold text-ink">Perlu Perhatian</h2>
                <x-badge :tone="$stokMenipis->isNotEmpty() ? 'warning' : 'success'">Stok &le; 5</x-badge>
            </div>
        </div>

        @if($stokMenipis->isEmpty())
            <x-empty-state
                icon="check-circle"
                title="Semua material memiliki stok yang cukup"
                description="Tidak ditemukan material dengan sisa stok 5 unit atau kurang."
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

    <section class="ui-card xl:col-span-7 overflow-hidden">
        <div class="ui-card-header">
            <h2 class="text-base font-semibold text-ink">Aktivitas Terbaru</h2>
            <a href="{{ route('laporan.index') }}" class="text-xs font-semibold text-accent hover:text-accent-hover hover:underline">
                Laporan lengkap
            </a>
        </div>

        @if($transaksiTerbaru->isEmpty())
            <x-empty-state
                icon="report"
                title="Belum ada transaksi tercatat"
                description="Riwayat pergerakan stok terbaru akan ditampilkan di sini."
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
</div>
@endsection
