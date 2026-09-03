@extends('layouts.app')
@section('title', 'Detail Penjualan')
@section('subtitle', \Carbon\Carbon::parse($sale->sale_date)->translatedFormat('d F Y'))

@section('actions')
    <a href="{{ route('sales.index') }}" class="btn-ghost">
        <x-icon name="arrow-left" class="h-4 w-4" /> Kembali
    </a>
@endsection

@section('content')
<div class="grid gap-4 lg:grid-cols-3">

    <!-- ===== Ringkasan ===== -->
    <div class="card overflow-hidden lg:col-span-1">
        <div class="bg-gradient-to-br from-emerald-600 to-emerald-500 p-6 text-white">
            <p class="text-xs font-semibold uppercase tracking-wide text-emerald-50/80">Total Penjualan</p>
            <p class="mt-1 text-3xl font-extrabold tracking-tight">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</p>
        </div>

        <dl class="divide-y divide-slate-100">
            @foreach([
                ['Tanggal',    \Carbon\Carbon::parse($sale->sale_date)->translatedFormat('d M Y'), 'calendar'],
                ['Customer',   $sale->customer_name ?: '—', 'user'],
                ['Pembayaran', $sale->payment_method ?: '—', 'wallet'],
            ] as [$label, $value, $icon])
                <div class="flex items-center gap-3 px-5 py-3.5">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                        <x-icon :name="$icon" class="h-4 w-4" />
                    </span>
                    <dt class="text-sm text-slate-500">{{ $label }}</dt>
                    <dd class="ml-auto text-sm font-bold text-slate-900">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        @if($sale->notes)
            <div class="border-t border-slate-100 bg-slate-50/70 p-5">
                <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Catatan</p>
                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $sale->notes }}</p>
            </div>
        @endif
    </div>

    <!-- ===== Item ===== -->
    <div class="card overflow-hidden lg:col-span-2">
        <div class="border-b border-slate-100 p-5">
            <h2 class="text-sm font-bold text-slate-800">Item Penjualan</h2>
            <p class="mt-0.5 text-xs text-slate-500">{{ $sale->details->count() }} jenis barang</p>
        </div>

        <!-- Desktop -->
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full">
                <thead class="border-b border-slate-100 bg-slate-50/80">
                    <tr>
                        <th class="th">Produk</th>
                        <th class="th text-right">Qty</th>
                        <th class="th text-right">Harga</th>
                        <th class="th text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($sale->details as $detail)
                        <tr>
                            <td class="td font-semibold text-slate-900">{{ $detail->product->name }}</td>
                            <td class="td text-right tabular-nums">{{ $detail->quantity }}</td>
                            <td class="td text-right tabular-nums text-slate-500">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                            <td class="td text-right font-bold tabular-nums text-slate-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50">
                        <td class="td font-bold text-slate-900" colspan="3">Total</td>
                        <td class="td text-right text-base font-extrabold tabular-nums text-emerald-600">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Mobile -->
        <div class="divide-y divide-slate-100 md:hidden">
            @foreach($sale->details as $detail)
                <div class="flex items-start justify-between gap-3 p-4">
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-slate-900">{{ $detail->product->name }}</p>
                        <p class="mt-0.5 text-xs text-slate-400">{{ $detail->quantity }} × Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</p>
                    </div>
                    <span class="shrink-0 font-bold tabular-nums text-slate-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
            <div class="flex items-center justify-between bg-slate-50 p-4">
                <span class="text-sm font-bold text-slate-900">Total</span>
                <span class="text-lg font-extrabold tabular-nums text-emerald-600">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
