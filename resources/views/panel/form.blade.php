@extends('panel.layout')
@section('title', ($item ? 'Edit ' : 'Tambah ') . $judul)

@section('content')
@php
    $dashboardRoute = Auth::user()->role === 'admin' ? 'admin.dashboard' : 'sekretaris.dashboard';
    $modeLabel = $item ? 'Edit' : 'Tambah';
    $isTransaksi = in_array($route, ['web.material-masuk', 'web.material-keluar'], true);
@endphp

<x-page-header
    :title="$modeLabel . ' ' . $judul"
    :description="$item ? 'Perbarui informasi ' . mb_strtolower($judul) . ' lalu simpan perubahan.' : 'Lengkapi formulir berikut untuk menambahkan data ' . mb_strtolower($judul) . ' baru.'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route($dashboardRoute)],
        ['label' => $judul, 'url' => route($route . '.index')],
        ['label' => $modeLabel],
    ]"
>
    <x-slot name="actions">
        <a href="{{ route("$route.index") }}" class="ui-btn ui-btn-secondary">
            <x-icon name="arrow-left" class="h-4 w-4" />
            <span>Kembali</span>
        </a>
    </x-slot>
</x-page-header>

@if ($errors->any())
    <x-alert type="danger" class="mb-5">
        <p class="font-semibold">Terdapat data yang belum valid:</p>
        <ul class="mt-1 list-disc list-inside text-xs space-y-0.5">
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    </x-alert>
@endif

<section class="ui-card max-w-3xl overflow-hidden">
    <div class="ui-card-header">
        <h2 class="text-sm font-semibold text-ink">Formulir {{ $modeLabel }} {{ $judul }}</h2>
        <span class="text-xs text-ink-muted">Kolom bertanda <span class="text-red-700 font-semibold">*</span> wajib diisi</span>
    </div>

    <form
        method="POST"
        action="{{ $item ? route("$route.update", $item->id) : route("$route.store") }}"
        class="p-5 sm:p-6"
        data-loading
    >
        @csrf
        @if ($item) @method('PUT') @endif

        @if ($isTransaksi)
            <div class="mb-5 rounded-md border border-sky-200 bg-accent-soft px-4 py-3 text-xs text-ink leading-5">
                @if ($route === 'web.material-masuk')
                    Stok material akan <strong>bertambah otomatis</strong> dan total harga dihitung di server berdasarkan jumlah dikali harga satuan.
                @else
                    Stok material akan <strong>berkurang otomatis</strong> setelah divalidasi tidak melebihi stok tersedia. Kosongkan harga satuan untuk memakai harga masuk terakhir.
                @endif
            </div>
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            @foreach ($fields as $nama => $field)
                @php([$label, $tipe, $wajib] = $field)
                @php($defaultNilai = $tipe === 'date' ? now()->format('Y-m-d') : ($nama === 'stok' ? 0 : ''))
                @php($nilai = old($nama, $item?->$nama ?? $defaultNilai))
                @if ($tipe === 'date' && $nilai instanceof \DateTimeInterface)
                    @php($nilai = $nilai->format('Y-m-d'))
                @elseif ($tipe === 'date' && is_string($nilai) && strlen($nilai) > 10)
                    @php($nilai = substr($nilai, 0, 10))
                @endif
                @php($fullWidth = $tipe === 'textarea' || $nama === 'material_id')

                <div @class(['sm:col-span-2' => $fullWidth])>
                    <label for="{{ $nama }}" class="ui-label">
                        {{ $label }}
                        @if ($wajib)
                            <span class="text-red-700" aria-hidden="true">*</span>
                        @endif
                    </label>

                    @if ($tipe === 'select')
                        @php($opsi = $field[3])
                        @if ($nilai !== '' && $nilai !== null && ! array_key_exists((string) $nilai, $opsi))
                            @php($opsi = [(string) $nilai => (string) $nilai] + $opsi)
                        @endif
                        <select
                            id="{{ $nama }}"
                            name="{{ $nama }}"
                            @class(['ui-select', 'ui-input-error' => $errors->has($nama)])
                            @required($wajib)
                        >
                            <option value="">-- Pilih {{ $label }} --</option>
                            @foreach ($opsi as $id => $teks)
                                <option value="{{ $id }}" @selected((string) $nilai === (string) $id)>{{ $teks }}</option>
                            @endforeach
                        </select>
                    @elseif ($tipe === 'textarea')
                        <textarea
                            id="{{ $nama }}"
                            name="{{ $nama }}"
                            rows="3"
                            placeholder="Tambahkan catatan jika diperlukan..."
                            @class(['ui-textarea', 'ui-input-error' => $errors->has($nama)])
                        >{{ $nilai }}</textarea>
                    @else
                        <input
                            id="{{ $nama }}"
                            name="{{ $nama }}"
                            type="{{ $tipe }}"
                            value="{{ $nilai }}"
                            @class(['ui-input', 'num' => $tipe === 'number' || $tipe === 'date', 'ui-input-error' => $errors->has($nama)])
                            @if ($tipe === 'number') min="0" step="{{ in_array($nama, ['jumlah', 'stok'], true) ? '1' : '0.01' }}" @endif
                            @required($wajib)
                        >
                    @endif

                    @if ($nama === 'stok')
                        <p class="mt-1 text-xs text-ink-muted">Masukkan angka stok awal. Perubahan stok harian dicatat melalui Material Masuk dan Keluar.</p>
                    @endif

                    @error($nama)
                        <p class="mt-1.5 text-xs font-medium text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:items-center sm:justify-end">
            <a href="{{ route("$route.index") }}" class="ui-btn ui-btn-secondary w-full sm:w-auto">
                Batal
            </a>
            <button type="submit" data-loading-text="Menyimpan..." class="ui-btn ui-btn-primary w-full sm:w-auto">
                <x-icon name="spinner" class="hidden h-4 w-4 animate-spin" data-spinner />
                <span data-label>{{ $item ? 'Simpan Perubahan' : 'Simpan ' . $judul }}</span>
            </button>
        </div>
    </form>
</section>
@endsection
