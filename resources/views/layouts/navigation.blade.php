@php
    $user = Auth::user();
    $roleDashboard = match ($user?->role) {
        'admin' => 'admin.dashboard',
        'sekretaris' => 'sekretaris.dashboard',
        'owner' => 'owner.dashboard',
        default => Route::has('dashboard') ? 'dashboard' : null,
    };
    $dashboardUrl = $roleDashboard ? route($roleDashboard) : url('/');
@endphp

<nav x-data="{ open: false }" class="bg-surface border-b border-line">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-6">
                <a href="{{ $dashboardUrl }}" class="flex items-center gap-2.5">
                    <x-application-logo class="h-8 w-8" />
                    <span class="text-sm font-bold text-ink">Inventory Gudang</span>
                </a>
                <a href="{{ $dashboardUrl }}" class="hidden sm:inline-flex items-center text-sm font-medium text-ink-muted hover:text-ink">
                    Dashboard
                </a>
            </div>
            <div class="hidden sm:flex sm:items-center gap-3">
                <span class="text-sm text-ink-muted">{{ $user?->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="ui-btn-sm ui-btn-danger-outline">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</nav>
