@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-4 gap-6">

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-gray-500">Total Produk</h3>
        <p class="text-3xl font-bold">{{ \App\Models\Product::count() }}</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-gray-500">Total Kategori</h3>
        <p class="text-3xl font-bold">{{ \App\Models\Category::count() }}</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-gray-500">Total Customer</h3>
        <p class="text-3xl font-bold">{{ \App\Models\Customer::count() }}</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-gray-500">Total Transaksi</h3>
        <p class="text-3xl font-bold">{{ \App\Models\Transaction::count() }}</p>
    </div>

</div>
@endsection
