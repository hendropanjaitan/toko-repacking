@extends('layouts.app')
@section('title', 'Penjualan')
@section('subtitle', 'Riwayat transaksi penjualan ke customer')

@section('actions')
    <a href="{{ route('sales.create') }}" class="btn-primary">
        <x-icon name="plus" class="h-4 w-4" width="2.2" />
        Tambah Penjualan
    </a>
@endsection

@section('content')
<x-scan-bar class="mb-4" hint="Scan barcode kemasan untuk langsung memulai penjualan baru." />

@php $omzet = collect($sales)->sum('total_amount'); @endphp

@if(count($sales))
    <div class="mb-4 flex flex-wrap items-center gap-3 rounded-2xl bg-gradient-to-r from-emerald-600 to-emerald-500 p-5 text-white shadow-lg shadow-emerald-600/20">
        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/20">
            <x-icon name="banknotes" class="h-6 w-6" />
        </span>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-emerald-50/80">Total Omzet Tercatat</p>
            <p class="text-2xl font-extrabold tracking-tight">Rp {{ number_format($omzet, 0, ',', '.') }}</p>
        </div>
        <span class="ml-auto rounded-full bg-white/15 px-3 py-1.5 text-xs font-bold">{{ count($sales) }} transaksi</span>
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
                    <th class="th">Customer</th>
                    <th class="th">Pembayaran</th>
                    <th class="th text-right">Total</th>
                    <th class="th w-32 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($sales as $i => $sale)
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="td text-center text-slate-400">{{ $i + 1 }}</td>
                        <td class="td whitespace-nowrap font-medium text-slate-600">{{ \Carbon\Carbon::parse($sale->sale_date)->translatedFormat('d M Y') }}</td>
                        <td class="td">
                            <div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-[11px] font-bold text-emerald-700">
                                    {{ Str::upper(Str::substr($sale->customer_name ?: 'U', 0, 2)) }}
                                </span>
                                <span class="font-semibold text-slate-900">{{ $sale->customer_name ?: 'Tanpa Nama' }}</span>
                            </div>
                        </td>
                        <td class="td">
                            <span class="badge bg-slate-100 text-slate-600">{{ $sale->payment_method ?? '-' }}</span>
                        </td>
                        <td class="td text-right font-bold tabular-nums text-emerald-600">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                        <td class="td">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('sales.show', $sale) }}" class="icon-btn-view" title="Detail">
                                    <x-icon name="eye" class="h-[18px] w-[18px]" />
                                </a>
                                <form action="{{ route('sales.destroy', $sale) }}" method="POST" onsubmit="return confirm('Hapus penjualan ini? Stok akan dikembalikan.')">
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
                        <td colspan="6">
                            <x-empty icon="banknotes" title="Belum ada penjualan"
                                     desc="Catat penjualan pertama untuk mulai melihat omzet dan laba."
                                     :href="route('sales.create')" cta="Tambah Penjualan" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ===== Mobile cards ===== -->
<div class="space-y-3 md:hidden">
    @forelse($sales as $sale)
        <div class="card card-press overflow-hidden">
            <div class="flex items-center gap-3 border-b border-slate-100 p-4">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-xs font-bold text-emerald-700">
                    {{ Str::upper(Str::substr($sale->customer_name ?: 'U', 0, 2)) }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-bold text-slate-900">{{ $sale->customer_name ?: 'Tanpa Nama' }}</p>
                    <p class="text-xs text-slate-400">
                        {{ \Carbon\Carbon::parse($sale->sale_date)->translatedFormat('d M Y') }} &middot; {{ $sale->payment_method ?? '-' }}
                    </p>
                </div>
            </div>

            <div class="space-y-2 p-4">
                @foreach($sale->details as $detail)
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <span class="min-w-0 flex-1 truncate text-slate-600">
                            {{ $detail->product->name }}
                            <span class="ml-1 rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-bold text-slate-500">x{{ $detail->quantity }}</span>
                        </span>
                        <span class="shrink-0 font-semibold tabular-nums text-slate-700">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="flex items-center justify-between gap-3 bg-slate-50/70 px-4 py-3">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Total</p>
                    <p class="text-lg font-extrabold tabular-nums text-emerald-600">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</p>
                </div>
                <div class="flex gap-1">
                    <a href="{{ route('sales.show', $sale) }}" class="icon-btn-view bg-white ring-1 ring-slate-200">
                        <x-icon name="eye" class="h-[18px] w-[18px]" />
                    </a>
                    <form action="{{ route('sales.destroy', $sale) }}" method="POST" onsubmit="return confirm('Hapus penjualan ini?')">
                        @csrf @method('DELETE')
                        <button class="icon-btn-del bg-white ring-1 ring-slate-200"><x-icon name="trash" class="h-[18px] w-[18px]" /></button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="card">
            <x-empty icon="banknotes" title="Belum ada penjualan"
                     desc="Catat penjualan pertama untuk mulai melihat omzet dan laba."
                     :href="route('sales.create')" cta="Tambah Penjualan" />
        </div>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const barcodes = @json($barcodes);

        // Scan di daftar penjualan = buka form penjualan baru berisi barang itu
        window.addEventListener('barcode:scan', function (e) {
            const code = e.detail.code;
            const item = barcodes[code];

            if (!item) {
                LyoScanBar.show('error', 'Barcode "' + code + '" belum terdaftar di data barang.');
            } else if (item.type === 'vendor') {
                LyoScanBar.show('error', 'Itu barcode vendor ' + item.name + ', bukan barang jualan.');
            } else {
                LyoScanBar.show('ok', item.name + ' — membuka penjualan baru…');
                window.location = @json(route('sales.create')) + '?scan=' + encodeURIComponent(code);
            }
        });
    })();
</script>
@endpush
