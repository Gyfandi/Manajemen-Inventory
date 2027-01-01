@extends('panel.layout')
@section('title', $judul)

@section('content')
@php
    $dashboardRoute = Auth::user()->role === 'admin' ? 'admin.dashboard' : 'sekretaris.dashboard';
    $currencyAttrs = ['harga_satuan', 'total_harga'];
    $numberAttrs = ['jumlah'];
    $totalText = method_exists($items, 'total') ? $items->total() : $items->count();
@endphp

<x-page-header
    :title="$judul"
    description="Kelola data {{ mb_strtolower($judul) }} gudang dengan pencarian, validasi, dan pembaruan instan."
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route($dashboardRoute)],
        ['label' => $judul],
    ]"
>
    <x-slot name="actions">
        <a href="{{ route("$route.create") }}" class="ui-btn ui-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            <span>Tambah {{ $judul }}</span>
        </a>
    </x-slot>
</x-page-header>

@if (session('errors') && session('errors')->any())
    <x-alert type="danger" class="mb-5">
        {{ session('errors')->first() }}
    </x-alert>
@endif

<!-- Search Toolbar -->
<section class="ui-card p-4 mb-5" aria-label="Pencarian {{ mb_strtolower($judul) }}">
    <form method="GET" action="{{ route("$route.index") }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
        <div class="flex-1">
            <label for="search" class="ui-label">Cari {{ $judul }}</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-ink-subtle" aria-hidden="true">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input
                    id="search"
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    class="ui-input pl-9"
                    placeholder="Ketik kata kunci pencarian..."
                >
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="submit" class="ui-btn ui-btn-outline flex-1 sm:flex-none">
                <x-icon name="search" class="h-4 w-4" />
                <span>Cari</span>
            </button>
            @if ($search !== '')
                <a href="{{ route("$route.index") }}" class="ui-btn ui-btn-secondary">
                    <x-icon name="reset" class="h-4 w-4" />
                    <span>Reset</span>
                </a>
            @endif
        </div>
    </form>
</section>

<!-- Data Table -->
<section class="ui-card overflow-hidden">
    <div class="ui-card-header">
        <div class="flex flex-wrap items-center gap-2">
            <h2 class="text-sm font-semibold text-ink">Daftar {{ $judul }}</h2>
            @if ($search !== '')
                <x-badge tone="accent">Filter: "{{ $search }}"</x-badge>
            @endif
        </div>
        <span class="text-xs font-medium text-ink-muted num">{{ number_format($totalText, 0, ',', '.') }} data</span>
    </div>

    @if ($items->isEmpty())
        <x-empty-state
            icon="box"
            :title="$search !== '' ? 'Data ' . mb_strtolower($judul) . ' tidak ditemukan' : 'Belum ada data ' . mb_strtolower($judul)"
            :description="$search !== '' ? 'Tidak ada hasil untuk kata kunci ' . $search . '. Coba kata kunci lain atau reset filter.' : 'Tambahkan data ' . mb_strtolower($judul) . ' pertama untuk mulai mencatat inventaris.'"
            :actionHref="$search !== '' ? route($route . '.index') : route($route . '.create')"
            :actionLabel="$search !== '' ? 'Reset Pencarian' : 'Tambah ' . $judul"
        />
    @else
        <div class="ui-table-wrap">
            <table class="ui-table min-w-[720px]">
                <thead>
                    <tr>
                        <th class="w-14">No</th>
                        @foreach ($kolom as $label => $atribut)
                            <th @class(['text-right' => in_array($atribut, array_merge($currencyAttrs, $numberAttrs, ['stok']), true)])>{{ $label }}</th>
                        @endforeach
                        <th class="w-36 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td class="num text-ink-muted">{{ $items->firstItem() + $loop->index }}</td>
                            @foreach ($kolom as $atribut)
                                @php($val = data_get($item, $atribut))
                                @if ($atribut === 'stok')
                                    <td class="text-right whitespace-nowrap">
                                        @if ($val === null)
                                            <span class="text-ink-muted">-</span>
                                        @elseif ($val == 0)
                                            <x-badge tone="danger" class="num">{{ number_format($val, 0, ',', '.') }}</x-badge>
                                        @elseif ($val <= 5)
                                            <x-badge tone="warning" class="num">{{ number_format($val, 0, ',', '.') }}</x-badge>
                                        @else
                                            <span class="num font-semibold text-ink">{{ number_format($val, 0, ',', '.') }}</span>
                                        @endif
                                    </td>
                                @elseif (in_array($atribut, $currencyAttrs, true))
                                    <td class="text-right whitespace-nowrap num {{ $atribut === 'total_harga' ? 'font-semibold text-ink' : 'text-ink-muted' }}">
                                        {{ $val !== null ? 'Rp ' . number_format((float) $val, 0, ',', '.') : '-' }}
                                    </td>
                                @elseif (in_array($atribut, $numberAttrs, true))
                                    <td class="text-right whitespace-nowrap num font-medium text-ink">
                                        {{ $val !== null ? number_format((float) $val, 0, ',', '.') : '-' }}
                                    </td>
                                @elseif ($atribut === 'kode_material')
                                    <td class="whitespace-nowrap num text-xs font-semibold text-brand">{{ $val ?? '-' }}</td>
                                @elseif ($atribut === 'tanggal')
                                    <td class="whitespace-nowrap num text-ink-muted">{{ $val ? \Illuminate\Support\Carbon::parse($val)->format('d M Y') : '-' }}</td>
                                @elseif (in_array($atribut, ['nama_material', 'nama_kategori', 'material.nama_material'], true))
                                    <td class="font-medium text-ink">{{ $val ?? '-' }}</td>
                                @else
                                    <td class="text-ink-muted max-w-[260px] truncate" title="{{ $val }}">{{ $val ?? '-' }}</td>
                                @endif
                            @endforeach
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a
                                        href="{{ route("$route.edit", $item->id) }}"
                                        class="ui-btn-sm ui-btn-warning-outline"
                                        title="Edit {{ $judul }}"
                                        aria-label="Edit data {{ $loop->iteration }}"
                                    >
                                        <x-icon name="edit" class="h-3.5 w-3.5" />
                                        <span>Edit</span>
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ route("$route.destroy", $item->id) }}"
                                        class="inline"
                                        data-confirm="Yakin ingin menghapus data {{ mb_strtolower($judul) }} ini? Tindakan ini dapat memengaruhi stok atau relasi terkait."
                                        data-confirm-title="Hapus {{ $judul }}"
                                        data-confirm-label="Ya, Hapus"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="ui-btn-sm ui-btn-danger-outline"
                                            title="Hapus {{ $judul }}"
                                            aria-label="Hapus data {{ $loop->iteration }}"
                                        >
                                            <x-icon name="trash" class="h-3.5 w-3.5" />
                                            <span class="sr-only sm:not-sr-only">Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($items->hasPages())
        <div class="border-t border-line bg-surface px-5 py-3.5">
            {{ $items->links() }}
        </div>
    @endif
</section>
@endsection
