@extends('layouts.app')
@section('title', 'Edit Vendor')
@section('subtitle', $vendor->name)

@section('actions')
    <a href="{{ route('vendors.index') }}" class="btn-ghost">
        <x-icon name="arrow-left" class="h-4 w-4" /> Kembali
    </a>
@endsection

@section('content')
<div class="card max-w-xl p-6 sm:p-8">
    <form action="{{ route('vendors.update', $vendor) }}" method="POST" class="space-y-5">
        @csrf @method('PUT')

        <div>
            <label class="label" for="name">Nama Vendor <span class="text-rose-500">*</span></label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-slate-400">
                    <x-icon name="storefront" class="h-5 w-5" />
                </span>
                <input id="name" type="text" name="name" value="{{ old('name', $vendor->name) }}" class="input pl-11" required autofocus>
            </div>
        </div>

        <x-barcode-field :value="old('barcode', $vendor->barcode)" :auto="\App\Support\Barcode::forVendor($vendor->id)" />

        <div class="flex gap-2 border-t border-slate-100 pt-5">
            <button type="submit" class="btn-primary">
                <x-icon name="check" class="h-4 w-4" /> Update
            </button>
            <a href="{{ route('vendors.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
