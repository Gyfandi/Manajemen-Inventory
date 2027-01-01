@extends('layouts.shell')
@section('title', 'Manajemen User')

@section('content')
<x-page-header
    title="Manajemen User"
    description="Kelola akun pengguna yang memiliki akses ke sistem Inventory Gudang."
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Manajemen User'],
    ]"
>
    <x-slot name="actions">
        <a href="{{ route('admin.users.create') }}" class="ui-btn ui-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            <span>Tambah User</span>
        </a>
    </x-slot>
</x-page-header>

<!-- Search Toolbar -->
<section class="ui-card p-4 mb-5" aria-label="Pencarian user">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
        <div class="flex-1">
            <label for="search" class="ui-label">Cari User</label>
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
                    placeholder="Cari nama atau email pengguna..."
                >
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="submit" class="ui-btn ui-btn-outline flex-1 sm:flex-none">
                <x-icon name="search" class="h-4 w-4" />
                <span>Cari</span>
            </button>
            @if(!empty($search))
                <a href="{{ route('admin.users.index') }}" class="ui-btn ui-btn-secondary">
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
            <h2 class="text-sm font-semibold text-ink">Daftar Pengguna</h2>
            @if(!empty($search))
                <x-badge tone="accent">Filter: "{{ $search }}"</x-badge>
            @endif
        </div>
        <span class="text-xs font-medium text-ink-muted num">{{ $users->count() }} pengguna</span>
    </div>

    @if($users->isEmpty())
        <x-empty-state
            icon="users"
            :title="!empty($search) ? 'Pengguna tidak ditemukan' : 'Belum ada data pengguna'"
            :description="!empty($search) ? 'Coba kata kunci nama atau email lain.' : 'Tambahkan akun pengguna baru untuk memberi akses ke sistem.'"
            :actionHref="!empty($search) ? route('admin.users.index') : route('admin.users.create')"
            :actionLabel="!empty($search) ? 'Reset Pencarian' : 'Tambah User'"
        />
    @else
        <div class="ui-table-wrap">
            <table class="ui-table min-w-[720px]">
                <thead>
                    <tr>
                        <th class="w-14">No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="w-40 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $index => $user)
                        <tr>
                            <td class="num text-ink-muted">{{ $index + 1 }}</td>
                            <td class="font-medium text-ink">{{ $user->name }}</td>
                            <td class="num text-xs font-semibold text-brand">{{ $user->username }}</td>
                            <td class="text-ink-muted">{{ $user->email }}</td>
                            <td>
                                @if($user->role === 'admin')
                                    <x-badge tone="brand">Admin</x-badge>
                                @elseif($user->role === 'owner')
                                    <x-badge tone="accent">Owner</x-badge>
                                @else
                                    <x-badge tone="neutral">{{ ucfirst($user->role) }}</x-badge>
                                @endif
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="ui-btn-sm ui-btn-warning-outline">
                                        <x-icon name="edit" class="h-3.5 w-3.5" />
                                        <span>Edit</span>
                                    </a>
                                    <form
                                        action="{{ route('admin.users.destroy', $user->id) }}"
                                        method="POST"
                                        class="inline"
                                        data-confirm="Yakin ingin menghapus akun user {{ $user->name }} ({{ $user->username }})?"
                                        data-confirm-title="Hapus User"
                                        data-confirm-label="Ya, Hapus"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ui-btn-sm ui-btn-danger-outline">
                                            <x-icon name="trash" class="h-3.5 w-3.5" />
                                            <span>Hapus</span>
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
</section>
@endsection
