@extends('layouts.app')
@section('title', 'Detail Pembelian')
@section('subtitle', \Carbon\Carbon::parse($purchase->purchase_date)->translatedFormat('d F Y'))

@section('actions')
    <a href="{{ route('purchases.index') }}" class="btn-ghost">
        <x-icon name="arrow-left" class="h-4 w-4" /> Kembali
    </a>
@endsection

@section('content')
<div class="card max-w-2xl overflow-hidden">
    <div class="bg-gradient-to-br from-sky-600 to-sky-500 p-6 text-white">
        <p class="text-xs font-semibold uppercase tracking-wide text-sky-50/80">Total Biaya</p>
        <p class="mt-1 text-3xl font-extrabold tracking-tight">Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</p>
        <p class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-bold">
            <x-icon name="archive" class="h-3.5 w-3.5" /> {{ $purchase->quantity }} ball
        </p>
    </div>

    <dl class="divide-y divide-slate-100">
        @foreach([
            ['Tanggal', \Carbon\Carbon::parse($purchase->purchase_date)->translatedFormat('d M Y'), 'calendar'],
            ['Vendor',  $purchase->vendor->name,  'storefront'],
            ['Barang',  $purchase->product->name, 'cube'],
            ['Jumlah',  $purchase->quantity . ' ball', 'archive'],
        ] as [$label, $value, $icon])
            <div class="flex items-center gap-3 px-5 py-4">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500">
                    <x-icon :name="$icon" class="h-[18px] w-[18px]" />
                </span>
                <dt class="text-sm text-slate-500">{{ $label }}</dt>
                <dd class="ml-auto text-right text-sm font-bold text-slate-900">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    @if($purchase->notes)
        <div class="border-t border-slate-100 bg-slate-50/70 p-5">
            <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Catatan</p>
            <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $purchase->notes }}</p>
        </div>
    @endif
</div>
@endsection
