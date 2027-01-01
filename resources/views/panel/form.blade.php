@extends('panel.layout')
@section('title', $judul)

@section('content')
<h4 class="fw-bold mb-3">{{ $item ? 'Edit' : 'Tambah' }} {{ $judul }}</h4>

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $pesan)
            <div>{{ $pesan }}</div>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ $item ? route("$route.update", $item->id) : route("$route.store") }}" class="card card-body shadow-sm">
    @csrf
    @if ($item) @method('PUT') @endif

    @foreach ($fields as $nama => $field)
        @php([$label, $tipe, $wajib] = $field)
        @php($nilai = old($nama, $item?->$nama ?? ($tipe === 'date' ? now()->format('Y-m-d') : '')))
        <div class="mb-3">
            <label for="{{ $nama }}" class="form-label">{{ $label }}</label>
            @if ($tipe === 'select')
                <select id="{{ $nama }}" name="{{ $nama }}" class="form-select" @required($wajib)>
                    <option value="">-- pilih --</option>
                    @foreach ($field[3] as $id => $teks)
                        <option value="{{ $id }}" @selected((string) $nilai === (string) $id)>{{ $teks }}</option>
                    @endforeach
                </select>
            @elseif ($tipe === 'textarea')
                <textarea id="{{ $nama }}" name="{{ $nama }}" class="form-control">{{ $nilai }}</textarea>
            @else
                <input id="{{ $nama }}" name="{{ $nama }}" type="{{ $tipe }}" value="{{ $nilai }}" class="form-control"
                       @if ($tipe === 'number') min="0" step="{{ $nama === 'jumlah' ? '1' : '0.01' }}" @endif
                       @required($wajib)>
            @endif
        </div>
    @endforeach

    <div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route("$route.index") }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
