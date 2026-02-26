@extends('layouts.app')

@section('content')

<h4>Kategori</h4>

<form method="POST" action="{{ route('categories.store') }}" class="mb-3">
    @csrf
    <div class="row">
        <div class="col-md-4">
            <input type="text" name="name" class="form-control" placeholder="Nama Kategori" required>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Tambah</button>
        </div>
    </div>
</form>

<table class="table table-bordered">
    <tr>
        <th class="text-center">Nama</th>
        <th width="100" class="text-center">Aksi</th>
    </tr>
    @foreach($categories as $category)
    <tr>
        <td>{{ $category->name }}</td>
        <td class="d-flex justify-content-center align-items-center">
            <form method="POST" action="{{ route('categories.destroy', $category) }}">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection
