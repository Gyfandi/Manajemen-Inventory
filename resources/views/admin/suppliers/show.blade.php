@extends('layouts.shell')
@section('title', 'Detail Supplier')

@section('content')
<x-page-header
    :title="$supplier->nama_supplier"
    description="Detail kontak dan riwayat pencatatan supplier."
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Supplier', 'url' => route('admin.suppliers.index')],
        ['label' => 'Detail'],
    ]"
>
    <x-slot name="actions">
        <a href="{{ route('admin.suppliers.index') }}" class="ui-btn ui-btn-secondary">
            <x-icon name="arrow-left" class="h-4 w-4" />
            <span>Kembali</span>
        </a>
        <a href="{{ route('admin.suppliers.edit', $supplier->id) }}" class="ui-btn ui-btn-warning-outline">
            <x-icon name="edit" class="h-4 w-4" />
            <span>Edit Supplier</span>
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
            <button type="submit" class="ui-btn ui-btn-danger-outline">
                <x-icon name="trash" class="h-4 w-4" />
                <span>Hapus</span>
            </button>
        </form>
    </x-slot>
</x-page-header>

<section class="ui-card max-w-3xl overflow-hidden">
    <div class="ui-card-header">
        <h2 class="text-sm font-semibold text-ink">Informasi Supplier</h2>
        <span class="text-xs text-ink-muted num">ID #{{ $supplier->id }}</span>
    </div>
    <dl class="divide-y divide-line text-sm">
        <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
            <dt class="font-medium text-ink-muted">Nama Supplier</dt>
            <dd class="font-semibold text-ink sm:col-span-2">{{ $supplier->nama_supplier }}</dd>
        </div>
        <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
            <dt class="font-medium text-ink-muted">Telepon</dt>
            <dd class="num text-ink sm:col-span-2">{{ $supplier->telepon ?? '-' }}</dd>
        </div>
        <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
            <dt class="font-medium text-ink-muted">Email</dt>
            <dd class="text-ink sm:col-span-2">
                @if($supplier->email)
                    <a href="mailto:{{ $supplier->email }}" class="text-accent hover:underline">{{ $supplier->email }}</a>
                @else
                    -
                @endif
            </dd>
        </div>
        <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
            <dt class="font-medium text-ink-muted">Kontak Person</dt>
            <dd class="text-ink sm:col-span-2">{{ $supplier->kontak_person ?? '-' }}</dd>
        </div>
        <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
            <dt class="font-medium text-ink-muted">Alamat</dt>
            <dd class="text-ink sm:col-span-2">{{ $supplier->alamat ?? '-' }}</dd>
        </div>
        <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
            <dt class="font-medium text-ink-muted">Dibuat Pada</dt>
            <dd class="num text-ink-muted sm:col-span-2">{{ $supplier->created_at->format('d M Y, H:i') }}</dd>
        </div>
        <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-3 sm:gap-4">
            <dt class="font-medium text-ink-muted">Diperbarui Pada</dt>
            <dd class="num text-ink-muted sm:col-span-2">{{ $supplier->updated_at->format('d M Y, H:i') }}</dd>
        </div>
    </dl>
</section>
@endsection
