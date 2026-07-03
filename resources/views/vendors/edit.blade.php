@extends('layouts.app')
@section('title', 'Edit Vendor')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Vendor</h1>

<div class="bg-white rounded-lg shadow p-6 max-w-lg">
    <form action="{{ route('vendors.update', $vendor) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nama Vendor *</label>
            <input type="text" name="name" value="{{ old('name', $vendor->name) }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
            <a href="{{ route('vendors.index') }}" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</a>
        </div>
    </form>
</div>
@endsection
