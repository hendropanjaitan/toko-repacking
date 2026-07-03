@extends('layouts.app')
@section('title', 'Konfigurasi Repack')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Konfigurasi Repack per Vendor</h1>
    <a href="{{ route('vendor-repack-configs.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Tambah Konfig</a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">No</th>
                <th class="p-3 text-left">Vendor</th>
                <th class="p-3 text-left">Barang Induk</th>
                <th class="p-3 text-center">Qty Rp7.000/Ball</th>
                <th class="p-3 text-center">Qty Rp2.000/Ball</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($configs as $i => $config)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $i + 1 }}</td>
                <td class="p-3 font-medium">{{ $config->vendor->name }}</td>
                <td class="p-3">{{ $config->product->name }}</td>
                <td class="p-3 text-center">{{ $config->qty_7000 }}</td>
                <td class="p-3 text-center">{{ $config->qty_2000 }}</td>
                <td class="p-3 text-center space-x-2">
                    <a href="{{ route('vendor-repack-configs.edit', $config) }}" class="text-blue-600 hover:underline">Edit</a>
                    <form action="{{ route('vendor-repack-configs.destroy', $config) }}" method="POST" class="inline" onsubmit="return confirm('Hapus konfigurasi ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td class="p-3 text-center text-gray-400" colspan="6">Belum ada konfigurasi repack</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
