@extends('layouts.app')
@section('title', 'Laporan Penjualan')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold mb-4">Laporan Penjualan</h1>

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
                <th class="p-3 text-left">Customer</th>
                <th class="p-3 text-right">Total</th>
                <th class="p-3 text-left">Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $sale->sale_date }}</td>
                <td class="p-3">{{ $sale->customer_name ?? '-' }}</td>
                <td class="p-3 text-right">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                <td class="p-3">{{ $sale->payment_method ?? '-' }}</td>
            </tr>
            @empty
            <tr><td class="p-3 text-center text-gray-400" colspan="4">Tidak ada data</td></tr>
            @endforelse
        </tbody>
        <tfoot class="bg-gray-50 font-bold">
            <tr>
                <td class="p-3" colspan="2">Total</td>
                <td class="p-3 text-right">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</div>

<!-- Mobile: Cards -->
<div class="md:hidden space-y-3">
    @forelse($sales as $sale)
    <div class="bg-white rounded-lg shadow p-4 card-press">
        <div class="flex justify-between items-start mb-2">
            <div class="text-xs text-gray-500">{{ $sale->sale_date }}</div>
            <div class="font-bold text-green-600">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</div>
        </div>
        <div class="font-medium text-gray-800">{{ $sale->customer_name ?? 'Tanpa Nama' }}</div>
        <div class="text-sm text-gray-600">{{ $sale->payment_method ?? '-' }}</div>
    </div>
    @empty
    <div class="bg-white rounded-lg shadow p-4 text-center text-gray-400">Tidak ada data</div>
    @endforelse

    @if($sales->count() > 0)
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex justify-between items-center font-bold">
            <span>Total</span>
            <span class="text-green-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
        </div>
    </div>
    @endif
</div>
@endsection
