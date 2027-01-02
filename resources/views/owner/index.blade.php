@extends('layouts.shell')
@section('title', 'Manajemen Owner')

@section('content')
@php
    $isAdmin = Auth::user()->role === 'admin';
    $dashboardRoute = $isAdmin ? 'admin.dashboard' : 'owner.dashboard';
@endphp

<x-page-header
    title="Manajemen Owner"
    description="Daftar profil pimpinan perusahaan dan status akun akses Inventory Gudang."
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route($dashboardRoute)],
        ['label' => 'Owner'],
    ]"
>
    @if($isAdmin)
        <x-slot name="actions">
            <a href="{{ route('owner.create') }}" class="ui-btn ui-btn-primary">
                <x-icon name="plus" class="h-4 w-4" />
                <span>Tambah Owner</span>
            </a>
        </x-slot>
    @endif
</x-page-header>

<!-- Search & Filter -->
<section class="ui-card p-4 mb-5" aria-label="Filter dan pencarian owner">
    <form action="{{ route('owner.index') }}" method="GET" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
        <div class="lg:col-span-6">
            <label for="search" class="ui-label">Cari Owner</label>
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
                    placeholder="Cari nama, username, email, atau jabatan..."
                >
            </div>
        </div>

        <div class="lg:col-span-3">
            <label for="status" class="ui-label">Status Akun</label>
            <select id="status" name="status" class="ui-select">
                <option value="">Semua Status</option>
                <option value="aktif" @selected(($status ?? '') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(($status ?? '') === 'nonaktif')>Nonaktif</option>
            </select>
        </div>

        <div class="flex items-center gap-2 lg:col-span-3">
            <button type="submit" class="ui-btn ui-btn-outline flex-1">
                <x-icon name="filter" class="h-4 w-4" />
                <span>Filter</span>
            </button>
            @if(!empty($search) || !empty($status))
                <a href="{{ route('owner.index') }}" class="ui-btn ui-btn-secondary">
                    <x-icon name="reset" class="h-4 w-4" />
                    <span>Reset</span>
                </a>
            @endif
        </div>
    </form>
</section>

<section class="ui-card overflow-hidden">
    <div class="ui-card-header">
        <h2 class="text-sm font-semibold text-ink">Daftar Owner Perusahaan</h2>
        <span class="text-xs font-medium text-ink-muted num">{{ $owners->total() }} data</span>
    </div>

    @if($owners->isEmpty())
        <x-empty-state
            icon="owner"
            :title="(!empty($search) || !empty($status)) ? 'Data owner tidak ditemukan' : 'Belum ada data owner'"
            :description="(!empty($search) || !empty($status)) ? 'Ubah kata kunci pencarian atau reset filter status.' : 'Tambahkan data owner perusahaan untuk memberi akses monitoring.'"
            :actionHref="(!empty($search) || !empty($status)) ? route('owner.index') : ($isAdmin ? route('owner.create') : null)"
            :actionLabel="(!empty($search) || !empty($status)) ? 'Reset Filter' : ($isAdmin ? 'Tambah Owner' : null)"
        />
    @else
        <div class="ui-table-wrap">
            <table class="ui-table min-w-[860px]">
                <thead>
                    <tr>
                        <th class="w-14">No</th>
                        <th>Nama Lengkap</th>
                        <th>Jabatan</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th class="w-40 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($owners as $index => $owner)
                        <tr>
                            <td class="num text-ink-muted">{{ $owners->firstItem() + $index }}</td>
                            <td class="font-medium text-ink">{{ $owner->nama }}</td>
                            <td>
                                <x-badge tone="accent">{{ $owner->jabatan ?? '-' }}</x-badge>
                            </td>
                            <td class="text-ink-muted">{{ $owner->email }}</td>
                            <td class="num text-ink-muted whitespace-nowrap">{{ $owner->no_telp }}</td>
                            <td>
                                @if($owner->status === 'aktif')
                                    <x-badge tone="success">Aktif</x-badge>
                                @else
                                    <x-badge tone="danger">Nonaktif</x-badge>
                                @endif
                            </td>
                            <td class="whitespace-nowrap num text-ink-muted">{{ $owner->created_at->translatedFormat('d M Y') }}</td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('owner.show', $owner->id) }}" class="ui-btn-icon border-line-strong bg-surface text-accent hover:bg-accent-soft" title="Lihat Detail" aria-label="Detail {{ $owner->nama }}">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </a>
                                    @if($isAdmin || Auth::user()->id === $owner->user_id)
                                        <a href="{{ route('owner.edit', $owner->id) }}" class="ui-btn-icon border-amber-300 bg-surface text-amber-800 hover:bg-amber-50" title="Edit" aria-label="Edit {{ $owner->nama }}">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </a>
                                    @endif
                                    @if($isAdmin)
                                        <form
                                            action="{{ route('owner.destroy', $owner->id) }}"
                                            method="POST"
                                            class="inline"
                                            data-confirm="Yakin ingin menghapus data owner {{ $owner->nama }}? Akun user login terkait juga akan ikut terhapus."
                                            data-confirm-title="Hapus Owner"
                                            data-confirm-label="Ya, Hapus"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ui-btn-icon border-red-200 bg-surface text-red-700 hover:bg-red-50" title="Hapus" aria-label="Hapus {{ $owner->nama }}">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if($owners->hasPages())
        <div class="border-t border-line bg-surface px-5 py-3.5">
            {{ $owners->links() }}
        </div>
    @endif
</section>
@endsection
