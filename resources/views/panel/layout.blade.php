<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - CV Wijaya Las</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
@php($admin = Auth::user()->role === 'admin')

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand fw-bold">Sistem Inventory CV Wijaya Las</span>
    <div class="d-flex align-items-center gap-3">
        <span class="text-white-50 small">{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-danger btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <aside class="col-md-2 bg-white shadow-sm p-3">
            <div class="nav nav-pills flex-column">
                <a class="nav-link" href="{{ route($admin ? 'admin.dashboard' : 'sekretaris.dashboard') }}">Dashboard</a>
                @foreach (array_merge($admin ? ['material' => 'Material', 'kategori' => 'Kategori'] : [], ['material-masuk' => 'Material Masuk', 'material-keluar' => 'Material Keluar']) as $nama => $label)
                    <a class="nav-link {{ request()->routeIs("web.$nama.*") ? 'active' : '' }}" href="{{ route("web.$nama.index") }}">{{ $label }}</a>
                @endforeach
                @if ($admin)
                    <a class="nav-link" href="{{ route('admin.suppliers.index') }}">Supplier</a>
                @endif
            </div>
        </aside>

        <main class="col-md-10 p-4">
            @foreach (['success' => 'success', 'error' => 'danger'] as $kunci => $warna)
                @if (session($kunci))
                    <div class="alert alert-{{ $warna }}">{{ session($kunci) }}</div>
                @endif
            @endforeach
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
