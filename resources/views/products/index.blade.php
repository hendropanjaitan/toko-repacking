@extends('layouts.app')
@section('title', 'Barang')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl sm:text-2xl font-bold">Master Barang</h1>
    <a href="{{ route('products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm sm:text-base">+ Tambah</a>
</div>

<!-- Desktop: Table -->
<div class="hidden md:block bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">No</th>
                <th class="p-3 text-left">Nama</th>
                <th class="p-3 text-left">Kategori</th>
                <th class="p-3 text-right">Harga Default</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $i => $product)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $i + 1 }}</td>
                <td class="p-3 font-medium">{{ $product->name }}</td>
                <td class="p-3">
                    @if($product->category == 'ball')
                        <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-xs">Ball</span>
                    @elseif($product->category == 'repack_7000')
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Repack Sedang</span>
                    @else
                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Repack Kecil</span>
                    @endif
                </td>
                <td class="p-3 text-right">Rp {{ number_format($product->default_price, 0, ',', '.') }}</td>
                <td class="p-3 text-center space-x-2">
                    <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:underline">Edit</a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Hapus barang ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td class="p-3 text-center text-gray-400" colspan="5">Belum ada data barang</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Mobile: Cards -->
<div class="md:hidden space-y-3">
    @forelse($products as $i => $product)
    <div class="bg-white rounded-lg shadow p-4 card-press">
        <div class="flex justify-between items-start mb-2">
            <div class="text-xs text-gray-500">#{{ $i + 1 }}</div>
            <div class="text-sm font-bold text-blue-600">Rp {{ number_format($product->default_price, 0, ',', '.') }}</div>
        </div>
        <div class="font-medium text-gray-800">{{ $product->name }}</div>
        <div class="mt-1">
            @if($product->category == 'ball')
                <span class="bg-purple-100 text-purple-700 px-2 py-0.5 rounded text-xs">Ball</span>
            @elseif($product->category == 'repack_7000')
                <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">Repack Sedang</span>
            @else
                <span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded text-xs">Repack Kecil</span>
            @endif
        </div>
        <div class="flex justify-end gap-4 mt-3 pt-3 border-t">
            <a href="{{ route('products.edit', $product) }}" class="text-sm text-blue-600">Edit</a>
            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                @csrf @method('DELETE')
                <button class="text-sm text-red-600">Hapus</button>
            </form>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-lg shadow p-4 text-center text-gray-400">Belum ada data barang</div>
    @endforelse
</div>
@endsection
