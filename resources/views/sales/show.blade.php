@extends('layouts.app')
@section('title', 'Detail Penjualan')

@section('content')
<h1 class="text-2xl font-bold mb-4">Detail Penjualan</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-lg">
    <table class="w-full text-sm">
        <tr><td class="py-2 font-medium w-40">Tanggal</td><td>{{ $sale->sale_date }}</td></tr>
        <tr><td class="py-2 font-medium">Customer</td><td>{{ $sale->customer_name ?? '-' }}</td></tr>
        <tr><td class="py-2 font-medium">Pembayaran</td><td>{{ $sale->payment_method ?? '-' }}</td></tr>
        <tr><td class="py-2 font-medium">Total</td><td class="font-bold">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td></tr>
        <tr><td class="py-2 font-medium">Catatan</td><td>{{ $sale->notes ?? '-' }}</td></tr>
    </table>

    <h3 class="font-semibold mt-4 mb-2">Item Penjualan</h3>
    <table class="w-full text-sm border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 text-left">Produk</th>
                <th class="p-2 text-right">Qty</th>
                <th class="p-2 text-right">Harga</th>
                <th class="p-2 text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->details as $detail)
            <tr class="border-t">
                <td class="p-2">{{ $detail->product->name }}</td>
                <td class="p-2 text-right">{{ $detail->quantity }}</td>
                <td class="p-2 text-right">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                <td class="p-2 text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        <a href="{{ route('sales.index') }}" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Kembali</a>
    </div>
</div>
@endsection
