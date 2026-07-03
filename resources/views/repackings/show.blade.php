@extends('layouts.app')
@section('title', 'Detail Repacking')

@section('content')
<h1 class="text-2xl font-bold mb-4">Detail Repacking</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-lg">
    <table class="w-full text-sm">
        <tr><td class="py-2 font-medium w-40">Tanggal</td><td>{{ $repacking->repacking_date }}</td></tr>
        <tr><td class="py-2 font-medium">Vendor</td><td>{{ $repacking->vendor->name }}</td></tr>
        <tr><td class="py-2 font-medium">Barang Induk</td><td>{{ $repacking->product->name }}</td></tr>
        <tr><td class="py-2 font-medium">Pembelian</td><td>{{ $repacking->purchase->purchase_date }} ({{ $repacking->purchase->quantity }} ball)</td></tr>
        <tr><td class="py-2 font-medium">Jumlah Ball</td><td>{{ $repacking->ball_quantity }}</td></tr>
        <tr><td class="py-2 font-medium">Catatan</td><td>{{ $repacking->notes ?? '-' }}</td></tr>
    </table>

    <h3 class="font-semibold mt-4 mb-2">Hasil Repacking</h3>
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
            @foreach($repacking->details as $detail)
            <tr class="border-t">
                <td class="p-2">{{ $detail->product->name }}</td>
                <td class="p-2 text-right">{{ $detail->quantity }}</td>
                <td class="p-2 text-right">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                <td class="p-2 text-right">Rp {{ number_format($detail->quantity * $detail->unit_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        <a href="{{ route('repackings.index') }}" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Kembali</a>
    </div>
</div>
@endsection
