<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold tracking-tight text-ink">Atur Ulang Password</h1>
        <p class="mt-1 text-sm text-ink-muted">Buat password baru untuk akun Inventory Gudang Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4" data-loading>
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" value="Password Baru" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi Password Baru" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <button type="submit" data-loading-text="Menyimpan..." class="ui-btn ui-btn-primary w-full min-h-[44px]">
            <x-icon name="spinner" class="hidden h-4 w-4 animate-spin" data-spinner />
            <span data-label>Simpan Password Baru</span>
        </button>
    </form>
</x-guest-layout>
