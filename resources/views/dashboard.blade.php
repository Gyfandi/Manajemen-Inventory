<x-app-layout title="Dashboard">
    <x-page-header
        title="Dashboard"
        description="Selamat datang di Inventory Gudang."
    />

    <div class="ui-card p-6">
        <p class="text-sm text-ink">Anda berhasil masuk sebagai <strong>{{ Auth::user()->name }}</strong>.</p>
    </div>
</x-app-layout>
