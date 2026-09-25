@extends('layouts.app')
@section('title', 'Barang')
@section('subtitle', 'Daftar produk ball dan hasil repacking')

@section('actions')
    <a href="{{ route('products.create') }}" class="btn-primary">
        <x-icon name="plus" class="h-4 w-4" width="2.2" />
        Tambah Barang
    </a>
@endsection

@section('content')

<!-- ===== Desktop table ===== -->
<div class="card hidden overflow-hidden md:block">
    <table class="w-full">
        <thead class="border-b border-slate-100 bg-slate-50/80">
            <tr>
                <th class="th w-16 text-center">#</th>
                <th class="th">Nama Barang</th>
                <th class="th">Kategori</th>
                <th class="th text-right">Harga Default</th>
                <th class="th w-32 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($products as $i => $product)
                <tr class="transition hover:bg-slate-50/70">
                    <td class="td text-center text-slate-400">{{ $i + 1 }}</td>
                    <td class="td">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500">
                                <x-icon name="cube" class="h-[18px] w-[18px]" />
                            </span>
                            <span class="flex flex-col">
                                <span class="font-semibold text-slate-900">{{ $product->name }}</span>
                                <span class="mt-0.5 inline-flex items-center gap-1 font-mono text-[11px] text-slate-400"><x-icon name="barcode" class="h-3.5 w-3.5" />{{ $product->barcode ?? '—' }}</span>
                            </span>
                        </div>
                    </td>
                    <td class="td"><x-category-badge :category="$product->category" /></td>
                    <td class="td text-right font-bold tabular-nums text-slate-900">Rp {{ number_format($product->default_price, 0, ',', '.') }}</td>
                    <td class="td">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('products.edit', $product) }}" class="icon-btn-edit" title="Edit">
                                <x-icon name="pencil" class="h-[18px] w-[18px]" />
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus barang &quot;{{ $product->name }}&quot;?')">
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
                    <td colspan="5">
                        <x-empty icon="cube" title="Belum ada barang"
                                 desc="Tambahkan barang ball atau hasil repacking untuk mulai mencatat transaksi."
                                 :href="route('products.create')" cta="Tambah Barang" />
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- ===== Mobile cards ===== -->
<div class="space-y-3 md:hidden">
    @forelse($products as $i => $product)
        <div class="card card-press p-4">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500">
                    <x-icon name="cube" class="h-5 w-5" />
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-bold text-slate-900">{{ $product->name }}</p>
                    <span class="mt-0.5 inline-flex items-center gap-1 font-mono text-[11px] text-slate-400"><x-icon name="barcode" class="h-3.5 w-3.5" />{{ $product->barcode ?? '—' }}</span>
                    <div class="mt-1.5"><x-category-badge :category="$product->category" /></div>
                </div>
                <div class="text-right">
                    <p class="text-[11px] font-medium text-slate-400">Harga</p>
                    <p class="font-bold tabular-nums text-slate-900">Rp {{ number_format($product->default_price, 0, ',', '.') }}</p>
                </div>
            </div>
            <div class="mt-3 flex justify-end gap-1 border-t border-slate-100 pt-3">
                <a href="{{ route('products.edit', $product) }}" class="btn-ghost btn-sm">
                    <x-icon name="pencil" class="h-4 w-4" /> Edit
                </a>
                <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                    @csrf @method('DELETE')
                    <button class="btn-sm inline-flex items-center gap-2 rounded-lg bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-600 transition active:scale-95">
                        <x-icon name="trash" class="h-4 w-4" /> Hapus
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="card">
            <x-empty icon="cube" title="Belum ada barang"
                     desc="Tambahkan barang ball atau hasil repacking untuk mulai mencatat transaksi."
                     :href="route('products.create')" cta="Tambah Barang" />
        </div>
    @endforelse
</div>
@endsection
