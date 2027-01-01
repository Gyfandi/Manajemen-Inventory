@extends('layouts.shell')
@section('title', 'Manajemen Supplier')

@section('content')
<x-page-header
    title="Manajemen Supplier"
    description="Kelola daftar pemasok material beserta informasi kontak dan alamat."
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Supplier'],
    ]"
>
    <x-slot name="actions">
        <a href="{{ route('admin.suppliers.create') }}" class="ui-btn ui-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            <span>Tambah Supplier</span>
        </a>
    </x-slot>
</x-page-header>

<!-- Search Toolbar -->
<section class="ui-card p-4 mb-5" aria-label="Pencarian supplier">
    <form action="{{ route('admin.suppliers.index') }}" method="GET" class="flex flex-col gap-3 sm:flex-row sm:items-end">
        <div class="flex-1">
            <label for="search" class="ui-label">Cari Supplier</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-ink-subtle" aria-hidden="true">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input
                    id="search"
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    class="ui-input pl-9"
                    placeholder="Cari nama, telepon, atau email supplier..."
                >
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="submit" class="ui-btn ui-btn-outline flex-1 sm:flex-none">
                <x-icon name="search" class="h-4 w-4" />
                <span>Cari</span>
            </button>
            @if(!empty($search))
                <a href="{{ route('admin.suppliers.index') }}" class="ui-btn ui-btn-secondary">
                    <x-icon name="reset" class="h-4 w-4" />
                    <span>Reset</span>
                </a>
            @endif
        </div>
    </form>
</section>

<section class="ui-card overflow-hidden">
    <div class="ui-card-header">
        <div class="flex flex-wrap items-center gap-2">
            <h2 class="text-sm font-semibold text-ink">Daftar Supplier</h2>
            @if(!empty($search))
                <x-badge tone="accent">Filter: "{{ $search }}"</x-badge>
            @endif
        </div>
        <span class="text-xs font-medium text-ink-muted num">{{ $suppliers->total() }} data</span>
    </div>

    @if($suppliers->isEmpty())
        <x-empty-state
            icon="supplier"
            :title="!empty($search) ? 'Supplier tidak ditemukan' : 'Belum ada data supplier'"
            :description="!empty($search) ? 'Tidak ada supplier dengan kata kunci ' . $search . '. Coba kata kunci lain atau reset filter.' : 'Tambahkan data pemasok pertama untuk memudahkan pengelolaan material.'"
            :actionHref="!empty($search) ? route('admin.suppliers.index') : route('admin.suppliers.create')"
            :actionLabel="!empty($search) ? 'Reset Pencarian' : 'Tambah Supplier'"
        />
    @else
        <div class="ui-table-wrap">
            <table class="ui-table min-w-[820px]">
                <thead>
                    <tr>
                        <th class="w-14">No</th>
                        <th>Nama Supplier</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Kontak Person</th>
                        <th>Alamat</th>
                        <th class="w-40 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($suppliers as $index => $supplier)
                        <tr>
                            <td class="num text-ink-muted">{{ $suppliers->firstItem() + $index }}</td>
                            <td class="font-medium text-ink">{{ $supplier->nama_supplier }}</td>
                            <td class="num text-ink-muted whitespace-nowrap">{{ $supplier->telepon ?? '-' }}</td>
                            <td class="text-ink-muted">{{ $supplier->email ?? '-' }}</td>
                            <td class="text-ink-muted">{{ $supplier->kontak_person ?? '-' }}</td>
                            <td class="max-w-[200px] truncate text-ink-muted" title="{{ $supplier->alamat }}">{{ $supplier->alamat ?? '-' }}</td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.suppliers.show', $supplier->id) }}" class="ui-btn-icon border-line-strong bg-surface text-accent hover:bg-accent-soft" title="Lihat Detail" aria-label="Detail {{ $supplier->nama_supplier }}">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </a>
                                    <a href="{{ route('admin.suppliers.edit', $supplier->id) }}" class="ui-btn-icon border-amber-300 bg-surface text-amber-800 hover:bg-amber-50" title="Edit Supplier" aria-label="Edit {{ $supplier->nama_supplier }}">
                                        <x-icon name="edit" class="h-4 w-4" />
                                    </a>
                                    <form
                                        action="{{ route('admin.suppliers.destroy', $supplier->id) }}"
                                        method="POST"
                                        class="inline"
                                        data-confirm="Yakin ingin menghapus supplier {{ $supplier->nama_supplier }}?"
                                        data-confirm-title="Hapus Supplier"
                                        data-confirm-label="Ya, Hapus"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ui-btn-icon border-red-200 bg-surface text-red-700 hover:bg-red-50" title="Hapus Supplier" aria-label="Hapus {{ $supplier->nama_supplier }}">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($suppliers->hasPages())
            <div class="border-t border-line px-4 py-3">{{ $suppliers->links() }}</div>
        @endif
    @endif
</section>
@endsection
