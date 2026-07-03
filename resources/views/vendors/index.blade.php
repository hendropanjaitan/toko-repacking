@extends('layouts.app')
@section('title', 'Vendor')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl sm:text-2xl font-bold">Master Vendor</h1>
    <a href="{{ route('vendors.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm sm:text-base">+ Tambah</a>
</div>

<!-- Desktop: Table -->
<div class="hidden md:block bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-center w-16">No</th>
                <th class="p-3 text-left">Nama Vendor</th>
                <th class="p-3 text-center w-40">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vendors as $i => $vendor)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3 text-center">{{ $i + 1 }}</td>
                <td class="p-3 font-medium">{{ $vendor->name }}</td>
                <td class="p-3 text-center space-x-2">
                    <a href="{{ route('vendors.edit', $vendor) }}" class="text-blue-600 hover:underline">Edit</a>
                    <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" class="inline" onsubmit="return confirm('Hapus vendor ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td class="p-3 text-center text-gray-400" colspan="3">Belum ada data vendor</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Mobile: Cards -->
<div class="md:hidden space-y-3">
    @forelse($vendors as $i => $vendor)
    <div class="bg-white rounded-lg shadow p-4 card-press">
        <div class="flex justify-between items-center">
            <div>
                <div class="text-xs text-gray-500">#{{ $i + 1 }}</div>
                <div class="font-medium text-gray-800">{{ $vendor->name }}</div>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('vendors.edit', $vendor) }}" class="text-sm text-blue-600">Edit</a>
                <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" onsubmit="return confirm('Hapus vendor ini?')">
                    @csrf @method('DELETE')
                    <button class="text-sm text-red-600">Hapus</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-lg shadow p-4 text-center text-gray-400">Belum ada data vendor</div>
    @endforelse
</div>
@endsection
