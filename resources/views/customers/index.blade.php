@extends('layouts.app')

@section('content')

<h4>Customer</h4>

<form method="POST" action="{{ route('customers.store') }}" class="mb-3">
    @csrf
    <div class="row">
        <div class="col-md-4">
            <input type="text" name="name" class="form-control" placeholder="Nama Customer" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="phone" class="form-control" placeholder="No HP">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Tambah</button>
        </div>
    </div>
</form>

<table class="table table-bordered">
    <tr class="text-center">
        <th>Nama</th>
        <th>Phone</th>
    </tr>
    @foreach($customers as $customer)
    <tr>
        <td>{{ $customer->name }}</td>
        <td>{{ $customer->phone }}</td>
    </tr>
    @endforeach
</table>

@endsection
