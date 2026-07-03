@extends('layouts.app')
@section('title', 'Repacking')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl sm:text-2xl font-bold">Repacking</h1>
    <a href="{{ route('repackings.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm sm:text-base">+ Tambah</a>
</div>

<!-- Desktop: Table -->
<div class="hidden md:block bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">No</th>
                <th class="p-3 text-left">Tanggal</th>
                <th class="p-3 text-left">Vendor</th>
                <th class="p-3 text-left">Barang Induk</th>
                <th class="p-3 text-right">Ball</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($repackings as $i => $repacking)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $i + 1 }}</td>
                <td class="p-3">{{ $repacking->repacking_date }}</td>
                <td class="p-3 font-medium">{{ $repacking->vendor->name }}</td>
                <td class="p-3">{{ $repacking->product->name }}</td>
                <td class="p-3 text-right">{{ $repacking->ball_quantity }}</td>
                <td class="p-3 text-center space-x-2">
                    <a href="{{ route('repackings.show', $repacking) }}" class="text-green-600 hover:underline">Detail</a>
                    <form action="{{ route('repackings.destroy', $repacking) }}" method="POST" class="inline" onsubmit="return confirm('Hapus repacking ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td class="p-3 text-center text-gray-400" colspan="6">Belum ada data repacking</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Mobile: Cards -->
<div class="md:hidden space-y-3">
    @forelse($repackings as $i => $repacking)
    <div class="bg-white rounded-lg shadow p-4 card-press">
        <div class="flex justify-between items-start mb-2">
            <div class="text-xs text-gray-500">#{{ $i + 1 }}</div>
            <div class="text-xs text-gray-500">{{ $repacking->repacking_date }}</div>
        </div>
        <div class="font-medium text-gray-800">{{ $repacking->vendor->name }}</div>
        <div class="text-sm text-gray-600">{{ $repacking->product->name }}</div>
        <div class="grid grid-cols-2 gap-2 mt-3 pt-3 border-t text-sm">
            <div class="bg-green-50 rounded p-2 text-center">
                <div class="text-xs text-gray-500">Sedang (7K)</div>
                <div class="font-bold text-green-600">{{ $repacking->details->where('unit_price', 7000)->sum('quantity') }}</div>
            </div>
            <div class="bg-yellow-50 rounded p-2 text-center">
                <div class="text-xs text-gray-500">Kecil (2K)</div>
                <div class="font-bold text-yellow-600">{{ $repacking->details->where('unit_price', 2000)->sum('quantity') }}</div>
            </div>
        </div>
        <div class="flex justify-between items-center mt-3 pt-3 border-t">
            <div class="text-sm text-gray-500">Ball: <b class="text-gray-800">{{ $repacking->ball_quantity }}</b></div>
            <div class="flex gap-4">
                <a href="{{ route('repackings.show', $repacking) }}" class="text-sm text-green-600">Detail</a>
                <form action="{{ route('repackings.destroy', $repacking) }}" method="POST" onsubmit="return confirm('Hapus repacking ini?')">
                    @csrf @method('DELETE')
                    <button class="text-sm text-red-600">Hapus</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-lg shadow p-4 text-center text-gray-400">Belum ada data repacking</div>
    @endforelse
</div>
@endsection
