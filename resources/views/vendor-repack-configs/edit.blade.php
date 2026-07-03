@extends('layouts.app')
@section('title', 'Edit Konfig Repack')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Konfigurasi Repack</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-lg">
    <form action="{{ route('vendor-repack-configs.update', $vendor_repack_config) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Vendor *</label>
            <select name="vendor_id" class="w-full border rounded px-3 py-2" required>
                @foreach($vendors as $vendor)
                    <option value="{{ $vendor->id }}" {{ old('vendor_id', $vendor_repack_config->vendor_id) == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Barang Induk (Ball) *</label>
            <select name="product_id" class="w-full border rounded px-3 py-2" required>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('product_id', $vendor_repack_config->product_id) == $product->id ? 'selected' : '' }}>{{ $product->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Jumlah Item Rp7.000 per Ball *</label>
            <input type="number" name="qty_7000" value="{{ old('qty_7000', $vendor_repack_config->qty_7000) }}" class="w-full border rounded px-3 py-2" min="0" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Jumlah Item Rp2.000 per Ball *</label>
            <input type="number" name="qty_2000" value="{{ old('qty_2000', $vendor_repack_config->qty_2000) }}" class="w-full border rounded px-3 py-2" min="0" required>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
            <a href="{{ route('vendor-repack-configs.index') }}" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</a>
        </div>
    </form>
</div>
@endsection
