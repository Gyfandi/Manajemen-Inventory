@extends('layouts.shell')
@section('title', 'Detail Owner')

@section('content')
@php
    $isAdmin = Auth::user()->role === 'admin';
    $dashboardRoute = $isAdmin ? 'admin.dashboard' : 'owner.dashboard';
    $backUrl = $isAdmin ? route('owner.index') : route('owner.dashboard');
    $backLabel = $isAdmin ? 'Kembali ke Daftar' : 'Kembali ke Dashboard';
@endphp

<x-page-header
    :title="$owner->nama"
    description="Informasi profil owner dan audit trail keamanan akun."
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route($dashboardRoute)],
        ['label' => 'Owner', 'url' => route('owner.index')],
        ['label' => 'Detail'],
    ]"
>
    <x-slot name="actions">
        <a href="{{ $backUrl }}" class="ui-btn ui-btn-secondary">
            <x-icon name="arrow-left" class="h-4 w-4" />
            <span>{{ $backLabel }}</span>
        </a>
        @if($isAdmin || Auth::user()->id === $owner->user_id)
            <a href="{{ route('owner.edit', $owner->id) }}" class="ui-btn ui-btn-warning-outline">
                <x-icon name="edit" class="h-4 w-4" />
                <span>Edit Data Owner</span>
            </a>
        @endif
    </x-slot>
</x-page-header>

<div class="grid gap-6 lg:grid-cols-12">
    <section class="ui-card lg:col-span-7 overflow-hidden">
        <div class="ui-card-header">
            <h2 class="text-sm font-semibold text-ink">Informasi Profil</h2>
            @if($owner->status === 'aktif')
                <x-badge tone="success">Aktif</x-badge>
            @else
                <x-badge tone="danger">Nonaktif</x-badge>
            @endif
        </div>
        <dl class="divide-y divide-line text-sm">
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-ink-muted">ID Owner</dt>
                <dd class="num text-ink sm:col-span-2">#{{ $owner->id }}</dd>
            </div>
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-ink-muted">Nama Lengkap</dt>
                <dd class="font-semibold text-ink sm:col-span-2">{{ $owner->nama }}</dd>
            </div>
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-ink-muted">Username Login</dt>
                <dd class="num text-xs font-semibold text-brand sm:col-span-2">{{ $owner->username }}</dd>
            </div>
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-ink-muted">Alamat Email</dt>
                <dd class="text-ink sm:col-span-2">
                    <a href="mailto:{{ $owner->email }}" class="text-accent hover:underline">{{ $owner->email }}</a>
                </dd>
            </div>
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-ink-muted">Nomor Telepon</dt>
                <dd class="num text-ink sm:col-span-2">{{ $owner->no_telp }}</dd>
            </div>
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-ink-muted">Jabatan</dt>
                <dd class="sm:col-span-2">
                    <x-badge tone="accent">{{ $owner->jabatan ?? '-' }}</x-badge>
                </dd>
            </div>
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-ink-muted">Alamat Rumah</dt>
                <dd class="text-ink sm:col-span-2">{{ $owner->alamat ?? '-' }}</dd>
            </div>
        </dl>
    </section>

    <section class="ui-card lg:col-span-5 overflow-hidden self-start">
        <div class="ui-card-header">
            <h2 class="text-sm font-semibold text-ink inline-flex items-center gap-2">
                <x-icon name="shield" class="h-4 w-4 text-accent" />
                <span>Audit Trail &amp; Log</span>
            </h2>
        </div>
        <dl class="divide-y divide-line text-sm">
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-2 sm:gap-4">
                <dt class="font-medium text-ink-muted">Dibuat Pada</dt>
                <dd class="num text-ink">{{ $owner->created_at->translatedFormat('d F Y H:i:s') }}</dd>
            </div>
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-2 sm:gap-4">
                <dt class="font-medium text-ink-muted">Dibuat Oleh</dt>
                <dd class="text-ink">{{ $owner->creator->name ?? 'System Seeder / Default' }}</dd>
            </div>
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-2 sm:gap-4">
                <dt class="font-medium text-ink-muted">Terakhir Diupdate</dt>
                <dd class="num text-ink">{{ $owner->updated_at->translatedFormat('d F Y H:i:s') }}</dd>
            </div>
            <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-2 sm:gap-4">
                <dt class="font-medium text-ink-muted">Diupdate Oleh</dt>
                <dd class="text-ink">{{ $owner->updater->name ?? 'System Seeder / Default' }}</dd>
            </div>
        </dl>
        <div class="border-t border-line bg-subtle px-5 py-3 text-xs leading-5 text-ink-muted inline-flex items-start gap-2 w-full">
            <x-icon name="info" class="h-4 w-4 mt-0.5 text-accent shrink-0" />
            <span>Data ini tercatat otomatis oleh sistem untuk keperluan audit keamanan data Inventory Gudang.</span>
        </div>
    </section>
</div>
@endsection
