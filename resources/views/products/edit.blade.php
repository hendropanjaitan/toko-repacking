@extends('layouts.app')
@section('title', 'Edit Barang')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Barang</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-lg">
    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nama Barang *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Kategori *</label>
            <select name="category" class="w-full border rounded px-3 py-2" required>
                <option value="ball" {{ old('category', $product->category) == 'ball' ? 'selected' : '' }}>Ball (Barang Induk)</option>
                <option value="repack_7000" {{ old('category', $product->category) == 'repack_7000' ? 'selected' : '' }}>Repack Ukuran Sedang</option>
                <option value="repack_2000" {{ old('category', $product->category) == 'repack_2000' ? 'selected' : '' }}>Repack Ukuran Kecil</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Deskripsi</label>
            <textarea name="description" class="w-full border rounded px-3 py-2" rows="3">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Harga Default (Rp) *</label>
            <input type="number" name="default_price" value="{{ old('default_price', $product->default_price) }}" class="w-full border rounded px-3 py-2" min="0" required>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
            <a href="{{ route('products.index') }}" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</a>
        </div>
    </form>
</div>
@endsection
