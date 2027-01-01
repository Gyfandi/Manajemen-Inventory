<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-ink">Masuk ke Sistem</h1>
        <p class="mt-1 text-sm text-ink-muted">Gunakan username dan password akun Inventory Gudang Anda.</p>
    </div>

    <x-auth-session-status :status="session('status')" />

    @if ($errors->any())
        <x-alert type="danger" class="mb-5" :dismissible="false">
            <p class="font-semibold">Autentikasi gagal</p>
            <p class="mt-0.5 text-xs">{{ $errors->first() }}</p>
        </x-alert>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4" data-loading>
        @csrf

        <!-- Username -->
        <div>
            <x-input-label for="username" value="Username" />
            <x-text-input
                id="username"
                name="username"
                type="text"
                :value="old('username')"
                placeholder="Masukkan username"
                required
                autofocus
                autocomplete="username"
                @class(['ui-input-error' => $errors->has('username')])
            />
            <x-input-error :messages="$errors->get('username')" />
        </div>

        <!-- Password with accessible visibility toggle -->
        <div x-data="{ showPassword: false }">
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-medium text-ink">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-medium text-accent hover:text-accent-hover hover:underline">
                        Lupa password?
                    </a>
                @endif
            </div>
            <div class="relative">
                <input
                    id="password"
                    name="password"
                    :type="showPassword ? 'text' : 'password'"
                    type="password"
                    placeholder="Masukkan password"
                    required
                    autocomplete="current-password"
                    @class([
                        'ui-input pr-11',
                        'ui-input-error' => $errors->has('password'),
                    ])
                />
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                    :aria-pressed="showPassword.toString()"
                    class="absolute inset-y-0 right-0 flex w-10 items-center justify-center rounded-r-md text-ink-subtle hover:text-ink focus-visible:outline-2"
                >
                    <span x-show="!showPassword">
                        <x-icon name="eye" class="h-4 w-4" />
                    </span>
                    <span x-show="showPassword" x-cloak>
                        <x-icon name="eye-off" class="h-4 w-4" />
                    </span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-ink-muted select-none">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="h-4 w-4 rounded border-line-strong text-brand focus:ring-accent"
                >
                <span>Ingat saya di perangkat ini</span>
            </label>
        </div>

        <button type="submit" data-loading-text="Memproses..." class="ui-btn ui-btn-primary w-full min-h-[44px]">
            <x-icon name="spinner" class="hidden h-4 w-4 animate-spin" data-spinner />
            <span data-label>Masuk</span>
        </button>
    </form>
</x-guest-layout>
