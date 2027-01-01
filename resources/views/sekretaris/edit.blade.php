@extends('layouts.shell')
@section('title', 'Edit Sekretaris')

@section('content')
<x-page-header
    title="Edit Data Sekretaris"
    :description="'Perbarui informasi profil dan status akun untuk ' . $secretary->nama . '.'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Sekretaris', 'url' => route('admin.secretaries.index')],
        ['label' => $secretary->nama, 'url' => route('admin.secretaries.show', $secretary->id)],
        ['label' => 'Edit'],
    ]"
>
    <x-slot name="actions">
        <a href="{{ route('admin.secretaries.index') }}" class="ui-btn ui-btn-secondary">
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
        <h2 class="text-sm font-semibold text-ink">Ubah Data Sekretaris: {{ $secretary->nama }}</h2>
    </div>

    <form action="{{ route('admin.secretaries.update', $secretary->id) }}" method="POST" class="p-5 sm:p-6" data-loading>
        @csrf
        @method('PUT')

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="nama" class="ui-label">Nama Lengkap <span class="text-red-700">*</span></label>
                <input id="nama" type="text" name="nama" value="{{ old('nama', $secretary->nama) }}" @class(['ui-input', 'ui-input-error' => $errors->has('nama')]) required>
                @error('nama')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="username" class="ui-label">Username Login <span class="text-red-700">*</span></label>
                <input id="username" type="text" name="username" value="{{ old('username', $secretary->username) }}" @class(['ui-input', 'ui-input-error' => $errors->has('username')]) required>
                @error('username')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email" class="ui-label">Alamat Email <span class="text-red-700">*</span></label>
                <input id="email" type="email" name="email" value="{{ old('email', $secretary->email) }}" @class(['ui-input', 'ui-input-error' => $errors->has('email')]) required>
                @error('email')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="no_telp" class="ui-label">Nomor Telepon</label>
                <input id="no_telp" type="text" name="no_telp" value="{{ old('no_telp', $secretary->no_telp) }}" @class(['ui-input num', 'ui-input-error' => $errors->has('no_telp')])>
                @error('no_telp')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="ui-label">Password Baru</label>
                <input id="password" type="password" name="password" placeholder="Kosongkan jika tidak diubah (min. 8 karakter)" @class(['ui-input', 'ui-input-error' => $errors->has('password')])>
                @error('password')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password_confirmation" class="ui-label">Konfirmasi Password Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password baru" class="ui-input">
            </div>

            <div>
                <label for="status" class="ui-label">Status Akun <span class="text-red-700">*</span></label>
                <select id="status" name="status" @class(['ui-select', 'ui-input-error' => $errors->has('status')]) required>
                    <option value="aktif" @selected(old('status', $secretary->status) === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status', $secretary->status) === 'nonaktif')>Nonaktif</option>
                </select>
                @error('status')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="sm:col-span-2">
                <label for="alamat" class="ui-label">Alamat Rumah</label>
                <textarea id="alamat" name="alamat" rows="3" @class(['ui-textarea', 'ui-input-error' => $errors->has('alamat')])>{{ old('alamat', $secretary->alamat) }}</textarea>
                @error('alamat')<p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.secretaries.index') }}" class="ui-btn ui-btn-secondary w-full sm:w-auto">Batal</a>
            <button type="submit" data-loading-text="Menyimpan..." class="ui-btn ui-btn-primary w-full sm:w-auto">
                <x-icon name="spinner" class="hidden h-4 w-4 animate-spin" data-spinner />
                <span data-label>Simpan Perubahan</span>
            </button>
        </div>
    </form>
</section>
@endsection
