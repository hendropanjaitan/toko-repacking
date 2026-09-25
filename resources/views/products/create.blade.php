@extends('layouts.app')
@section('title', 'Tambah Barang')
@section('subtitle', 'Daftarkan produk baru ke master barang')

@section('actions')
    <a href="{{ route('products.index') }}" class="btn-ghost">
        <x-icon name="arrow-left" class="h-4 w-4" /> Kembali
    </a>
@endsection

@section('content')
<div class="card max-w-2xl p-6 sm:p-8">
    <form action="{{ route('products.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="label" for="name">Nama Barang <span class="text-rose-500">*</span></label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="input" placeholder="Contoh: Kerupuk Bawang" required>
        </div>

        <div>
            <label class="label" for="category">Kategori <span class="text-rose-500">*</span></label>
            <select id="category" name="category" class="input" required>
                <option value="">— Pilih Kategori —</option>
                <option value="ball" {{ old('category') == 'ball' ? 'selected' : '' }}>Ball (Barang Induk)</option>
                <option value="repack_7000" {{ old('category') == 'repack_7000' ? 'selected' : '' }}>Repack Ukuran Sedang</option>
                <option value="repack_2000" {{ old('category') == 'repack_2000' ? 'selected' : '' }}>Repack Ukuran Kecil</option>
            </select>
        </div>

        <div>
            <label class="label" for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="input" placeholder="Catatan tambahan (opsional)">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="label" for="default_price">Harga Default <span class="text-rose-500">*</span></label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-sm font-semibold text-slate-400">Rp</span>
                <input id="default_price" type="number" name="default_price" value="{{ old('default_price', 0) }}" class="input pl-11" min="0" required>
            </div>
        </div>

        <x-barcode-field :value="old('barcode')" />

        <div class="flex gap-2 border-t border-slate-100 pt-5">
            <button type="submit" class="btn-primary">
                <x-icon name="check" class="h-4 w-4" /> Simpan
            </button>
            <a href="{{ route('products.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
