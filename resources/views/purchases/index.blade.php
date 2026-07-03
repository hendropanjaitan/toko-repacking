@extends('layouts.app')
@section('title', 'Pembelian')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl sm:text-2xl font-bold">Pembelian</h1>
    <a href="{{ route('purchases.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm sm:text-base">+ Tambah</a>
</div>

<!-- Desktop: Table -->
<div class="hidden md:block bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">No</th>
                <th class="p-3 text-left">Tanggal</th>
                <th class="p-3 text-left">Vendor</th>
                <th class="p-3 text-left">Barang</th>
                <th class="p-3 text-right">Qty</th>
                <th class="p-3 text-right">Total</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($purchases as $i => $purchase)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $i + 1 }}</td>
                <td class="p-3">{{ $purchase->purchase_date }}</td>
                <td class="p-3 font-medium">{{ $purchase->vendor->name }}</td>
                <td class="p-3">{{ $purchase->product->name }}</td>
                <td class="p-3 text-right">{{ $purchase->quantity }}</td>
                <td class="p-3 text-right">Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</td>
                <td class="p-3 text-center space-x-2">
                    <a href="{{ route('purchases.show', $purchase) }}" class="text-green-600 hover:underline">Detail</a>
                    <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pembelian ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td class="p-3 text-center text-gray-400" colspan="7">Belum ada data pembelian</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Mobile: Cards -->
<div class="md:hidden space-y-3">
    @forelse($purchases as $i => $purchase)
    <div class="bg-white rounded-lg shadow p-4 card-press">
        <div class="flex justify-between items-start mb-2">
            <div class="text-xs text-gray-500">#{{ $i + 1 }}</div>
            <div class="text-xs text-gray-500">{{ $purchase->purchase_date }}</div>
        </div>
        <div class="font-medium text-gray-800">{{ $purchase->vendor->name }}</div>
        <div class="text-sm text-gray-600">{{ $purchase->product->name }}</div>
        <div class="flex justify-between items-center mt-3 pt-3 border-t">
            <div class="text-sm"><span class="text-gray-500">Qty: </span><span class="font-medium">{{ $purchase->quantity }}</span></div>
            <div class="font-bold text-blue-600">Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</div>
        </div>
        <div class="flex justify-end gap-4 mt-3">
            <a href="{{ route('purchases.show', $purchase) }}" class="text-sm text-green-600">Detail</a>
            <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" onsubmit="return confirm('Hapus pembelian ini?')">
                @csrf @method('DELETE')
                <button class="text-sm text-red-600">Hapus</button>
            </form>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-lg shadow p-4 text-center text-gray-400">Belum ada data pembelian</div>
    @endforelse
</div>
@endsection
