@extends('layouts.app')
@section('title', 'Detail Pembelian')

@section('content')
<h1 class="text-2xl font-bold mb-4">Detail Pembelian</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-lg">
    <table class="w-full text-sm">
        <tr><td class="py-2 font-medium w-40">Tanggal</td><td>{{ $purchase->purchase_date }}</td></tr>
        <tr><td class="py-2 font-medium">Vendor</td><td>{{ $purchase->vendor->name }}</td></tr>
        <tr><td class="py-2 font-medium">Barang</td><td>{{ $purchase->product->name }}</td></tr>
        <tr><td class="py-2 font-medium">Jumlah</td><td>{{ $purchase->quantity }} ball</td></tr>
        <tr><td class="py-2 font-medium">Total Biaya</td><td>Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</td></tr>
        <tr><td class="py-2 font-medium">Catatan</td><td>{{ $purchase->notes ?? '-' }}</td></tr>
    </table>

    <div class="mt-4">
        <a href="{{ route('purchases.index') }}" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Kembali</a>
    </div>
</div>
@endsection
