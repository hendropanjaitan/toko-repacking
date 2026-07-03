@extends('layouts.app')
@section('title', 'Stok')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold mb-4">Manajemen Stok</h1>

<!-- Desktop: Table -->
<div class="hidden md:block bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">No</th>
                <th class="p-3 text-left">Nama Barang</th>
                <th class="p-3 text-left">Kategori</th>
                <th class="p-3 text-right">Stok Saat Ini</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stockData as $i => $item)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $i + 1 }}</td>
                <td class="p-3 font-medium">{{ $item['product']->name }}</td>
                <td class="p-3">
                    @if($item['product']->category == 'ball')
                        <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-xs">Ball</span>
                    @elseif($item['product']->category == 'repack_7000')
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Repack Sedang</span>
                    @else
                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Repack Kecil</span>
                    @endif
                </td>
                <td class="p-3 text-right font-bold {{ $item['balance'] < 0 ? 'text-red-600' : '' }}">{{ $item['balance'] }}</td>
                <td class="p-3 text-center">
                    <a href="{{ route('stock.history', $item['product']) }}" class="text-blue-600 hover:underline">Riwayat</a>
                </td>
            </tr>
            @empty
            <tr><td class="p-3 text-center text-gray-400" colspan="5">Belum ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Mobile: Cards -->
<div class="md:hidden space-y-3">
    @forelse($stockData as $i => $item)
    <div class="bg-white rounded-lg shadow p-4 card-press">
        <div class="flex justify-between items-center">
            <div>
                <div class="font-medium text-gray-800">{{ $item['product']->name }}</div>
                @if($item['product']->category == 'ball')
                    <span class="bg-purple-100 text-purple-700 px-2 py-0.5 rounded text-xs">Ball</span>
                @elseif($item['product']->category == 'repack_7000')
                    <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">Repack Sedang</span>
                @else
                    <span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded text-xs">Repack Kecil</span>
                @endif
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold {{ $item['balance'] < 0 ? 'text-red-600' : '' }}">{{ $item['balance'] }}</div>
            </div>
        </div>
        <div class="flex justify-end mt-3 pt-3 border-t">
            <a href="{{ route('stock.history', $item['product']) }}" class="text-sm text-blue-600">Riwayat</a>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-lg shadow p-4 text-center text-gray-400">Belum ada data</div>
    @endforelse
</div>
@endsection
