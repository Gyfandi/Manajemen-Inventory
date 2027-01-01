@extends('layouts.shell')
@section('title', 'Tambah Owner')

@section('content')
@php
    $dashboardRoute = Auth::user()->role === 'admin' ? 'admin.dashboard' : 'owner.dashboard';
@endphp

<x-page-header
    title="Tambah Owner Baru"
    description="Daftarkan profil owner perusahaan beserta akun login terkait."
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route($dashboardRoute)],
        ['label' => 'Owner', 'url' => route('owner.index')],
        ['label' => 'Tambah'],
    ]"
>
    <x-slot name="actions">
        <a href="{{ route('owner.index') }}" class="ui-btn ui-btn-secondary">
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
        <h2 class="text-sm font-semibold text-ink">Formulir Data Owner</h2>
        <span class="text-xs text-ink-muted">Kolom bertanda <span class="text-red-700 font-semibold">*</span> wajib diisi</span>
    </div>

    <form action="{{ route('owner.store') }}" method="POST" class="p-5 sm:p-6" data-loading>
        @csrf

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="nama" class="ui-label">Nama Lengkap <span class="text-red-700">*</span></label>
                <input id="nama" type="text" name="nama" value="{{ old('nama') }}" @class(['ui-input', 'ui-input-error' => $errors->has('nama')]) required>
                @error('nama')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="username" class="ui-label">Username Login <span class="text-red-700">*</span></label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" @class(['ui-input', 'ui-input-error' => $errors->has('username')]) required>
                @error('username')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email" class="ui-label">Alamat Email <span class="text-red-700">*</span></label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" @class(['ui-input', 'ui-input-error' => $errors->has('email')]) required>
                @error('email')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="no_telp" class="ui-label">Nomor Telepon <span class="text-red-700">*</span></label>
                <input id="no_telp" type="text" name="no_telp" value="{{ old('no_telp') }}" @class(['ui-input num', 'ui-input-error' => $errors->has('no_telp')]) required>
                @error('no_telp')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="jabatan" class="ui-label">Jabatan Perusahaan</label>
                <input id="jabatan" type="text" name="jabatan" value="{{ old('jabatan') }}" placeholder="Contoh: Owner, Komisaris Utama" @class(['ui-input', 'ui-input-error' => $errors->has('jabatan')])>
                @error('jabatan')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="status" class="ui-label">Status Akun <span class="text-red-700">*</span></label>
                <select id="status" name="status" @class(['ui-select', 'ui-input-error' => $errors->has('status')]) required>
                    <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
                </select>
                @error('status')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="ui-label">Password Login <span class="text-red-700">*</span></label>
                <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" @class(['ui-input', 'ui-input-error' => $errors->has('password')]) required>
                @error('password')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password_confirmation" class="ui-label">Konfirmasi Password <span class="text-red-700">*</span></label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="ui-input" required>
            </div>

            <div class="sm:col-span-2">
                <label for="alamat" class="ui-label">Alamat Tempat Tinggal</label>
                <textarea id="alamat" name="alamat" rows="3" @class(['ui-textarea', 'ui-input-error' => $errors->has('alamat')])>{{ old('alamat') }}</textarea>
                @error('alamat')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
            <button type="reset" class="ui-btn ui-btn-secondary w-full sm:w-auto">Reset</button>
            <button type="submit" data-loading-text="Menyimpan..." class="ui-btn ui-btn-primary w-full sm:w-auto">
                <x-icon name="spinner" class="hidden h-4 w-4 animate-spin" data-spinner />
                <span data-label>Simpan Owner</span>
            </button>
        </div>
    </form>
</section>
@endsection
