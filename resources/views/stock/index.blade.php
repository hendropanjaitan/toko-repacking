@extends('layouts.app')
@section('title', 'Stok')
@section('subtitle', 'Posisi stok terkini per barang')

@section('content')
@php
    $totalStok = collect($stockData)->sum('balance');
    $minus     = collect($stockData)->filter(fn ($i) => $i['balance'] < 0)->count();
@endphp

<!-- ===== Summary strip ===== -->
<div class="mb-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
    <div class="card p-4">
        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Jenis Barang</p>
        <p class="mt-1.5 text-2xl font-extrabold tracking-tight text-slate-900">{{ count($stockData) }}</p>
    </div>
    <div class="card p-4">
        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Total Unit</p>
        <p class="mt-1.5 text-2xl font-extrabold tracking-tight text-slate-900">{{ number_format($totalStok, 0, ',', '.') }}</p>
    </div>
    <div class="card col-span-2 p-4 sm:col-span-1">
        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Stok Minus</p>
        <p class="mt-1.5 text-2xl font-extrabold tracking-tight {{ $minus > 0 ? 'text-rose-600' : 'text-slate-900' }}">{{ $minus }}</p>
    </div>
</div>

<!-- ===== Desktop table ===== -->
<div class="card hidden overflow-hidden md:block">
    <table class="w-full">
        <thead class="border-b border-slate-100 bg-slate-50/80">
            <tr>
                <th class="th w-16 text-center">#</th>
                <th class="th">Nama Barang</th>
                <th class="th">Kategori</th>
                <th class="th text-right">Stok Saat Ini</th>
                <th class="th w-32 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($stockData as $i => $item)
                <tr class="transition hover:bg-slate-50/70">
                    <td class="td text-center text-slate-400">{{ $i + 1 }}</td>
                    <td class="td font-semibold text-slate-900">{{ $item['product']->name }}</td>
                    <td class="td"><x-category-badge :category="$item['product']->category" /></td>
                    <td class="td text-right">
                        <span class="text-lg font-extrabold tabular-nums {{ $item['balance'] < 0 ? 'text-rose-600' : 'text-slate-900' }}">{{ number_format($item['balance'], 0, ',', '.') }}</span>
                    </td>
                    <td class="td text-center">
                        <a href="{{ route('stock.history', $item['product']) }}" class="btn-ghost btn-sm">
                            <x-icon name="clock" class="h-4 w-4" /> Riwayat
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <x-empty icon="clipboard" title="Belum ada data stok"
                                 desc="Stok akan muncul setelah ada pembelian, repacking, atau penjualan." />
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- ===== Mobile cards ===== -->
<div class="space-y-3 md:hidden">
    @forelse($stockData as $item)
        <div class="card card-press p-4">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0 flex-1">
                    <p class="truncate font-bold text-slate-900">{{ $item['product']->name }}</p>
                    <div class="mt-1.5"><x-category-badge :category="$item['product']->category" /></div>
                </div>
                <div class="shrink-0 text-right">
                    <p class="text-3xl font-extrabold tabular-nums leading-none {{ $item['balance'] < 0 ? 'text-rose-600' : 'text-slate-900' }}">{{ $item['balance'] }}</p>
                    <p class="mt-1 text-[11px] font-medium text-slate-400">unit</p>
                </div>
            </div>
            <div class="mt-3 border-t border-slate-100 pt-3">
                <a href="{{ route('stock.history', $item['product']) }}" class="flex items-center justify-center gap-2 rounded-lg bg-slate-50 py-2 text-xs font-semibold text-slate-600 transition active:scale-95">
                    <x-icon name="clock" class="h-4 w-4" /> Lihat Riwayat
                </a>
            </div>
        </div>
    @empty
        <div class="card">
            <x-empty icon="clipboard" title="Belum ada data stok"
                     desc="Stok akan muncul setelah ada pembelian, repacking, atau penjualan." />
        </div>
    @endforelse
</div>
@endsection
