@extends('layouts.app')
@section('title', 'Edit Stok Vendor')
@section('subtitle', $vendor->name)

@section('actions')
    <a href="{{ route('vendors.index') }}" class="btn-ghost">
        <x-icon name="arrow-left" class="h-4 w-4" /> Kembali
    </a>
@endsection

@section('content')
<div class="card max-w-xl overflow-hidden">
    <div class="flex items-center gap-4 bg-gradient-to-r from-brand-700 to-brand-600 p-6 text-white">
        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20">
            <x-icon name="archive" class="h-6 w-6" />
        </span>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-brand-50/80">Stok Saat Ini</p>
            <p class="text-3xl font-extrabold tracking-tight">{{ number_format($vendor->stock, 0, ',', '.') }}</p>
        </div>
    </div>

    <form action="{{ route('vendors.update-stock', $vendor) }}" method="POST" class="space-y-5 p-6 sm:p-8">
        @csrf @method('PUT')

        <div>
            <label class="label" for="stock">Stok Baru <span class="text-rose-500">*</span></label>
            <input id="stock" type="number" name="stock" value="{{ $vendor->stock }}" class="input text-lg font-bold" min="0" required autofocus>
            <p class="mt-1.5 text-xs text-slate-400">Masukkan jumlah stok terbaru, bukan selisihnya.</p>
        </div>

        <div class="flex gap-2 border-t border-slate-100 pt-5">
            <button type="submit" class="btn-primary">
                <x-icon name="check" class="h-4 w-4" /> Simpan
            </button>
            <a href="{{ route('vendors.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
