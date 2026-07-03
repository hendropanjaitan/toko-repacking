@extends('layouts.app')
@section('title', 'Riwayat Stok - ' . $product->name)

@section('content')
<h1 class="text-2xl font-bold mb-4">Riwayat Stok: {{ $product->name }}</h1>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Tanggal</th>
                <th class="p-3 text-left">Tipe</th>
                <th class="p-3 text-right">Qty</th>
                <th class="p-3 text-right">Saldo</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $txn)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $txn->created_at->format('d/m/Y H:i') }}</td>
                <td class="p-3">
                    @if($txn->transaction_type == 'purchase')
                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">Pembelian</span>
                    @elseif($txn->transaction_type == 'repack_in')
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Repack Masuk</span>
                    @elseif($txn->transaction_type == 'repack_out')
                        <span class="bg-orange-100 text-orange-700 px-2 py-1 rounded text-xs">Repack Keluar</span>
                    @else
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Penjualan</span>
                    @endif
                </td>
                <td class="p-3 text-right {{ $txn->quantity < 0 ? 'text-red-600' : 'text-green-600' }}">
                    {{ $txn->quantity > 0 ? '+' : '' }}{{ $txn->quantity }}
                </td>
                <td class="p-3 text-right font-bold">{{ $txn->running_balance }}</td>
            </tr>
            @empty
            <tr><td class="p-3 text-center text-gray-400" colspan="4">Belum ada riwayat</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    <a href="{{ route('stock.index') }}" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Kembali</a>
</div>
@endsection
