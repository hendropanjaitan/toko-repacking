@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold mb-6">Laporan</h1>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
    <a href="{{ route('reports.purchases') }}" class="block bg-white rounded-lg shadow p-6 hover:shadow-lg transition card-press">
        <div class="text-blue-600 text-3xl mb-2">📦</div>
        <h2 class="text-lg font-semibold">Laporan Pembelian</h2>
        <p class="text-sm text-gray-500">Lihat detail pembelian dari vendor</p>
    </a>

    <a href="{{ route('reports.sales') }}" class="block bg-white rounded-lg shadow p-6 hover:shadow-lg transition card-press">
        <div class="text-green-600 text-3xl mb-2">💰</div>
        <h2 class="text-lg font-semibold">Laporan Penjualan</h2>
        <p class="text-sm text-gray-500">Lihat detail penjualan ke customer</p>
    </a>

    <a href="{{ route('reports.profit') }}" class="block bg-white rounded-lg shadow p-6 hover:shadow-lg transition card-press">
        <div class="text-yellow-600 text-3xl mb-2">📈</div>
        <h2 class="text-lg font-semibold">Laporan Laba</h2>
        <p class="text-sm text-gray-500">Hitung laba per vendor dan total</p>
    </a>
</div>
@endsection
