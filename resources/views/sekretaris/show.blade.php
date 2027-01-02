@extends('layouts.shell')
@section('title', 'Detail Sekretaris')

@section('content')
<x-page-header
    :title="$secretary->nama"
    description="Detail profil akun sekretaris dan riwayat audit perubahan data."
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Sekretaris', 'url' => route('admin.secretaries.index')],
        ['label' => 'Detail'],
    ]"
>
    <x-slot name="actions">
        <a href="{{ route('admin.secretaries.index') }}" class="ui-btn ui-btn-secondary">
            <x-icon name="arrow-left" class="h-4 w-4" />
            <span>Kembali</span>
        </a>
        <a href="{{ route('admin.secretaries.edit', $secretary->id) }}" class="ui-btn ui-btn-warning-outline">
            <x-icon name="edit" class="h-4 w-4" />
            <span>Edit Data</span>
        </a>
    </x-slot>
</x-page-header>

<div class="grid gap-6 lg:grid-cols-12">
    <section class="ui-card lg:col-span-8 overflow-hidden">
        <div class="ui-card-header">
            <h2 class="text-sm font-semibold text-ink">Informasi Profil</h2>
            @if($secretary->status === 'aktif')
                <x-badge tone="success">Aktif</x-badge>
            @else
                <x-badge tone="danger">Nonaktif</x-badge>
            @endif
        </div>
        <dl class="divide-y divide-line text-sm">
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-ink-muted">ID Sekretaris</dt>
                <dd class="num text-ink sm:col-span-2">#{{ $secretary->id }}</dd>
            </div>
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-ink-muted">Nama Lengkap</dt>
                <dd class="font-semibold text-ink sm:col-span-2">{{ $secretary->nama }}</dd>
            </div>
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-ink-muted">Username</dt>
                <dd class="num text-xs font-semibold text-brand sm:col-span-2">{{ $secretary->username }}</dd>
            </div>
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-ink-muted">Email</dt>
                <dd class="text-ink sm:col-span-2">{{ $secretary->email }}</dd>
            </div>
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-ink-muted">No. Telepon</dt>
                <dd class="num text-ink sm:col-span-2">{{ $secretary->no_telp ?? '-' }}</dd>
            </div>
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-ink-muted">Alamat Rumah</dt>
                <dd class="text-ink sm:col-span-2">{{ $secretary->alamat ?? '-' }}</dd>
            </div>
        </dl>
    </section>

    <section class="ui-card lg:col-span-4 overflow-hidden self-start">
        <div class="ui-card-header">
            <h2 class="text-sm font-semibold text-ink inline-flex items-center gap-2">
                <x-icon name="clock" class="h-4 w-4 text-accent" />
                <span>Audit Trail</span>
            </h2>
        </div>
        <dl class="divide-y divide-line text-sm">
            <div class="px-5 py-3.5">
                <dt class="text-xs font-medium text-ink-muted">Dibuat Oleh</dt>
                <dd class="mt-0.5 font-medium text-ink">{{ $secretary->creator->name ?? 'System' }}</dd>
            </div>
            <div class="px-5 py-3.5">
                <dt class="text-xs font-medium text-ink-muted">Tanggal Dibuat</dt>
                <dd class="mt-0.5 num text-ink-muted">{{ $secretary->created_at->translatedFormat('d M Y, H:i:s') }}</dd>
            </div>
            <div class="px-5 py-3.5">
                <dt class="text-xs font-medium text-ink-muted">Diubah Terakhir Oleh</dt>
                <dd class="mt-0.5 font-medium text-ink">{{ $secretary->updater->name ?? 'System' }}</dd>
            </div>
            <div class="px-5 py-3.5">
                <dt class="text-xs font-medium text-ink-muted">Tanggal Diubah</dt>
                <dd class="mt-0.5 num text-ink-muted">{{ $secretary->updated_at->translatedFormat('d M Y, H:i:s') }}</dd>
            </div>
        </dl>
    </section>
</div>
@endsection
