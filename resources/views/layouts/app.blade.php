<!DOCTYPE html>
<html>
<head>
    <title>Simple POS</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('pos.index') }}">POS</a>

        <div>
            <a href="{{ route('categories.index') }}" class="btn btn-sm btn-light">Kategori</a>
            <a href="{{ route('products.index') }}" class="btn btn-sm btn-light">Produk</a>
            <a href="{{ route('customers.index') }}" class="btn btn-sm btn-light">Customer</a>
            <a href="{{ route('transactions.history') }}" class="btn btn-sm btn-warning">Riwayat</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    @yield('content')

</div>

</body>
</html>
