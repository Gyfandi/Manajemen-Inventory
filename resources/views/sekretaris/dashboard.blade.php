<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Sekretaris - CV Wijaya Las</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-6">
    <h1 class="text-xl font-bold text-gray-800 mb-4">Dashboard Sekretaris</h1>

    <div class="flex gap-4 mb-6">
        <a href="{{ route('web.material-masuk.index') }}" class="bg-white shadow rounded p-4 text-blue-600">Material Masuk</a>
        <a href="{{ route('web.material-keluar.index') }}" class="bg-white shadow rounded p-4 text-blue-600">Material Keluar</a>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="text-red-500">Logout</button>
    </form>
</body>
</html>