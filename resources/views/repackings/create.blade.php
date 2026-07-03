@extends('layouts.app')
@section('title', 'Tambah Repacking')

@section('content')
<h1 class="text-2xl font-bold mb-4">Tambah Repacking</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-lg">
    <form action="{{ route('repackings.store') }}" method="POST">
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
            <label class="block text-sm font-medium mb-1">Tanggal Repacking *</label>
            <input type="date" name="repacking_date" value="{{ old('repacking_date', date('Y-m-d')) }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Jumlah Ball Direpack *</label>
            <input type="number" name="ball_quantity" value="{{ old('ball_quantity', 1) }}" class="w-full border rounded px-3 py-2" min="1" required>
        </div>

        <div class="border-t pt-4 mt-4">
            <h3 class="font-semibold mb-3">Hasil Repacking (Input Manual)</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Qty Ukuran Sedang (Rp7.000) *</label>
                    <input type="number" name="qty_7000" value="{{ old('qty_7000', 0) }}" class="w-full border rounded px-3 py-2" min="0" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Qty Ukuran Kecil (Rp2.000) *</label>
                    <input type="number" name="qty_2000" value="{{ old('qty_2000', 0) }}" class="w-full border rounded px-3 py-2" min="0" required>
                </div>
            </div>
        </div>

        <div class="mb-4 mt-4">
            <label class="block text-sm font-medium mb-1">Catatan</label>
            <textarea name="notes" class="w-full border rounded px-3 py-2" rows="2">{{ old('notes') }}</textarea>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
            <a href="{{ route('repackings.index') }}" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</a>
        </div>
    </form>
</div>
@endsection
