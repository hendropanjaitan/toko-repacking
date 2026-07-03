@extends('layouts.app')
@section('title', 'Tambah Pembelian')

@section('content')
<h1 class="text-2xl font-bold mb-4">Tambah Pembelian</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-lg">
    <form action="{{ route('purchases.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Vendor *</label>
            <select name="vendor_id" class="w-full border rounded px-3 py-2" required>
                <option value="">-- Pilih Vendor --</option>
                @foreach($vendors as $vendor)
                    <option value="{{ $vendor->id }}" {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Barang Induk (Ball) *</label>
            <select name="product_id" class="w-full border rounded px-3 py-2" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>{{ $product->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Tanggal Pembelian *</label>
            <input type="date" name="purchase_date" value="{{ old('purchase_date', date('Y-m-d')) }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Jumlah Ball *</label>
            <input type="number" name="quantity" value="{{ old('quantity', 1) }}" class="w-full border rounded px-3 py-2" min="1" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Harga per Ball (Rp) *</label>
            <input type="number" name="unit_price" value="{{ old('unit_price') }}" class="w-full border rounded px-3 py-2" min="0" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Catatan</label>
            <textarea name="notes" class="w-full border rounded px-3 py-2" rows="2">{{ old('notes') }}</textarea>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
            <a href="{{ route('purchases.index') }}" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</a>
        </div>
    </form>
</div>
@endsection
