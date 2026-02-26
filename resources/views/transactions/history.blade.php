@extends('layouts.app')

@section('content')

<h4>Riwayat Transaksi</h4>

<table class="table table-bordered">
<tr class="text-center">
    <th width="150">Tanggal</th>
    <th>Customer</th>
    <th>Total</th>
    <th width="100">Aksi</th>
</tr>

@foreach($transactions as $trx)
<tr>
    <td class="text-center">{{ $trx->transaction_date }}</td>
    <td>{{ $trx->customer->name ?? '-' }}</td>
    <td>Rp {{ number_format($trx->total) }}</td>
    <td class="d-flex justify-content-center align-items-center">
        <a href="{{ route('transactions.show', $trx) }}" class="btn btn-info btn-sm">Detail</a>
    </td>
</tr>
@endforeach

</table>

@endsection
