@extends('layouts.app')
@section('title', 'Vendor')
@section('subtitle', 'Daftar pemasok barang ball')

@section('actions')
    <a href="{{ route('vendors.create') }}" class="btn-primary">
        <x-icon name="plus" class="h-4 w-4" width="2.2" />
        Tambah Vendor
    </a>
@endsection

@section('content')

<!-- ===== Desktop table ===== -->
<div class="card hidden overflow-hidden md:block">
    <table class="w-full">
        <thead class="border-b border-slate-100 bg-slate-50/80">
            <tr>
                <th class="th w-16 text-center">#</th>
                <th class="th">Nama Vendor</th>
                <th class="th w-32 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($vendors as $i => $vendor)
                <tr class="transition hover:bg-slate-50/70">
                    <td class="td text-center text-slate-400">{{ $i + 1 }}</td>
                    <td class="td">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                                <x-icon name="storefront" class="h-[18px] w-[18px]" />
                            </span>
                            <span class="flex flex-col">
                                <span class="font-semibold text-slate-900">{{ $vendor->name }}</span>
                                <span class="mt-0.5 inline-flex items-center gap-1 font-mono text-[11px] text-slate-400"><x-icon name="barcode" class="h-3.5 w-3.5" />{{ $vendor->barcode ?? '—' }}</span>
                            </span>
                        </div>
                    </td>
                    <td class="td">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('vendors.edit', $vendor) }}" class="icon-btn-edit" title="Edit">
                                <x-icon name="pencil" class="h-[18px] w-[18px]" />
                            </a>
                            <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" onsubmit="return confirm('Hapus vendor &quot;{{ $vendor->name }}&quot;?')">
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
                    <td colspan="3">
                        <x-empty icon="storefront" title="Belum ada vendor"
                                 desc="Tambahkan vendor terlebih dahulu sebelum mencatat pembelian."
                                 :href="route('vendors.create')" cta="Tambah Vendor" />
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- ===== Mobile cards ===== -->
<div class="space-y-3 md:hidden">
    @forelse($vendors as $i => $vendor)
        <div class="card card-press flex items-center gap-3 p-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                <x-icon name="storefront" class="h-5 w-5" />
            </span>
            <div class="min-w-0 flex-1">
                <p class="truncate font-bold text-slate-900">{{ $vendor->name }}</p>
                <span class="mt-0.5 inline-flex items-center gap-1 font-mono text-[11px] text-slate-400"><x-icon name="barcode" class="h-3.5 w-3.5" />{{ $vendor->barcode ?? '—' }}</span>
            </div>
            <div class="flex gap-1">
                <a href="{{ route('vendors.edit', $vendor) }}" class="icon-btn-edit">
                    <x-icon name="pencil" class="h-[18px] w-[18px]" />
                </a>
                <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" onsubmit="return confirm('Hapus vendor ini?')">
                    @csrf @method('DELETE')
                    <button class="icon-btn-del"><x-icon name="trash" class="h-[18px] w-[18px]" /></button>
                </form>
            </div>
        </div>
    @empty
        <div class="card">
            <x-empty icon="storefront" title="Belum ada vendor"
                     desc="Tambahkan vendor terlebih dahulu sebelum mencatat pembelian."
                     :href="route('vendors.create')" cta="Tambah Vendor" />
        </div>
    @endforelse
</div>
@endsection
