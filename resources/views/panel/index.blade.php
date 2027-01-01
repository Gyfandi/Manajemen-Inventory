@extends('panel.layout')
@section('title', $judul)

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold">{{ $judul }}</h4>
    <a href="{{ route("$route.create") }}" class="btn btn-primary">Tambah</a>
</div>

<form method="GET" class="input-group mb-3">
    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari...">
    <button class="btn btn-outline-primary">Cari</button>
</form>

<div class="card shadow-sm table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                @foreach ($kolom as $label => $atribut)
                    <th>{{ $label }}</th>
                @endforeach
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $items->firstItem() + $loop->index }}</td>
                    @foreach ($kolom as $atribut)
                        <td>{{ data_get($item, $atribut) ?? '-' }}</td>
                    @endforeach
                    <td class="text-nowrap">
                        <a href="{{ route("$route.edit", $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form method="POST" action="{{ route("$route.destroy", $item->id) }}" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($kolom) + 2 }}" class="text-center text-muted py-4">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@if (session('errors'))
    <div class="alert alert-danger">{{ session('errors')->first() }}</div>
@endif
@endsection
