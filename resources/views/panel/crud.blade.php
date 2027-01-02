@extends('panel.layout')

@php
    $f = fn (string $name, string $label, string $type = 'text', bool $required = false, array $extra = []) => compact('name', 'label', 'type', 'required') + $extra;
    $k = fn (string $label, string $key, ?string $format = null) => compact('label', 'key', 'format');

    $satuan = ['Pcs', 'Unit', 'Batang', 'Lembar', 'Meter', 'Kg', 'Gram', 'Ton', 'Sak', 'Dus', 'Box', 'Roll', 'Liter', 'Set', 'Paket', 'Pasang', 'Kaleng'];
    $material = ['url' => '/api/material-options', 'label' => ['kode_material', 'nama_material'], 'stok' => true, 'paginated' => false];
    $kolomTransaksi = [
        $k('Tanggal', 'tanggal', 'tanggal'), $k('Material', 'material.nama_material'), $k('Jumlah', 'jumlah'),
        $k('Harga Satuan', 'harga_satuan', 'rupiah'), $k('Total', 'total_harga', 'rupiah'), $k('Keterangan', 'keterangan'),
    ];
    $fieldTransaksi = fn (bool $keluar) => [
        $f('material_id', 'Material', 'select', true, ['source' => $material]),
        $f('tanggal', 'Tanggal', 'date', true),
        $f('jumlah', 'Jumlah', 'number', true, ['step' => '1']),
        $f('harga_satuan', $keluar ? 'Harga Satuan (kosong = harga masuk terakhir)' : 'Harga Satuan', 'number', ! $keluar, ['step' => '0.01']),
        $f('keterangan', 'Keterangan', 'textarea'),
    ];

    $config = match ($halaman) {
        'kategori' => [
            'judul' => 'Kategori', 'url' => '/api/categories',
            'kolom' => [$k('Nama Kategori', 'nama_kategori'), $k('Deskripsi', 'deskripsi'), $k('Jumlah Material', 'materials_count')],
            'fields' => [$f('nama_kategori', 'Nama Kategori', 'text', true), $f('deskripsi', 'Deskripsi', 'textarea')],
        ],
        'supplier' => [
            'judul' => 'Supplier', 'url' => '/api/suppliers',
            'kolom' => [$k('Nama Supplier', 'nama_supplier'), $k('Telepon', 'telepon'), $k('Email', 'email'), $k('Kontak Person', 'kontak_person'), $k('Alamat', 'alamat')],
            'fields' => [
                $f('nama_supplier', 'Nama Supplier', 'text', true), $f('telepon', 'Telepon'), $f('email', 'Email', 'email'),
                $f('kontak_person', 'Kontak Person'), $f('alamat', 'Alamat', 'textarea'),
            ],
        ],
        'material' => [
            'judul' => 'Material', 'url' => '/api/materials',
            'kolom' => [
                $k('Kode', 'kode_material'), $k('Nama', 'nama_material'), $k('Kategori', 'kategori.nama_kategori'),
                $k('Supplier', 'supplier.nama_supplier'), $k('Stok', 'stok'), $k('Satuan', 'satuan'),
            ],
            'fields' => [
                $f('kode_material', 'Kode Material', 'text', true),
                $f('nama_material', 'Nama Material', 'text', true),
                $f('kategori_id', 'Kategori', 'select', true, ['source' => ['url' => '/api/categories', 'label' => ['nama_kategori'], 'paginated' => true]]),
                $f('supplier_id', 'Supplier', 'select', false, ['source' => ['url' => '/api/suppliers', 'label' => ['nama_supplier'], 'paginated' => true]]),
                $f('stok', 'Stok Awal', 'number', false, ['step' => '1', 'createOnly' => true]),
                $f('satuan', 'Satuan', 'select', true, ['options' => $satuan]),
                $f('deskripsi', 'Deskripsi', 'textarea'),
            ],
        ],
        'masuk' => ['judul' => 'Material Masuk', 'url' => '/api/material-masuk', 'kolom' => $kolomTransaksi, 'fields' => $fieldTransaksi(false)],
        'keluar' => ['judul' => 'Material Keluar', 'url' => '/api/material-keluar', 'kolom' => $kolomTransaksi, 'fields' => $fieldTransaksi(true)],
    };
    $config['baru'] = $baru;
    $judul = $config['judul'];
    $dashboardRoute = Auth::user()->role.'.dashboard';
@endphp

@section('title', $judul)

@section('content')
<div x-data="crud(@js($config))" @keydown.escape.window="if (!menyimpan) formTerbuka = false; hapusItem = null">
    <x-page-header
        :title="$judul"
        :description="'Kelola data ' . mb_strtolower($judul) . ' tanpa memuat ulang halaman.'"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route($dashboardRoute)], ['label' => $judul]]"
    >
        <x-slot name="actions">
            <button type="button" class="ui-btn ui-btn-primary" @click="buka()">
                <x-icon name="plus" class="h-4 w-4" />
                <span>Tambah {{ $judul }}</span>
            </button>
        </x-slot>
    </x-page-header>

    <section class="ui-card p-4 mb-5">
        <label for="cari" class="ui-label">Cari {{ $judul }}</label>
        <input id="cari" type="search" class="ui-input" placeholder="Ketik kata kunci..." x-model="search" @input.debounce.350ms="muat(1)">
    </section>

    <section class="ui-card overflow-hidden" :aria-busy="memuat">
        <div class="ui-card-header">
            <h2 class="text-sm font-semibold text-ink">Daftar {{ $judul }}</h2>
            <span class="text-xs font-medium text-ink-muted num" x-show="!memuat && !gagal" x-text="meta.total + ' data'"></span>
        </div>

        <div class="flex items-center justify-center gap-2 px-5 py-12 text-sm text-ink-muted" x-show="memuat" role="status">
            <x-icon name="spinner" class="h-5 w-5 animate-spin" />
            <span>Memuat data...</span>
        </div>

        <div class="px-5 py-10 text-center" x-show="!memuat && gagal" x-cloak role="alert">
            <p class="text-sm text-red-700" x-text="gagal"></p>
            <button type="button" class="ui-btn ui-btn-secondary mt-3" @click="muat()">Coba lagi</button>
        </div>

        <div class="px-5 py-12 text-center" x-show="!memuat && !gagal && items.length === 0" x-cloak>
            <p class="text-sm font-semibold text-ink" x-text="search ? 'Data tidak ditemukan' : 'Belum ada data'"></p>
            <p class="mt-1 text-sm text-ink-muted" x-text="search ? 'Coba kata kunci lain.' : 'Tambahkan data pertama.'"></p>
        </div>

        <div class="ui-table-wrap" x-show="!memuat && !gagal && items.length > 0" x-cloak>
            <table class="ui-table min-w-[720px]">
                <thead>
                    <tr>
                        <template x-for="kolom in config.kolom" :key="kolom.key"><th x-text="kolom.label"></th></template>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="item in items" :key="item.id">
                        <tr>
                            <template x-for="kolom in config.kolom" :key="kolom.key"><td x-text="nilai(item, kolom)"></td></template>
                            <td class="text-right whitespace-nowrap">
                                <button type="button" class="ui-btn-sm ui-btn-warning-outline" @click="buka(item)">Edit</button>
                                <button type="button" class="ui-btn-sm ui-btn-danger-outline" @click="hapusItem = item">Hapus</button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between gap-3 border-t border-line px-5 py-3" x-show="!gagal && meta.last_page > 1" x-cloak>
            <button type="button" class="ui-btn-sm ui-btn-secondary" :disabled="memuat || meta.current_page <= 1" @click="muat(meta.current_page - 1)">Sebelumnya</button>
            <span class="text-xs text-ink-muted num" x-text="'Halaman ' + meta.current_page + ' dari ' + meta.last_page"></span>
            <button type="button" class="ui-btn-sm ui-btn-secondary" :disabled="memuat || meta.current_page >= meta.last_page" @click="muat(meta.current_page + 1)">Berikutnya</button>
        </div>
    </section>

    <!-- Form tambah/edit -->
    <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-slate-900/50 p-4" x-show="formTerbuka" x-cloak role="dialog" aria-modal="true">
        <form class="ui-card my-6 w-full max-w-2xl shadow-modal" @submit.prevent="simpan()">
            <div class="ui-card-header">
                <h2 class="text-sm font-semibold text-ink" x-text="(editId ? 'Edit ' : 'Tambah ') + config.judul"></h2>
            </div>
            <div class="p-5">
                <p class="mb-4 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800" x-show="pesanForm" x-text="pesanForm" role="alert"></p>
                <div class="grid gap-4 sm:grid-cols-2">
                    <template x-for="f in config.fields" :key="f.name">
                        <div x-show="tampilField(f)" :class="(f.type === 'textarea' || f.name === 'material_id') && 'sm:col-span-2'">
                            <label class="ui-label" :for="'f_' + f.name" x-text="f.label + (f.required ? ' *' : '')"></label>
                            <template x-if="f.type === 'select'">
                                <select class="ui-select" :id="'f_' + f.name" :data-field="f.name" x-model="form[f.name]" :required="f.required">
                                    <option value="">-- Pilih --</option>
                                    <template x-for="o in daftarOpsi(f)" :key="o.value"><option :value="o.value" x-text="o.text" :selected="o.value === form[f.name]"></option></template>
                                </select>
                            </template>
                            <template x-if="f.type === 'textarea'">
                                <textarea class="ui-textarea" rows="3" :id="'f_' + f.name" x-model="form[f.name]"></textarea>
                            </template>
                            <template x-if="f.type !== 'select' && f.type !== 'textarea'">
                                <input class="ui-input" :id="'f_' + f.name" :type="f.type" :step="f.step" :min="f.type === 'number' ? 0 : null" x-model="form[f.name]" :required="f.required">
                            </template>
                            <p class="mt-1 text-xs font-medium text-red-700" x-show="errors[f.name]" x-text="errors[f.name]?.[0]"></p>
                        </div>
                    </template>
                </div>
                <div class="mt-6 flex justify-end gap-2 border-t border-line pt-4">
                    <button type="button" class="ui-btn ui-btn-secondary" :disabled="menyimpan" @click="formTerbuka = false">Batal</button>
                    <button type="submit" class="ui-btn ui-btn-primary" :disabled="menyimpan">
                        <span x-show="menyimpan" x-cloak><x-icon name="spinner" class="h-4 w-4 animate-spin" /></span>
                        <span x-text="menyimpan ? 'Menyimpan...' : 'Simpan'"></span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Konfirmasi hapus -->
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4" x-show="hapusItem" x-cloak role="alertdialog" aria-modal="true">
        <div class="ui-card w-full max-w-sm p-5 shadow-modal">
            <h2 class="text-base font-semibold text-ink">Hapus data ini?</h2>
            <p class="mt-1 text-sm text-ink-muted">Data yang dihapus tidak dapat dikembalikan.</p>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" class="ui-btn ui-btn-secondary" :disabled="menghapus" @click="hapusItem = null">Batal</button>
                <button type="button" class="ui-btn ui-btn-danger" :disabled="menghapus" @click="hapus()" x-text="menghapus ? 'Menghapus...' : 'Ya, Hapus'"></button>
            </div>
        </div>
    </div>

    <!-- Notifikasi -->
    <div class="fixed bottom-4 right-4 z-[60] max-w-sm" aria-live="polite">
        <div class="ui-alert shadow-dropdown" x-show="notif" x-cloak :class="notif?.jenis === 'success' ? 'ui-alert-success' : 'ui-alert-danger'">
            <span x-text="notif?.pesan"></span>
            <button type="button" class="font-semibold" aria-label="Tutup notifikasi" @click="notif = null">&times;</button>
        </div>
    </div>
</div>
@endsection
