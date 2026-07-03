@extends('layouts.app')
@section('title', 'Penjualan')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl sm:text-2xl font-bold">Penjualan</h1>
    <a href="{{ route('sales.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm sm:text-base">+ Tambah</a>
</div>

<!-- Desktop: Table -->
<div class="hidden md:block bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">No</th>
                <th class="p-3 text-left">Tanggal</th>
                <th class="p-3 text-left">Customer</th>
                <th class="p-3 text-right">Total</th>
                <th class="p-3 text-left">Pembayaran</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $i => $sale)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $i + 1 }}</td>
                <td class="p-3">{{ $sale->sale_date }}</td>
                <td class="p-3 font-medium">{{ $sale->customer_name ?? '-' }}</td>
                <td class="p-3 text-right">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                <td class="p-3">{{ $sale->payment_method ?? '-' }}</td>
                <td class="p-3 text-center space-x-2">
                    <a href="{{ route('sales.show', $sale) }}" class="text-green-600 hover:underline">Detail</a>
                    <form action="{{ route('sales.destroy', $sale) }}" method="POST" class="inline" onsubmit="return confirm('Hapus penjualan ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td class="p-3 text-center text-gray-400" colspan="6">Belum ada data penjualan</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Mobile: Cards -->
<div class="md:hidden space-y-3">
    @forelse($sales as $i => $sale)
    <div class="bg-white rounded-lg shadow p-4 card-press">
        <div class="flex justify-between items-start mb-2">
            <div class="text-xs text-gray-500">#{{ $i + 1 }}</div>
            <div class="text-xs text-gray-500">{{ $sale->sale_date }}</div>
        </div>
        <div class="font-medium text-gray-800">{{ $sale->customer_name ?? 'Tanpa Nama' }}</div>
        <div class="text-sm text-gray-600">{{ $sale->payment_method ?? '-' }}</div>
        <div class="mt-3 pt-3 border-t space-y-1 text-sm">
            @foreach($sale->details as $detail)
            <div class="flex justify-between">
                <span>{{ $detail->product->name }} x{{ $detail->quantity }}</span>
                <span class="font-medium">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
        <div class="flex justify-between items-center mt-3 pt-3 border-t">
            <div class="text-sm text-gray-500">Total</div>
            <div class="font-bold text-green-600">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</div>
        </div>
        <div class="flex justify-end gap-4 mt-3">
            <a href="{{ route('sales.show', $sale) }}" class="text-sm text-green-600">Detail</a>
            <form action="{{ route('sales.destroy', $sale) }}" method="POST" onsubmit="return confirm('Hapus penjualan ini?')">
                @csrf @method('DELETE')
                <button class="text-sm text-red-600">Hapus</button>
            </form>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-lg shadow p-4 text-center text-gray-400">Belum ada data penjualan</div>
    @endforelse
</div>
@endsection
