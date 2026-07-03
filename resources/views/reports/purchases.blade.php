@extends('layouts.app')
@section('title', 'Laporan Pembelian')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold mb-4">Laporan Pembelian</h1>

<div class="bg-white rounded-lg shadow p-4 mb-4">
    <form method="GET" class="flex gap-4 items-end flex-wrap">
        <div>
            <label class="block text-sm font-medium mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="border rounded px-3 py-2">
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Filter</button>
    </form>
</div>

<!-- Desktop: Table -->
<div class="hidden md:block bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Tanggal</th>
                <th class="p-3 text-left">Vendor</th>
                <th class="p-3 text-left">Barang</th>
                <th class="p-3 text-right">Qty</th>
                <th class="p-3 text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($purchases as $purchase)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $purchase->purchase_date }}</td>
                <td class="p-3">{{ $purchase->vendor->name }}</td>
                <td class="p-3">{{ $purchase->product->name }}</td>
                <td class="p-3 text-right">{{ $purchase->quantity }}</td>
                <td class="p-3 text-right">Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td class="p-3 text-center text-gray-400" colspan="5">Tidak ada data</td></tr>
            @endforelse
        </tbody>
        <tfoot class="bg-gray-50 font-bold">
            <tr>
                <td class="p-3" colspan="4">Total</td>
                <td class="p-3 text-right">Rp {{ number_format($totalCost, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</div>

<!-- Mobile: Cards -->
<div class="md:hidden space-y-3">
    @forelse($purchases as $purchase)
    <div class="bg-white rounded-lg shadow p-4 card-press">
        <div class="flex justify-between items-start mb-2">
            <div class="text-xs text-gray-500">{{ $purchase->purchase_date }}</div>
            <div class="font-bold text-blue-600">Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</div>
        </div>
        <div class="font-medium text-gray-800">{{ $purchase->vendor->name }}</div>
        <div class="text-sm text-gray-600">{{ $purchase->product->name }} - Qty: {{ $purchase->quantity }}</div>
    </div>
    @empty
    <div class="bg-white rounded-lg shadow p-4 text-center text-gray-400">Tidak ada data</div>
    @endforelse

    @if($purchases->count() > 0)
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex justify-between items-center font-bold">
            <span>Total</span>
            <span class="text-blue-600">Rp {{ number_format($totalCost, 0, ',', '.') }}</span>
        </div>
    </div>
    @endif
</div>
@endsection
