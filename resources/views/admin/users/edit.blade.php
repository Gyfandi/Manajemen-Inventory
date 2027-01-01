@extends('layouts.shell')
@section('title', 'Edit User')

@section('content')
<x-page-header
    title="Edit User"
    :description="'Perbarui informasi akun dan hak akses untuk ' . $user->name . '.'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Manajemen User', 'url' => route('admin.users.index')],
        ['label' => 'Edit'],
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
        <p class="font-semibold">Update gagal. Periksa kembali isian berikut:</p>
        <ul class="mt-1 list-disc list-inside text-xs space-y-0.5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-alert>
@endif

<section class="ui-card max-w-3xl overflow-hidden">
    <div class="ui-card-header">
        <h2 class="text-sm font-semibold text-ink">Formulir Edit User: {{ $user->name }}</h2>
    </div>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="p-5 sm:p-6" data-loading>
        @csrf
        @method('PUT')

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="ui-label">Nama Lengkap <span class="text-red-700">*</span></label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" @class(['ui-input', 'ui-input-error' => $errors->has('name')]) required>
                @error('name')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="username" class="ui-label">Username <span class="text-red-700">*</span></label>
                <input id="username" type="text" name="username" value="{{ old('username', $user->username) }}" @class(['ui-input', 'ui-input-error' => $errors->has('username')]) required>
                @error('username')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email" class="ui-label">Email <span class="text-red-700">*</span></label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" @class(['ui-input', 'ui-input-error' => $errors->has('email')]) required>
                @error('email')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="role" class="ui-label">Role <span class="text-red-700">*</span></label>
                <select id="role" name="role" @class(['ui-select', 'ui-input-error' => $errors->has('role')]) required>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                    <option value="sekretaris" @selected(old('role', $user->role) === 'sekretaris')>Sekretaris</option>
                    <option value="owner" @selected(old('role', $user->role) === 'owner')>Owner</option>
                </select>
                @error('role')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="sm:col-span-2">
                <label for="password" class="ui-label">Password Baru</label>
                <input id="password" type="password" name="password" placeholder="Kosongkan jika tidak ingin mengganti password" @class(['ui-input', 'ui-input-error' => $errors->has('password')])>
                <p class="mt-1 text-xs text-ink-muted">Biarkan kosong apabila password lama tetap digunakan.</p>
                @error('password')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.users.index') }}" class="ui-btn ui-btn-secondary w-full sm:w-auto">Batal</a>
            <button type="submit" data-loading-text="Memperbarui..." class="ui-btn ui-btn-primary w-full sm:w-auto">
                <x-icon name="spinner" class="hidden h-4 w-4 animate-spin" data-spinner />
                <span data-label>Simpan Perubahan</span>
            </button>
        </div>
    </form>
</section>
@endsection
