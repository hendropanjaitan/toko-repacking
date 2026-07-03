@extends('layouts.app')
@section('title', 'Edit Stok - ' . $vendor->name)

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Stok: {{ $vendor->name }}</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-md">
    <div class="mb-4 p-4 bg-blue-50 rounded">
        <div class="text-sm text-gray-500">Stok Saat Ini</div>
        <div class="text-3xl font-bold text-blue-600">{{ $vendor->stock }}</div>
    </div>

    <form action="{{ route('vendors.update-stock', $vendor) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Stok Baru *</label>
            <input type="number" name="stock" value="{{ $vendor->stock }}" class="w-full border rounded px-3 py-2 text-lg" min="0" required>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
            <a href="{{ route('vendors.index') }}" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</a>
        </div>
    </form>
</div>
@endsection
