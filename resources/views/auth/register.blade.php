<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold tracking-tight text-ink">Daftar Akun</h1>
        <p class="mt-1 text-sm text-ink-muted">Buat akun baru untuk mengakses Inventory Gudang.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4" data-loading>
        @csrf

        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <button type="submit" data-loading-text="Mendaftar..." class="ui-btn ui-btn-primary w-full min-h-[44px]">
            <x-icon name="spinner" class="hidden h-4 w-4 animate-spin" data-spinner />
            <span data-label>Daftar</span>
        </button>

        <p class="pt-2 text-center text-sm text-ink-muted">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-accent hover:text-accent-hover hover:underline">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>
