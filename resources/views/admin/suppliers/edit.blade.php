@extends('layouts.shell')
@section('title', 'Edit Supplier')

@section('content')
<x-page-header
    title="Edit Data Supplier"
    :description="'Perbarui informasi kontak dan alamat untuk ' . $supplier->nama_supplier . '.'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Supplier', 'url' => route('admin.suppliers.index')],
        ['label' => $supplier->nama_supplier, 'url' => route('admin.suppliers.show', $supplier->id)],
        ['label' => 'Edit'],
    ]"
>
    <x-slot name="actions">
        <a href="{{ route('admin.suppliers.show', $supplier->id) }}" class="ui-btn ui-btn-secondary">
            <x-icon name="eye" class="h-4 w-4" />
            <span>Lihat Detail</span>
        </a>
        <a href="{{ route('admin.suppliers.index') }}" class="ui-btn ui-btn-secondary">
            <x-icon name="arrow-left" class="h-4 w-4" />
            <span>Kembali</span>
        </a>
    </x-slot>
</x-page-header>

@if($errors->any())
    <x-alert type="danger" class="mb-5">
        <p class="font-semibold">Update gagal. Data tidak valid:</p>
        <ul class="mt-1 list-disc list-inside text-xs space-y-0.5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-alert>
@endif

<section class="ui-card max-w-3xl overflow-hidden">
    <div class="ui-card-header">
        <h2 class="text-sm font-semibold text-ink">Formulir Update Supplier: {{ $supplier->nama_supplier }}</h2>
    </div>

    <form action="{{ route('admin.suppliers.update', $supplier->id) }}" method="POST" class="p-5 sm:p-6" data-loading>
        @csrf
        @method('PUT')

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="nama_supplier" class="ui-label">Nama Supplier <span class="text-red-700">*</span></label>
                <input id="nama_supplier" type="text" name="nama_supplier" value="{{ old('nama_supplier', $supplier->nama_supplier) }}" placeholder="Masukkan nama supplier" @class(['ui-input', 'ui-input-error' => $errors->has('nama_supplier')]) required>
                @error('nama_supplier')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="telepon" class="ui-label">Nomor Telepon</label>
                <input id="telepon" type="text" name="telepon" value="{{ old('telepon', $supplier->telepon) }}" placeholder="Contoh: 0812-3456-7890" @class(['ui-input num', 'ui-input-error' => $errors->has('telepon')])>
                @error('telepon')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email" class="ui-label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $supplier->email) }}" placeholder="supplier@domain.com" @class(['ui-input', 'ui-input-error' => $errors->has('email')])>
                @error('email')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="sm:col-span-2">
                <label for="kontak_person" class="ui-label">Kontak Person</label>
                <input id="kontak_person" type="text" name="kontak_person" value="{{ old('kontak_person', $supplier->kontak_person) }}" placeholder="Nama PIC yang dapat dihubungi" @class(['ui-input', 'ui-input-error' => $errors->has('kontak_person')])>
                @error('kontak_person')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="sm:col-span-2">
                <label for="alamat" class="ui-label">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap supplier" @class(['ui-textarea', 'ui-input-error' => $errors->has('alamat')])>{{ old('alamat', $supplier->alamat) }}</textarea>
                @error('alamat')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.suppliers.index') }}" class="ui-btn ui-btn-secondary w-full sm:w-auto">Batal</a>
            <button type="submit" data-loading-text="Memperbarui..." class="ui-btn ui-btn-primary w-full sm:w-auto">
                <x-icon name="spinner" class="hidden h-4 w-4 animate-spin" data-spinner />
                <span data-label>Update Supplier</span>
            </button>
        </div>
    </form>
</section>
@endsection
