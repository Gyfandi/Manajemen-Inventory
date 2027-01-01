@props(['mobile' => false])

@php
    $user = Auth::user();
    $role = $user?->role;
    $dashboardRoute = match ($role) {
        'admin' => 'admin.dashboard',
        'sekretaris' => 'sekretaris.dashboard',
        'owner' => 'owner.dashboard',
        default => Route::has('dashboard') ? 'dashboard' : null,
    };
    $dashboardUrl = $dashboardRoute ? route($dashboardRoute) : url('/');
    $dashboardActive = $dashboardRoute ? request()->routeIs($dashboardRoute) : false;

    $groups = [];

    $groups[] = [
        'title' => 'Utama',
        'items' => [
            ['label' => 'Dashboard', 'href' => $dashboardUrl, 'icon' => 'dashboard', 'active' => $dashboardActive],
        ],
    ];

    if ($role === 'admin') {
        $groups[] = [
            'title' => 'Master Data',
            'items' => [
                ['label' => 'Material', 'href' => route('web.material.index'), 'icon' => 'material', 'active' => request()->routeIs('web.material.*')],
                ['label' => 'Kategori', 'href' => route('web.kategori.index'), 'icon' => 'category', 'active' => request()->routeIs('web.kategori.*')],
                ['label' => 'Supplier', 'href' => route('admin.suppliers.index'), 'icon' => 'supplier', 'active' => request()->routeIs('admin.suppliers.*')],
            ],
        ];
    }

    $transaksiItems = [];
    if (in_array($role, ['admin', 'sekretaris'], true)) {
        $transaksiItems[] = ['label' => 'Material Masuk', 'href' => route('web.material-masuk.index'), 'icon' => 'masuk', 'active' => request()->routeIs('web.material-masuk.*')];
        $transaksiItems[] = ['label' => 'Material Keluar', 'href' => route('web.material-keluar.index'), 'icon' => 'keluar', 'active' => request()->routeIs('web.material-keluar.*')];
    }
    if (in_array($role, ['admin', 'sekretaris', 'owner'], true)) {
        $transaksiItems[] = ['label' => 'Laporan', 'href' => route('laporan.index'), 'icon' => 'report', 'active' => request()->routeIs('laporan.*')];
    }
    if (count($transaksiItems) > 0) {
        $groups[] = [
            'title' => $role === 'owner' ? 'Monitoring' : 'Transaksi & Laporan',
            'items' => $transaksiItems,
        ];
    }

    $penggunaItems = [];
    if ($role === 'admin') {
        $penggunaItems[] = ['label' => 'Manajemen User', 'href' => route('admin.users.index'), 'icon' => 'users', 'active' => request()->routeIs('admin.users.*')];
        $penggunaItems[] = ['label' => 'Sekretaris', 'href' => route('admin.secretaries.index'), 'icon' => 'secretary', 'active' => request()->routeIs('admin.secretaries.*')];
    }
    if (in_array($role, ['admin', 'owner'], true)) {
        $penggunaItems[] = ['label' => 'Owner', 'href' => route('owner.index'), 'icon' => 'owner', 'active' => request()->routeIs('owner.*') && ! request()->routeIs('owner.dashboard')];
    }
    if (count($penggunaItems) > 0) {
        $groups[] = [
            'title' => 'Manajemen Akses',
            'items' => $penggunaItems,
        ];
    }

    $groups[] = [
        'title' => 'Akun',
        'items' => [
            ['label' => 'Profil Saya', 'href' => route('profile.edit'), 'icon' => 'profile', 'active' => request()->routeIs('profile.*')],
        ],
    ];
@endphp

<nav aria-label="Navigasi utama" class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
    @foreach ($groups as $group)
        <div>
            <p
                class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle"
                @if(!$mobile) x-show="!$store.shell.collapsed" x-cloak @endif
            >{{ $group['title'] }}</p>
            <div class="space-y-1">
                @foreach ($group['items'] as $item)
                    <x-nav-item
                        :href="$item['href']"
                        :label="$item['label']"
                        :icon="$item['icon']"
                        :active="$item['active']"
                        :mobile="$mobile"
                    />
                @endforeach
            </div>
        </div>
    @endforeach
</nav>
