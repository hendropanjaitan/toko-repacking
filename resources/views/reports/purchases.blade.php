@extends('layouts.app')
@section('title', 'Laporan Pembelian')
@section('subtitle', \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') . ' — ' . \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y'))

@section('actions')
    <a href="{{ route('reports.index') }}" class="btn-ghost">
        <x-icon name="arrow-left" class="h-4 w-4" /> Kembali
    </a>
@endsection

@section('content')

<!-- ===== Filter ===== -->
<div class="card mb-4 p-5">
    <form method="GET" class="flex flex-wrap items-end gap-3">
        <div class="min-w-[9rem] flex-1 sm:flex-none">
            <label class="label" for="start_date">Dari Tanggal</label>
            <input id="start_date" type="date" name="start_date" value="{{ $startDate }}" class="input">
        </div>
        <div class="min-w-[9rem] flex-1 sm:flex-none">
            <label class="label" for="end_date">Sampai Tanggal</label>
            <input id="end_date" type="date" name="end_date" value="{{ $endDate }}" class="input">
        </div>
        <button type="submit" class="btn-primary">
            <x-icon name="filter" class="h-4 w-4" /> Terapkan
        </button>
    </form>
</div>

<!-- ===== Total ===== -->
<div class="mb-4 flex flex-wrap items-center gap-3 rounded-2xl bg-gradient-to-r from-sky-600 to-sky-500 p-5 text-white shadow-lg shadow-sky-600/20">
    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/20">
        <x-icon name="cart" class="h-6 w-6" />
    </span>
    <div>
        <p class="text-xs font-semibold uppercase tracking-wide text-sky-50/80">Total Pembelian</p>
        <p class="text-2xl font-extrabold tracking-tight">Rp {{ number_format($totalCost, 0, ',', '.') }}</p>
    </div>
    <span class="ml-auto rounded-full bg-white/15 px-3 py-1.5 text-xs font-bold">{{ $purchases->count() }} transaksi</span>
</div>

<!-- ===== Desktop table ===== -->
<div class="card hidden overflow-hidden md:block">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="border-b border-slate-100 bg-slate-50/80">
                <tr>
                    <th class="th">Tanggal</th>
                    <th class="th">Vendor</th>
                    <th class="th">Barang</th>
                    <th class="th text-right">Qty</th>
                    <th class="th text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($purchases as $purchase)
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="td whitespace-nowrap font-medium text-slate-600">{{ \Carbon\Carbon::parse($purchase->purchase_date)->translatedFormat('d M Y') }}</td>
                        <td class="td font-semibold text-slate-900">{{ $purchase->vendor->name }}</td>
                        <td class="td text-slate-600">{{ $purchase->product->name }}</td>
                        <td class="td text-right tabular-nums">{{ $purchase->quantity }}</td>
                        <td class="td text-right font-bold tabular-nums text-slate-900">Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <x-empty icon="cart" title="Tidak ada data"
                                     desc="Tidak ada pembelian pada rentang tanggal yang dipilih." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if($purchases->count())
                <tfoot>
                    <tr class="bg-slate-50">
                        <td class="td font-bold text-slate-900" colspan="4">Total</td>
                        <td class="td text-right text-base font-extrabold tabular-nums text-sky-600">Rp {{ number_format($totalCost, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>

<!-- ===== Mobile ===== -->
<div class="space-y-3 md:hidden">
    @forelse($purchases as $purchase)
        <div class="card p-4">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="truncate font-bold text-slate-900">{{ $purchase->vendor->name }}</p>
                    <p class="truncate text-sm text-slate-500">{{ $purchase->product->name }} &middot; {{ $purchase->quantity }} ball</p>
                    <p class="mt-1 text-xs text-slate-400">{{ \Carbon\Carbon::parse($purchase->purchase_date)->translatedFormat('d M Y') }}</p>
                </div>
                <span class="shrink-0 font-extrabold tabular-nums text-sky-600">Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</span>
            </div>
        </div>
    @empty
        <div class="card">
            <x-empty icon="cart" title="Tidak ada data"
                     desc="Tidak ada pembelian pada rentang tanggal yang dipilih." />
        </div>
    @endforelse
</div>
@endsection
