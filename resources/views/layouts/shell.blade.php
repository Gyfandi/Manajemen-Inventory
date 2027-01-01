<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale() ?: 'id') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Inventory Gudang: sistem manajemen stok material, transaksi masuk/keluar, dan laporan inventory.">
    <title>@yield('title', $title ?? 'Dashboard') · Inventory Gudang</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas text-ink font-sans antialiased">
@php
    $user = Auth::user();
    $roleLabel = match ($user?->role) {
        'admin' => 'Administrator',
        'sekretaris' => 'Sekretaris',
        'owner' => 'Owner',
        default => ucfirst((string) ($user?->role ?? 'Pengguna')),
    };
    $initials = collect(explode(' ', trim($user?->name ?? 'U')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $homeUrl = match ($user?->role) {
        'admin' => route('admin.dashboard'),
        'sekretaris' => route('sekretaris.dashboard'),
        'owner' => route('owner.dashboard'),
        default => url('/'),
    };
@endphp

<div class="min-h-screen flex" x-data>
    <!-- Desktop Sidebar -->
    <aside
        class="hidden lg:flex lg:flex-col lg:shrink-0 border-r border-line bg-surface transition-[width] duration-200 sticky top-0 h-screen"
        :class="$store.shell.collapsed ? 'w-[72px]' : 'w-64'"
        aria-label="Sidebar navigasi"
    >
        <!-- Brand Header -->
        <div class="flex h-16 shrink-0 items-center border-b border-line px-3" :class="$store.shell.collapsed ? 'justify-center' : 'justify-between px-4'">
            <a href="{{ $homeUrl }}" class="flex items-center gap-2.5 min-w-0 rounded-md focus-visible:outline-2" aria-label="Inventory Gudang">
                <x-application-logo class="h-8 w-8 shrink-0" />
                <span class="flex flex-col leading-none min-w-0" x-show="!$store.shell.collapsed" x-cloak>
                    <span class="text-sm font-bold tracking-tight text-ink truncate">Inventory</span>
                    <span class="mt-0.5 text-[10px] font-semibold uppercase tracking-[0.08em] text-accent truncate">Gudang</span>
                </span>
            </a>
        </div>

        @include('layouts.partials.sidebar-nav', ['mobile' => false])

        <!-- Collapse Toggle -->
        <div class="shrink-0 border-t border-line p-3">
            <button
                type="button"
                @click="$store.shell.toggleCollapse()"
                :aria-expanded="(!$store.shell.collapsed).toString()"
                :aria-label="$store.shell.collapsed ? 'Tampilkan menu' : 'Sembunyikan menu'"
                :title="$store.shell.collapsed ? 'Tampilkan menu' : 'Sembunyikan menu'"
                class="flex w-full items-center gap-2.5 rounded-md px-3 py-2 text-xs font-medium text-ink-muted hover:bg-subtle hover:text-ink transition-colors min-h-[36px]"
                :class="$store.shell.collapsed ? 'justify-center px-0' : ''"
            >
                <x-icon name="chevron-left" class="h-4 w-4 transition-transform duration-200" ::class="$store.shell.collapsed ? 'rotate-180' : ''" />
                <span x-show="!$store.shell.collapsed" x-cloak>Sembunyikan Menu</span>
            </button>
        </div>
    </aside>

    <!-- Mobile Navigation Drawer -->
    <div
        x-show="$store.shell.mobileOpen"
        x-cloak
        class="fixed inset-0 z-50 lg:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Menu navigasi"
    >
        <div
            x-show="$store.shell.mobileOpen"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="$store.shell.closeMobile()"
            class="fixed inset-0 bg-ink/45"
            aria-hidden="true"
        ></div>

        <aside
            x-show="$store.shell.mobileOpen"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed inset-y-0 left-0 flex w-72 max-w-[85vw] flex-col bg-surface border-r border-line shadow-modal"
        >
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-line px-4">
                <a href="{{ $homeUrl }}" class="flex items-center gap-2.5 min-w-0">
                    <x-application-logo class="h-8 w-8 shrink-0" />
                    <span class="flex flex-col leading-none">
                        <span class="text-sm font-bold tracking-tight text-ink">Inventory</span>
                        <span class="mt-0.5 text-[10px] font-semibold uppercase tracking-[0.08em] text-accent">Gudang</span>
                    </span>
                </a>
                <button
                    type="button"
                    @click="$store.shell.closeMobile()"
                    aria-label="Tutup menu navigasi"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-md text-ink-muted hover:bg-subtle hover:text-ink"
                >
                    <x-icon name="close" class="h-5 w-5" />
                </button>
            </div>

            @include('layouts.partials.sidebar-nav', ['mobile' => true])

            <div class="shrink-0 border-t border-line p-4">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-brand text-xs font-semibold text-white" aria-hidden="true">{{ $initials }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-ink">{{ $user?->name }}</p>
                        <p class="truncate text-xs text-ink-muted">{{ $roleLabel }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="ui-btn ui-btn-danger-outline w-full">
                        <x-icon name="logout" class="h-4 w-4" />
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>
    </div>

    <!-- Main Column -->
    <div class="flex min-w-0 flex-1 flex-col">
        <!-- Top Header -->
        <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between gap-3 border-b border-line bg-surface px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3 min-w-0">
                <button
                    type="button"
                    @click="$store.shell.openMobile($event.currentTarget)"
                    aria-label="Buka menu navigasi"
                    :aria-expanded="$store.shell.mobileOpen.toString()"
                    class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-line text-ink hover:bg-subtle lg:hidden"
                >
                    <x-icon name="menu" class="h-5 w-5" />
                </button>

                <a href="{{ $homeUrl }}" class="flex items-center gap-2 lg:hidden min-w-0">
                    <x-application-logo class="h-7 w-7 shrink-0" />
                    <span class="truncate text-sm font-bold text-ink">Inventory Gudang</span>
                </a>

                <p class="hidden lg:block truncate text-sm font-medium text-ink-muted">
                    Inventory Gudang
                    @hasSection('title')
                        <span class="mx-1.5 text-slate-300" aria-hidden="true">/</span>
                        <span class="font-semibold text-ink">@yield('title')</span>
                    @elseif(!empty($title))
                        <span class="mx-1.5 text-slate-300" aria-hidden="true">/</span>
                        <span class="font-semibold text-ink">{{ $title }}</span>
                    @endif
                </p>
            </div>

            <!-- Account Controls -->
            <div class="flex items-center gap-3 shrink-0">
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button
                            type="button"
                            class="flex items-center gap-2.5 rounded-md border border-transparent px-2 py-1.5 text-left hover:border-line hover:bg-subtle transition-colors min-h-[40px]"
                            aria-label="Menu akun {{ $user?->name }}"
                        >
                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-brand text-xs font-semibold text-white" aria-hidden="true">{{ $initials }}</span>
                            <span class="hidden sm:flex flex-col leading-tight min-w-0">
                                <span class="max-w-[160px] truncate text-sm font-semibold text-ink">{{ $user?->name }}</span>
                                <span class="text-xs text-ink-muted">{{ $roleLabel }}</span>
                            </span>
                            <x-icon name="chevron-down" class="hidden sm:block h-4 w-4 text-ink-subtle" />
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="border-b border-line px-4 py-2.5">
                            <p class="truncate text-sm font-semibold text-ink">{{ $user?->name }}</p>
                            <p class="truncate text-xs text-ink-muted">{{ $user?->username }} · {{ $roleLabel }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-ink hover:bg-subtle transition-colors">
                            <x-icon name="profile" class="h-4 w-4 text-ink-muted" />
                            <span>Profil & Password</span>
                        </a>
                        <div class="border-t border-line">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-sm font-medium text-red-700 hover:bg-red-50 transition-colors">
                                    <x-icon name="logout" class="h-4 w-4" />
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto w-full max-w-[1360px]">
                @if (session('success'))
                    <x-alert type="success" class="mb-5">{{ session('success') }}</x-alert>
                @endif

                @if (session('error'))
                    <x-alert type="danger" class="mb-5">{{ session('error') }}</x-alert>
                @endif

                @if (session('warning'))
                    <x-alert type="warning" class="mb-5">{{ session('warning') }}</x-alert>
                @endif

                @hasSection('content')
                    @yield('content')
                @else
                    {{ $slot ?? '' }}
                @endif
            </div>
        </main>

        <!-- Footer -->
        <footer class="mt-auto border-t border-line bg-surface px-4 py-3.5 sm:px-6 lg:px-8">
            <div class="mx-auto flex w-full max-w-[1360px] flex-col gap-1 text-xs text-ink-muted sm:flex-row sm:items-center sm:justify-between">
                <span>Inventory Gudang &copy; {{ date('Y') }}</span>
                <span>Sistem Manajemen Stok &amp; Transaksi Material</span>
            </div>
        </footer>
    </div>
</div>

<x-confirm-modal />
</body>
</html>
