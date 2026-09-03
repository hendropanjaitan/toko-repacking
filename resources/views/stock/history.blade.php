@extends('layouts.app')
@section('title', 'Riwayat Stok')
@section('subtitle', $product->name)

@section('actions')
    <a href="{{ route('stock.index') }}" class="btn-ghost">
        <x-icon name="arrow-left" class="h-4 w-4" /> Kembali
    </a>
@endsection

@section('content')
@php
    $types = [
        'purchase'   => ['label' => 'Pembelian',     'class' => 'bg-sky-50 text-sky-700 ring-1 ring-inset ring-sky-200',           'icon' => 'cart'],
        'repack_in'  => ['label' => 'Repack Masuk',  'class' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200','icon' => 'layers'],
        'repack_out' => ['label' => 'Repack Keluar', 'class' => 'bg-orange-50 text-orange-700 ring-1 ring-inset ring-orange-200',   'icon' => 'layers'],
        'sale'       => ['label' => 'Penjualan',     'class' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200',         'icon' => 'banknotes'],
    ];
@endphp

<!-- ===== Desktop table ===== -->
<div class="card hidden overflow-hidden md:block">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="border-b border-slate-100 bg-slate-50/80">
                <tr>
                    <th class="th">Tanggal</th>
                    <th class="th">Tipe Transaksi</th>
                    <th class="th text-right">Perubahan</th>
                    <th class="th text-right">Saldo Akhir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transactions as $txn)
                    @php $t = $types[$txn->transaction_type] ?? ['label' => $txn->transaction_type, 'class' => 'bg-slate-100 text-slate-600', 'icon' => 'dot']; @endphp
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="td whitespace-nowrap font-medium text-slate-600">{{ $txn->created_at->translatedFormat('d M Y, H:i') }}</td>
                        <td class="td">
                            <span class="badge {{ $t['class'] }}">
                                <x-icon :name="$t['icon']" class="h-3.5 w-3.5" />
                                {{ $t['label'] }}
                            </span>
                        </td>
                        <td class="td text-right">
                            <span class="font-bold tabular-nums {{ $txn->quantity < 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                                {{ $txn->quantity > 0 ? '+' : '' }}{{ $txn->quantity }}
                            </span>
                        </td>
                        <td class="td text-right text-base font-extrabold tabular-nums text-slate-900">{{ $txn->running_balance }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <x-empty icon="clock" title="Belum ada riwayat"
                                     desc="Pergerakan stok akan tercatat otomatis setiap ada transaksi." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ===== Mobile timeline ===== -->
<div class="space-y-3 md:hidden">
    @forelse($transactions as $txn)
        @php $t = $types[$txn->transaction_type] ?? ['label' => $txn->transaction_type, 'class' => 'bg-slate-100 text-slate-600', 'icon' => 'dot']; @endphp
        <div class="card flex items-center gap-3 p-4">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $txn->quantity < 0 ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}">
                <x-icon :name="$t['icon']" class="h-5 w-5" />
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-bold text-slate-900">{{ $t['label'] }}</p>
                <p class="text-xs text-slate-400">{{ $txn->created_at->translatedFormat('d M Y, H:i') }}</p>
            </div>
            <div class="shrink-0 text-right">
                <p class="text-sm font-bold tabular-nums {{ $txn->quantity < 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                    {{ $txn->quantity > 0 ? '+' : '' }}{{ $txn->quantity }}
                </p>
                <p class="text-xs text-slate-400">saldo <b class="text-slate-700">{{ $txn->running_balance }}</b></p>
            </div>
        </div>
    @empty
        <div class="card">
            <x-empty icon="clock" title="Belum ada riwayat"
                     desc="Pergerakan stok akan tercatat otomatis setiap ada transaksi." />
        </div>
    @endforelse
</div>
@endsection
