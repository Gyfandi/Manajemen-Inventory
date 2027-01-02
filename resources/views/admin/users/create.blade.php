@extends('layouts.shell')
@section('title', 'Tambah User')

@section('content')
<x-page-header
    title="Tambah User"
    description="Buat akun pengguna baru dengan role Admin, Sekretaris, atau Owner."
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Manajemen User', 'url' => route('admin.users.index')],
        ['label' => 'Tambah'],
    ]"
>
    <x-slot name="actions">
        <a href="{{ route('admin.users.index') }}" class="ui-btn ui-btn-secondary">
            <x-icon name="arrow-left" class="h-4 w-4" />
            <span>Kembali</span>
        </a>
    </x-slot>
</x-page-header>

@if($errors->any())
    <x-alert type="danger" class="mb-5">
        <p class="font-semibold">Terdapat data yang belum valid:</p>
        <ul class="mt-1 list-disc list-inside text-xs space-y-0.5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-alert>
@endif

<section class="ui-card max-w-3xl overflow-hidden">
    <div class="ui-card-header">
        <h2 class="text-sm font-semibold text-ink">Formulir User Baru</h2>
        <span class="text-xs text-ink-muted">Semua kolom bertanda <span class="text-red-700 font-semibold">*</span> wajib diisi</span>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST" class="p-5 sm:p-6" data-loading>
        @csrf

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="ui-label">Nama Lengkap <span class="text-red-700">*</span></label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap pengguna" @class(['ui-input', 'ui-input-error' => $errors->has('name')]) required>
                @error('name')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="username" class="ui-label">Username <span class="text-red-700">*</span></label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" placeholder="Digunakan untuk login" @class(['ui-input', 'ui-input-error' => $errors->has('username')]) required>
                @error('username')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email" class="ui-label">Email <span class="text-red-700">*</span></label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@domain.com" @class(['ui-input', 'ui-input-error' => $errors->has('email')]) required>
                @error('email')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="role" class="ui-label">Role <span class="text-red-700">*</span></label>
                <select id="role" name="role" @class(['ui-select', 'ui-input-error' => $errors->has('role')]) required>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                    <option value="sekretaris" @selected(old('role') === 'sekretaris')>Sekretaris</option>
                    <option value="owner" @selected(old('role') === 'owner')>Owner</option>
                </select>
                @error('role')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="sm:col-span-2">
                <label for="password" class="ui-label">Password <span class="text-red-700">*</span></label>
                <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" @class(['ui-input', 'ui-input-error' => $errors->has('password')]) required>
                @error('password')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.users.index') }}" class="ui-btn ui-btn-secondary w-full sm:w-auto">Batal</a>
            <button type="submit" data-loading-text="Menyimpan..." class="ui-btn ui-btn-primary w-full sm:w-auto">
                <x-icon name="spinner" class="hidden h-4 w-4 animate-spin" data-spinner />
                <span data-label>Simpan User</span>
            </button>
        </div>
    </form>
</section>
@endsection
