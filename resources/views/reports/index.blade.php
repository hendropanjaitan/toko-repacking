@extends('layouts.app')
@section('title', 'Laporan')
@section('subtitle', 'Pilih laporan yang ingin ditinjau')

@section('content')
@php
    $reports = [
        [
            'route' => 'reports.purchases',
            'icon'  => 'cart',
            'title' => 'Laporan Pembelian',
            'desc'  => 'Rekap barang yang dibeli dari tiap vendor beserta biayanya.',
            'tone'  => 'bg-sky-50 text-sky-600',
            'glow'  => 'group-hover:ring-sky-200',
        ],
        [
            'route' => 'reports.sales',
            'icon'  => 'banknotes',
            'title' => 'Laporan Penjualan',
            'desc'  => 'Detail transaksi penjualan ke customer per periode.',
            'tone'  => 'bg-emerald-50 text-emerald-600',
            'glow'  => 'group-hover:ring-emerald-200',
        ],
        [
            'route' => 'reports.profit',
            'icon'  => 'trend-up',
            'title' => 'Laporan Laba',
            'desc'  => 'Selisih penjualan dan pembelian, dirinci per vendor.',
            'tone'  => 'bg-amber-50 text-amber-600',
            'glow'  => 'group-hover:ring-amber-200',
        ],
    ];
@endphp

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach($reports as $r)
        <a href="{{ route($r['route']) }}" class="card card-hover card-press group flex flex-col p-6 {{ $r['glow'] }}">
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl {{ $r['tone'] }}">
                <x-icon :name="$r['icon']" class="h-6 w-6" />
            </span>
            <h2 class="mt-4 text-base font-bold text-slate-900">{{ $r['title'] }}</h2>
            <p class="mt-1.5 flex-1 text-sm leading-relaxed text-slate-500">{{ $r['desc'] }}</p>
            <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-bold text-brand-700">
                Buka laporan
                <x-icon name="chevron-right" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" width="2.5" />
            </span>
        </a>
    @endforeach
</div>
@endsection
