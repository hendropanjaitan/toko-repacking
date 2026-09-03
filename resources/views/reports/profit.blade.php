@extends('layouts.app')
@section('title', 'Laporan Laba')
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

<!-- ===== Ringkasan ===== -->
<div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
    <div class="card relative overflow-hidden p-5">
        <span class="absolute inset-x-0 top-0 h-1 bg-emerald-500"></span>
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Total Penjualan</p>
                <p class="mt-2 text-2xl font-extrabold tracking-tight text-emerald-600">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
            </div>
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <x-icon name="trend-up" class="h-5 w-5" />
            </span>
        </div>
    </div>

    <div class="card relative overflow-hidden p-5">
        <span class="absolute inset-x-0 top-0 h-1 bg-rose-500"></span>
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Total Pembelian</p>
                <p class="mt-2 text-2xl font-extrabold tracking-tight text-rose-600">Rp {{ number_format($totalPurchases, 0, ',', '.') }}</p>
            </div>
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                <x-icon name="trend-down" class="h-5 w-5" />
            </span>
        </div>
    </div>

    <div class="card relative overflow-hidden bg-slate-900 p-5 ring-slate-900">
        <span class="absolute inset-x-0 top-0 h-1 {{ $totalProfit >= 0 ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Laba Bersih</p>
                <p class="mt-2 text-2xl font-extrabold tracking-tight {{ $totalProfit >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                    Rp {{ number_format($totalProfit, 0, ',', '.') }}
                </p>
            </div>
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-white">
                <x-icon name="wallet" class="h-5 w-5" />
            </span>
        </div>
    </div>
</div>

<!-- ===== Per vendor ===== -->
<div class="card overflow-hidden">
    <div class="border-b border-slate-100 p-5">
        <h2 class="text-sm font-bold text-slate-800">Pembelian per Vendor</h2>
        <p class="mt-0.5 text-xs text-slate-500">Rincian biaya yang dikeluarkan untuk tiap vendor</p>
    </div>

    <!-- Desktop -->
    <div class="hidden md:block">
        <table class="w-full">
            <thead class="border-b border-slate-100 bg-slate-50/80">
                <tr>
                    <th class="th">Vendor</th>
                    <th class="th text-right">Total Beli</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($vendorProfits as $vp)
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="td">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                                    <x-icon name="storefront" class="h-[18px] w-[18px]" />
                                </span>
                                <span class="font-semibold text-slate-900">{{ $vp['vendor']->name }}</span>
                            </div>
                        </td>
                        <td class="td text-right font-bold tabular-nums text-slate-900">Rp {{ number_format($vp['total_cost'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2">
                            <x-empty icon="storefront" title="Tidak ada data"
                                     desc="Belum ada pembelian pada rentang tanggal yang dipilih." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile -->
    <div class="divide-y divide-slate-100 md:hidden">
        @forelse($vendorProfits as $vp)
            <div class="flex items-center gap-3 p-4">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                    <x-icon name="storefront" class="h-5 w-5" />
                </span>
                <span class="min-w-0 flex-1 truncate font-semibold text-slate-900">{{ $vp['vendor']->name }}</span>
                <span class="shrink-0 font-extrabold tabular-nums text-slate-900">Rp {{ number_format($vp['total_cost'], 0, ',', '.') }}</span>
            </div>
        @empty
            <x-empty icon="storefront" title="Tidak ada data"
                     desc="Belum ada pembelian pada rentang tanggal yang dipilih." />
        @endforelse
    </div>
</div>
@endsection
