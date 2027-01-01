<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold tracking-tight text-ink">Konfirmasi Password</h1>
        <p class="mt-1.5 text-sm leading-5 text-ink-muted">
            Area ini memerlukan verifikasi ulang. Masukkan password Anda sebelum melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4" data-loading>
        @csrf

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <button type="submit" data-loading-text="Memverifikasi..." class="ui-btn ui-btn-primary w-full min-h-[44px]">
            <x-icon name="spinner" class="hidden h-4 w-4 animate-spin" data-spinner />
            <span data-label>Konfirmasi</span>
        </button>
    </form>
</x-guest-layout>
