@extends('layouts.app')
@section('title', 'Pembelian')
@section('subtitle', 'Riwayat pembelian barang dari vendor')

@section('actions')
    <a href="{{ route('purchases.create') }}" class="btn-primary">
        <x-icon name="plus" class="h-4 w-4" width="2.2" />
        Tambah Pembelian
    </a>
@endsection

@section('content')
@php $totalBiaya = collect($purchases)->sum('total_cost'); @endphp

@if(count($purchases))
    <div class="mb-4 flex flex-wrap items-center gap-3 rounded-2xl bg-gradient-to-r from-sky-600 to-sky-500 p-5 text-white shadow-lg shadow-sky-600/20">
        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/20">
            <x-icon name="cart" class="h-6 w-6" />
        </span>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-sky-50/80">Total Biaya Pembelian</p>
            <p class="text-2xl font-extrabold tracking-tight">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</p>
        </div>
        <span class="ml-auto rounded-full bg-white/15 px-3 py-1.5 text-xs font-bold">{{ count($purchases) }} transaksi</span>
    </div>
@endif

<!-- ===== Desktop table ===== -->
<div class="card hidden overflow-hidden md:block">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="border-b border-slate-100 bg-slate-50/80">
                <tr>
                    <th class="th w-16 text-center">#</th>
                    <th class="th">Tanggal</th>
                    <th class="th">Vendor</th>
                    <th class="th">Barang</th>
                    <th class="th text-right">Qty</th>
                    <th class="th text-right">Total</th>
                    <th class="th w-32 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($purchases as $i => $purchase)
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="td text-center text-slate-400">{{ $i + 1 }}</td>
                        <td class="td whitespace-nowrap font-medium text-slate-600">{{ \Carbon\Carbon::parse($purchase->purchase_date)->translatedFormat('d M Y') }}</td>
                        <td class="td">
                            <div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                                    <x-icon name="storefront" class="h-4 w-4" />
                                </span>
                                <span class="font-semibold text-slate-900">{{ $purchase->vendor->name }}</span>
                            </div>
                        </td>
                        <td class="td text-slate-600">{{ $purchase->product->name }}</td>
                        <td class="td text-right font-bold tabular-nums text-slate-900">{{ number_format($purchase->quantity, 0, ',', '.') }}</td>
                        <td class="td text-right font-bold tabular-nums text-sky-600">Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</td>
                        <td class="td">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('purchases.show', $purchase) }}" class="icon-btn-view" title="Detail">
                                    <x-icon name="eye" class="h-[18px] w-[18px]" />
                                </a>
                                <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" onsubmit="return confirm('Hapus pembelian ini? Stok akan disesuaikan.')">
                                    @csrf @method('DELETE')
                                    <button class="icon-btn-del" title="Hapus">
                                        <x-icon name="trash" class="h-[18px] w-[18px]" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <x-empty icon="cart" title="Belum ada pembelian"
                                     desc="Catat pembelian barang ball dari vendor untuk menambah stok."
                                     :href="route('purchases.create')" cta="Tambah Pembelian" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ===== Mobile cards ===== -->
<div class="space-y-3 md:hidden">
    @forelse($purchases as $purchase)
        <div class="card card-press p-4">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                    <x-icon name="storefront" class="h-5 w-5" />
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-bold text-slate-900">{{ $purchase->vendor->name }}</p>
                    <p class="truncate text-sm text-slate-500">{{ $purchase->product->name }}</p>
                </div>
                <span class="shrink-0 text-xs font-medium text-slate-400">{{ \Carbon\Carbon::parse($purchase->purchase_date)->translatedFormat('d M') }}</span>
            </div>

            <div class="mt-3 flex items-center justify-between gap-3 border-t border-slate-100 pt-3">
                <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-bold text-slate-600">
                    <x-icon name="archive" class="h-3.5 w-3.5" /> {{ $purchase->quantity }} ball
                </span>
                <span class="text-lg font-extrabold tabular-nums text-sky-600">Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</span>
            </div>

            <div class="mt-3 flex justify-end gap-1">
                <a href="{{ route('purchases.show', $purchase) }}" class="btn-ghost btn-sm">
                    <x-icon name="eye" class="h-4 w-4" /> Detail
                </a>
                <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" onsubmit="return confirm('Hapus pembelian ini?')">
                    @csrf @method('DELETE')
                    <button class="btn-sm inline-flex items-center gap-2 rounded-lg bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-600 transition active:scale-95">
                        <x-icon name="trash" class="h-4 w-4" /> Hapus
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="card">
            <x-empty icon="cart" title="Belum ada pembelian"
                     desc="Catat pembelian barang ball dari vendor untuk menambah stok."
                     :href="route('purchases.create')" cta="Tambah Pembelian" />
        </div>
    @endforelse
</div>
@endsection
