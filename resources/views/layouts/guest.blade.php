<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale() ?: 'id') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Masuk ke Inventory Gudang untuk mengelola stok material, transaksi masuk/keluar, dan laporan.">
    <title>@yield('title', 'Masuk') · Inventory Gudang</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-ink font-sans antialiased">
    <div class="min-h-screen flex flex-col justify-between lg:flex-row">
        <!-- Brand Column (Desktop) -->
        <aside class="hidden lg:flex lg:w-[44%] xl:w-[40%] lg:flex-col lg:justify-between bg-brand px-12 py-10 text-white">
            <div>
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 ring-1 ring-white/20">
                        <svg viewBox="0 0 40 40" class="h-8 w-8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <rect x="7.5" y="8.5" width="3.5" height="23" rx="1" fill="#FFFFFF"/>
                            <rect x="29" y="8.5" width="3.5" height="23" rx="1" fill="#FFFFFF"/>
                            <rect x="7.5" y="8.5" width="25" height="2.75" rx="1" fill="#FFFFFF"/>
                            <rect x="7.5" y="28.75" width="25" height="2.75" rx="1" fill="#FFFFFF"/>
                            <rect x="11" y="19.25" width="18" height="2" fill="#94A3B8" fill-opacity="0.55"/>
                            <rect x="12.5" y="22.25" width="6.75" height="5.5" rx="0.8" fill="#FFFFFF"/>
                            <rect x="20.75" y="22.25" width="6.75" height="5.5" rx="0.8" fill="#FFFFFF"/>
                            <rect x="12.5" y="12.75" width="15" height="5.5" rx="0.8" fill="#5BA4C2"/>
                        </svg>
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="text-base font-bold tracking-tight text-white">Inventory Gudang</span>
                        <span class="mt-1 text-[11px] font-medium uppercase tracking-[0.08em] text-sky-200">Warehouse Management</span>
                    </span>
                </a>
            </div>

            <div class="max-w-md space-y-6">
                <h2 class="text-3xl font-bold leading-tight tracking-tight text-white">
                    Kontrol stok material, transaksi harian, dan laporan gudang dalam satu sistem.
                </h2>
                <p class="text-sm leading-6 text-slate-200">
                    Dirancang untuk tim Admin, Sekretaris, dan Owner guna mencatat pergerakan material masuk/keluar, memantau stok menipis, dan mengekspor laporan secara akurat.
                </p>

                <dl class="grid grid-cols-1 gap-3 border-t border-white/15 pt-6 text-sm">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded bg-white/10 text-sky-200" aria-hidden="true">
                            <x-icon name="material" class="h-3.5 w-3.5" />
                        </span>
                        <div>
                            <dt class="font-semibold text-white">Master Data Terpusat</dt>
                            <dd class="text-xs text-slate-300">Material, kategori, supplier, dan hak akses peran.</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded bg-white/10 text-sky-200" aria-hidden="true">
                            <x-icon name="masuk" class="h-3.5 w-3.5" />
                        </span>
                        <div>
                            <dt class="font-semibold text-white">Perhitungan Stok Otomatis</dt>
                            <dd class="text-xs text-slate-300">Transaksi masuk dan keluar divalidasi di server.</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded bg-white/10 text-sky-200" aria-hidden="true">
                            <x-icon name="report" class="h-3.5 w-3.5" />
                        </span>
                        <div>
                            <dt class="font-semibold text-white">Laporan &amp; Ekspor CSV</dt>
                            <dd class="text-xs text-slate-300">Filter rentang tanggal dan jenis transaksi sesuai kebutuhan.</dd>
                        </div>
                    </div>
                </dl>
            </div>

            <p class="text-xs text-slate-300">Inventory Gudang &copy; {{ date('Y') }}</p>
        </aside>

        <!-- Form Column -->
        <main class="flex flex-1 flex-col items-center justify-center px-4 py-10 sm:px-8">
            <div class="w-full max-w-[420px]">
                <div class="mb-7 flex items-center justify-center gap-2.5 lg:hidden">
                    <x-application-logo class="h-9 w-9" />
                    <span class="flex flex-col leading-none">
                        <span class="text-base font-bold tracking-tight text-ink">Inventory</span>
                        <span class="mt-0.5 text-[10px] font-semibold uppercase tracking-[0.08em] text-accent">Gudang</span>
                    </span>
                </div>

                <div class="ui-card p-6 sm:p-8 shadow-card">
                    {{ $slot }}
                </div>

                <p class="mt-6 text-center text-xs text-ink-muted lg:hidden">
                    Inventory Gudang &copy; {{ date('Y') }}
                </p>
            </div>
        </main>
    </div>
</body>
</html>
