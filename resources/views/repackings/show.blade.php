@extends('layouts.app')
@section('title', 'Detail Repacking')
@section('subtitle', \Carbon\Carbon::parse($repacking->repacking_date)->translatedFormat('d F Y'))

@section('actions')
    <a href="{{ route('repackings.index') }}" class="btn-ghost">
        <x-icon name="arrow-left" class="h-4 w-4" /> Kembali
    </a>
@endsection

@section('content')
@php
    $totalNilai = $repacking->details->sum(fn ($d) => $d->quantity * $d->unit_price);
@endphp

<div class="grid gap-4 lg:grid-cols-3">

    <!-- ===== Ringkasan ===== -->
    <div class="card overflow-hidden lg:col-span-1">
        <div class="bg-gradient-to-br from-amber-500 to-amber-400 p-6 text-white">
            <p class="text-xs font-semibold uppercase tracking-wide text-amber-50/90">Ball Direpack</p>
            <p class="mt-1 text-3xl font-extrabold tracking-tight">{{ $repacking->ball_quantity }}</p>
        </div>

        <dl class="divide-y divide-slate-100">
            @foreach([
                ['Tanggal',      \Carbon\Carbon::parse($repacking->repacking_date)->translatedFormat('d M Y'), 'calendar'],
                ['Vendor',       $repacking->vendor->name,  'storefront'],
                ['Barang Induk', $repacking->product->name, 'cube'],
                ['Pembelian',    $repacking->purchase
                                    ? \Carbon\Carbon::parse($repacking->purchase->purchase_date)->translatedFormat('d M Y') . ' · ' . $repacking->purchase->quantity . ' ball'
                                    : 'Tanpa referensi pembelian', 'cart'],
            ] as [$label, $value, $icon])
                <div class="flex items-center gap-3 px-5 py-3.5">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                        <x-icon :name="$icon" class="h-4 w-4" />
                    </span>
                    <dt class="text-sm text-slate-500">{{ $label }}</dt>
                    <dd class="ml-auto text-right text-sm font-bold text-slate-900">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        @if($repacking->notes)
            <div class="border-t border-slate-100 bg-slate-50/70 p-5">
                <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Catatan</p>
                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $repacking->notes }}</p>
            </div>
        @endif
    </div>

    <!-- ===== Hasil ===== -->
    <div class="card overflow-hidden lg:col-span-2">
        <div class="border-b border-slate-100 p-5">
            <h2 class="text-sm font-bold text-slate-800">Hasil Repacking</h2>
            <p class="mt-0.5 text-xs text-slate-500">{{ $repacking->details->count() }} jenis kemasan</p>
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
                    @foreach($repacking->details as $detail)
                        <tr>
                            <td class="td font-semibold text-slate-900">{{ $detail->product->name }}</td>
                            <td class="td text-right tabular-nums">{{ $detail->quantity }}</td>
                            <td class="td text-right tabular-nums text-slate-500">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                            <td class="td text-right font-bold tabular-nums text-slate-900">Rp {{ number_format($detail->quantity * $detail->unit_price, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50">
                        <td class="td font-bold text-slate-900" colspan="3">Total Nilai</td>
                        <td class="td text-right text-base font-extrabold tabular-nums text-amber-600">Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Mobile -->
        <div class="divide-y divide-slate-100 md:hidden">
            @foreach($repacking->details as $detail)
                <div class="flex items-start justify-between gap-3 p-4">
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-slate-900">{{ $detail->product->name }}</p>
                        <p class="mt-0.5 text-xs text-slate-400">{{ $detail->quantity }} × Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</p>
                    </div>
                    <span class="shrink-0 font-bold tabular-nums text-slate-900">Rp {{ number_format($detail->quantity * $detail->unit_price, 0, ',', '.') }}</span>
                </div>
            @endforeach
            <div class="flex items-center justify-between bg-slate-50 p-4">
                <span class="text-sm font-bold text-slate-900">Total Nilai</span>
                <span class="text-lg font-extrabold tabular-nums text-amber-600">Rp {{ number_format($totalNilai, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
