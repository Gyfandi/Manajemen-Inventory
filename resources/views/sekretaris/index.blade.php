@extends('layouts.shell')
@section('title', 'Manajemen Sekretaris')

@section('content')
<x-page-header
    title="Manajemen Sekretaris"
    description="Kelola profil dan status akun sekretaris yang bertugas mencatat transaksi gudang."
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Sekretaris'],
    ]"
>
    <x-slot name="actions">
        <a href="{{ route('admin.secretaries.create') }}" class="ui-btn ui-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            <span>Tambah Sekretaris</span>
        </a>
    </x-slot>
</x-page-header>

<!-- Search & Filter -->
<section class="ui-card p-4 mb-5" aria-label="Filter dan pencarian sekretaris">
    <form action="{{ route('admin.secretaries.index') }}" method="GET" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
        <div class="lg:col-span-6">
            <label for="search" class="ui-label">Cari Sekretaris</label>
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
                    placeholder="Cari nama, username, atau email..."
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
                <a href="{{ route('admin.secretaries.index') }}" class="ui-btn ui-btn-secondary">
                    <x-icon name="reset" class="h-4 w-4" />
                    <span>Reset</span>
                </a>
            @endif
        </div>
    </form>
</section>

<section class="ui-card overflow-hidden">
    <div class="ui-card-header">
        <h2 class="text-sm font-semibold text-ink">Daftar Sekretaris</h2>
        <span class="text-xs font-medium text-ink-muted num">{{ $secretaries->total() }} data</span>
    </div>

    @if($secretaries->isEmpty())
        <x-empty-state
            icon="secretary"
            :title="(!empty($search) || !empty($status)) ? 'Data sekretaris tidak ditemukan' : 'Belum ada data sekretaris'"
            :description="(!empty($search) || !empty($status)) ? 'Coba ubah filter status atau kata kunci pencarian.' : 'Tambahkan akun sekretaris untuk mulai mengelola transaksi harian.'"
            :actionHref="(!empty($search) || !empty($status)) ? route('admin.secretaries.index') : route('admin.secretaries.create')"
            :actionLabel="(!empty($search) || !empty($status)) ? 'Reset Filter' : 'Tambah Sekretaris'"
        />
    @else
        <div class="ui-table-wrap">
            <table class="ui-table min-w-[860px]">
                <thead>
                    <tr>
                        <th class="w-14">No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th class="w-40 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($secretaries as $index => $secretary)
                        <tr>
                            <td class="num text-ink-muted">{{ $secretaries->firstItem() + $index }}</td>
                            <td class="font-medium text-ink">{{ $secretary->nama }}</td>
                            <td class="num text-xs font-semibold text-brand">{{ $secretary->username }}</td>
                            <td class="text-ink-muted">{{ $secretary->email }}</td>
                            <td class="num text-ink-muted whitespace-nowrap">{{ $secretary->no_telp ?? '-' }}</td>
                            <td>
                                @if($secretary->status === 'aktif')
                                    <x-badge tone="success">Aktif</x-badge>
                                @else
                                    <x-badge tone="danger">Nonaktif</x-badge>
                                @endif
                            </td>
                            <td class="whitespace-nowrap num text-ink-muted">{{ $secretary->created_at->translatedFormat('d M Y') }}</td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.secretaries.show', $secretary->id) }}" class="ui-btn-icon border-line-strong bg-surface text-accent hover:bg-accent-soft" title="Lihat Detail" aria-label="Detail {{ $secretary->nama }}">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </a>
                                    <a href="{{ route('admin.secretaries.edit', $secretary->id) }}" class="ui-btn-icon border-amber-300 bg-surface text-amber-800 hover:bg-amber-50" title="Edit" aria-label="Edit {{ $secretary->nama }}">
                                        <x-icon name="edit" class="h-4 w-4" />
                                    </a>
                                    <form
                                        action="{{ route('admin.secretaries.destroy', $secretary->id) }}"
                                        method="POST"
                                        class="inline"
                                        data-confirm="Yakin ingin menghapus sekretaris {{ $secretary->nama }} beserta akun login terkait?"
                                        data-confirm-title="Hapus Sekretaris"
                                        data-confirm-label="Ya, Hapus"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ui-btn-icon border-red-200 bg-surface text-red-700 hover:bg-red-50" title="Hapus" aria-label="Hapus {{ $secretary->nama }}">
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
    @endif

    @if($secretaries->hasPages())
        <div class="border-t border-line bg-surface px-5 py-3.5">
            {{ $secretaries->links() }}
        </div>
    @endif
</section>
@endsection
