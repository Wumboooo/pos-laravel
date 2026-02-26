@extends('layouts.app')

@section('content')

<h4>Detail Transaksi</h4>

<p>
Tanggal: {{ $transaction->transaction_date }} <br>
Customer: {{ $transaction->customer->name ?? '-' }}
</p>

<table class="table table-bordered">
<tr>
    <th>Produk</th>
    <th>Qty</th>
    <th>Harga</th>
    <th>Subtotal</th>
</tr>

@foreach($transaction->details as $detail)
<tr>
    <td>{{ $detail->product->name }}</td>
    <td>{{ $detail->quantity }}</td>
    <td>Rp {{ number_format($detail->price) }}</td>
    <td>Rp {{ number_format($detail->subtotal) }}</td>
</tr>
@endforeach

</table>

<h5>Total: Rp {{ number_format($transaction->total) }}</h5>

@endsection
