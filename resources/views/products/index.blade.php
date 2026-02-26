@php use Illuminate\Support\Str; @endphp

@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">Manajemen Produk</h4>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-2">
                    <div class="col-md-2">
                        <select name="category_id" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="name" class="form-control" placeholder="Nama Produk" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="price" class="form-control" placeholder="Harga" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="stock" class="form-control" placeholder="Stok Awal" required>
                    </div>
                    <div class="col-md-12 mt-2">
                        <textarea name="description"
                            class="form-control"
                            placeholder="Deskripsi Produk (opsional)"
                            rows="2"></textarea>
                    </div>
                    <div class="col-md-2">
                        <input type="file" name="image" class="form-control">
                    </div>
                
                    <div class="col-md-2 d-grid">
                        <button class="btn btn-primary">Tambah</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle shadow-sm">
            <thead>
                <tr class="text-center">
                    <th width="100">Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th width="220">Deskripsi</th>
                    <th>Harga</th>
                    <th width="200" class="text-center">Stok</th>
                    <th width="120" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($products as $product)
            <tr style="cursor:pointer"
                onclick="window.location='{{ route('products.edit', $product) }}'">

                <td class="text-center">
                    @if($product->image)
                        <img src="{{ asset('storage/product_images/'.$product->image) }}"
                            width="70" height="70"
                            style="object-fit:cover; border-radius:8px;"
                            alt="{{ $product->name }}">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center"
                            style="width:70px; height:70px; border-radius:8px; font-size:10px;">
                            No Image
                        </div>
                    @endif
                </td>

                <td class="fw-bold">{{ $product->name }}</td>

                <td class="text-center">
                    <span class="badge bg-info text-dark">
                        {{ $product->category->name }}
                    </span>
                </td>

                <td>
                    <div class="description-cell">
                        {{ $product->description_text }}
                    </div>
                </td>

                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>

                <td>
                    <form method="POST"
                        action="{{ route('products.updateStock', $product) }}"
                        class="d-flex gap-2"
                        onclick="event.stopPropagation();">
                        @csrf
                        @method('PUT')

                        <input type="number"
                            name="stock"
                            value="{{ $product->stock }}"
                            class="form-control form-control-sm text-center"
                            required>

                        <button class="btn btn-sm btn-success">
                            Simpan
                        </button>
                    </form>
                </td>

                <td class="text-center">
                    <a href="{{ route('products.edit', $product) }}"
                    class="btn btn-sm btn-warning"
                    onclick="event.stopPropagation();">
                    Edit
                    </a>
                </td>

            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

<style>
.description-cell {
    min-height: 80px;
    display: flex;
    align-items: center;   /* Biar vertikal center */
}
</style>