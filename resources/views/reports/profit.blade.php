@extends('layouts.app')
@section('title', 'Laporan Laba')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold mb-4">Laporan Laba</h1>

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

<!-- Summary Cards -->
<div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-6">
    <div class="bg-white rounded-lg shadow p-4">
        <div class="text-sm text-gray-500">Total Penjualan</div>
        <div class="text-lg sm:text-xl font-bold text-green-600">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="text-sm text-gray-500">Total Pembelian</div>
        <div class="text-lg sm:text-xl font-bold text-red-600">Rp {{ number_format($totalPurchases, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-4 col-span-2 md:col-span-1">
        <div class="text-sm text-gray-500">Laba Bersih</div>
        <div class="text-lg sm:text-xl font-bold {{ $totalProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">Rp {{ number_format($totalProfit, 0, ',', '.') }}</div>
    </div>
</div>

<!-- Desktop: Table -->
<div class="hidden md:block bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Vendor</th>
                <th class="p-3 text-right">Total Beli</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vendorProfits as $vp)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3 font-medium">{{ $vp['vendor']->name }}</td>
                <td class="p-3 text-right">Rp {{ number_format($vp['total_cost'], 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td class="p-3 text-center text-gray-400" colspan="2">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Mobile: Cards -->
<div class="md:hidden space-y-3">
    @forelse($vendorProfits as $vp)
    <div class="bg-white rounded-lg shadow p-4 card-press">
        <div class="flex justify-between items-center">
            <div class="font-medium text-gray-800">{{ $vp['vendor']->name }}</div>
            <div class="font-bold text-blue-600">Rp {{ number_format($vp['total_cost'], 0, ',', '.') }}</div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-lg shadow p-4 text-center text-gray-400">Tidak ada data</div>
    @endforelse
</div>
@endsection
