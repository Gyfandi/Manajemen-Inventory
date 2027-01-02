@extends('layouts.shell')
@section('title', 'Laporan Transaksi')

@section('content')
@php
    $dashboardRoute = match (Auth::user()->role) {
        'admin' => 'admin.dashboard',
        'sekretaris' => 'sekretaris.dashboard',
        'owner' => 'owner.dashboard',
        default => 'admin.dashboard',
    };
    $totalNilaiMasuk = $rows->where('jenis', 'Masuk')->sum('total_harga');
    $totalNilaiKeluar = $rows->where('jenis', 'Keluar')->sum('total_harga');
    $hasFilter = filled($mulai) || filled($sampai) || ($jenis && $jenis !== 'semua');
@endphp

<x-page-header
    title="Laporan Transaksi"
    description="Tinjau riwayat pergerakan material berdasarkan rentang tanggal dan jenis transaksi, lalu ekspor ke CSV."
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route($dashboardRoute)],
        ['label' => 'Laporan'],
    ]"
>
    <x-slot name="actions">
        <form method="GET" action="{{ route('laporan.export') }}">
            @foreach(request()->only(['mulai', 'sampai', 'jenis']) as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <button type="submit" class="ui-btn ui-btn-success">
                <x-icon name="download" class="h-4 w-4" />
                <span>Unduh CSV</span>
            </button>
        </form>
    </x-slot>
</x-page-header>

@if($errors->any())
    <x-alert type="danger" class="mb-5">
        <p class="font-semibold">Filter laporan tidak valid</p>
        <ul class="mt-1 list-disc list-inside text-xs space-y-0.5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-alert>
@endif

<!-- Filter Panel -->
<section class="ui-card p-5 mb-5" aria-label="Filter laporan">
    <form method="GET" action="{{ route('laporan.index') }}" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-end">
        <div>
            <label for="mulai" class="ui-label">Dari Tanggal</label>
            <input
                id="mulai"
                type="date"
                name="mulai"
                value="{{ old('mulai', $mulai) }}"
                @class(['ui-input', 'ui-input-error' => $errors->has('mulai')])
            >
        </div>

        <div>
            <label for="sampai" class="ui-label">Sampai Tanggal</label>
            <input
                id="sampai"
                type="date"
                name="sampai"
                value="{{ old('sampai', $sampai) }}"
                @class(['ui-input', 'ui-input-error' => $errors->has('sampai')])
            >
        </div>

        <div>
            <label for="jenis" class="ui-label">Jenis Transaksi</label>
            <select id="jenis" name="jenis" class="ui-select">
                <option value="semua" @selected($jenis === 'semua')>Semua Transaksi</option>
                <option value="masuk" @selected($jenis === 'masuk')>Barang Masuk</option>
                <option value="keluar" @selected($jenis === 'keluar')>Barang Keluar</option>
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="ui-btn ui-btn-primary flex-1 lg:flex-none">
                <x-icon name="filter" class="h-4 w-4" />
                <span>Terapkan</span>
            </button>
            <a href="{{ route('laporan.index') }}" class="ui-btn ui-btn-secondary">
                <x-icon name="reset" class="h-4 w-4" />
                <span>Reset</span>
            </a>
        </div>
    </form>
</section>

<!-- Real Computed Summary Strip -->
<section class="ui-card mb-5 overflow-hidden" aria-label="Ringkasan hasil laporan">
    <dl class="grid grid-cols-1 divide-y divide-line sm:grid-cols-3 sm:divide-y-0 sm:divide-x">
        <div class="px-5 py-4">
            <dt class="text-xs font-medium text-ink-muted">Jumlah Transaksi</dt>
            <dd class="mt-1 text-xl font-bold num text-ink">{{ number_format($rows->count(), 0, ',', '.') }}</dd>
        </div>
        <div class="px-5 py-4">
            <dt class="text-xs font-medium text-ink-muted">Total Nilai Masuk</dt>
            <dd class="mt-1 text-xl font-bold num text-green-800">Rp {{ number_format($totalNilaiMasuk, 0, ',', '.') }}</dd>
        </div>
        <div class="px-5 py-4">
            <dt class="text-xs font-medium text-ink-muted">Total Nilai Keluar</dt>
            <dd class="mt-1 text-xl font-bold num text-brand">Rp {{ number_format($totalNilaiKeluar, 0, ',', '.') }}</dd>
        </div>
    </dl>
</section>

<!-- Report Table -->
<section class="ui-card overflow-hidden">
    <div class="ui-card-header">
        <div class="flex flex-wrap items-center gap-2">
            <h2 class="text-sm font-semibold text-ink">Riwayat Transaksi</h2>
            @if($hasFilter)
                <x-badge tone="accent">Filter aktif</x-badge>
            @endif
        </div>
        <span class="text-xs font-medium text-ink-muted num">{{ $rows->count() }} transaksi</span>
    </div>

    @if($rows->isEmpty())
        <x-empty-state
            icon="report"
            :title="$hasFilter ? 'Tidak ada transaksi yang cocok dengan filter' : 'Belum ada transaksi tercatat'"
            :description="$hasFilter ? 'Ubah rentang tanggal atau reset filter untuk melihat seluruh data transaksi.' : 'Transaksi material masuk dan keluar akan otomatis tampil di halaman laporan ini.'"
            :actionHref="$hasFilter ? route('laporan.index') : null"
            :actionLabel="$hasFilter ? 'Reset Filter' : null"
        />
    @else
        <div class="ui-table-wrap">
            <table class="ui-table min-w-[920px]">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Kode</th>
                        <th>Material</th>
                        <th class="text-right">Jumlah</th>
                        <th class="text-right">Harga Satuan</th>
                        <th class="text-right">Total</th>
                        <th>Pengguna</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $row)
                        <tr>
                            <td class="whitespace-nowrap num text-ink-muted">{{ \Illuminate\Support\Carbon::parse($row['tanggal'])->translatedFormat('d M Y') }}</td>
                            <td>
                                @if($row['jenis'] === 'Masuk')
                                    <x-badge tone="success">Masuk</x-badge>
                                @else
                                    <x-badge tone="brand">Keluar</x-badge>
                                @endif
                            </td>
                            <td class="whitespace-nowrap num text-xs font-medium text-ink-muted">{{ $row['kode'] }}</td>
                            <td class="font-medium text-ink">{{ $row['material'] }}</td>
                            <td class="whitespace-nowrap text-right num">{{ number_format($row['jumlah'], 0, ',', '.') }} {{ $row['satuan'] }}</td>
                            <td class="whitespace-nowrap text-right num text-ink-muted">Rp {{ number_format($row['harga_satuan'], 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap text-right num font-semibold text-ink">Rp {{ number_format($row['total_harga'], 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap text-ink-muted">{{ $row['pengguna'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
