@extends('layouts.app')
@section('title', 'Repacking')
@section('subtitle', 'Riwayat pemecahan barang ball menjadi kemasan kecil')

@section('actions')
    <a href="{{ route('repackings.create') }}" class="btn-primary">
        <x-icon name="plus" class="h-4 w-4" width="2.2" />
        Tambah Repacking
    </a>
@endsection

@section('content')

<!-- ===== Desktop table ===== -->
<div class="card hidden overflow-hidden md:block">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="border-b border-slate-100 bg-slate-50/80">
                <tr>
                    <th class="th w-16 text-center">#</th>
                    <th class="th">Tanggal</th>
                    <th class="th">Vendor</th>
                    <th class="th">Barang Induk</th>
                    <th class="th text-right">Ball</th>
                    <th class="th text-right">Sedang</th>
                    <th class="th text-right">Kecil</th>
                    <th class="th w-32 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($repackings as $i => $repacking)
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="td text-center text-slate-400">{{ $i + 1 }}</td>
                        <td class="td whitespace-nowrap font-medium text-slate-600">{{ \Carbon\Carbon::parse($repacking->repacking_date)->translatedFormat('d M Y') }}</td>
                        <td class="td font-semibold text-slate-900">{{ $repacking->vendor->name }}</td>
                        <td class="td text-slate-600">{{ $repacking->product->name }}</td>
                        <td class="td text-right">
                            <span class="badge bg-violet-50 text-violet-700 ring-1 ring-inset ring-violet-200">{{ $repacking->ball_quantity }}</span>
                        </td>
                        <td class="td text-right">
                            <span class="badge bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200">{{ $repacking->details->where('unit_price', 7000)->sum('quantity') }}</span>
                        </td>
                        <td class="td text-right">
                            <span class="badge bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200">{{ $repacking->details->where('unit_price', 2000)->sum('quantity') }}</span>
                        </td>
                        <td class="td">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('repackings.show', $repacking) }}" class="icon-btn-view" title="Detail">
                                    <x-icon name="eye" class="h-[18px] w-[18px]" />
                                </a>
                                <form action="{{ route('repackings.destroy', $repacking) }}" method="POST" onsubmit="return confirm('Hapus repacking ini? Stok akan disesuaikan.')">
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
                        <td colspan="8">
                            <x-empty icon="layers" title="Belum ada repacking"
                                     desc="Pecah barang ball menjadi kemasan sedang dan kecil untuk dijual eceran."
                                     :href="route('repackings.create')" cta="Tambah Repacking" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ===== Mobile cards ===== -->
<div class="space-y-3 md:hidden">
    @forelse($repackings as $repacking)
        <div class="card card-press p-4">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <x-icon name="layers" class="h-5 w-5" />
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-bold text-slate-900">{{ $repacking->vendor->name }}</p>
                    <p class="truncate text-sm text-slate-500">{{ $repacking->product->name }}</p>
                </div>
                <span class="shrink-0 text-xs font-medium text-slate-400">{{ \Carbon\Carbon::parse($repacking->repacking_date)->translatedFormat('d M') }}</span>
            </div>

            <div class="mt-3 grid grid-cols-3 gap-2 border-t border-slate-100 pt-3">
                <div class="rounded-xl bg-violet-50 p-2.5 text-center">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-violet-500">Ball</p>
                    <p class="mt-0.5 text-xl font-extrabold tabular-nums text-violet-700">{{ $repacking->ball_quantity }}</p>
                </div>
                <div class="rounded-xl bg-emerald-50 p-2.5 text-center">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-emerald-500">Sedang</p>
                    <p class="mt-0.5 text-xl font-extrabold tabular-nums text-emerald-700">{{ $repacking->details->where('unit_price', 7000)->sum('quantity') }}</p>
                </div>
                <div class="rounded-xl bg-amber-50 p-2.5 text-center">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-amber-500">Kecil</p>
                    <p class="mt-0.5 text-xl font-extrabold tabular-nums text-amber-700">{{ $repacking->details->where('unit_price', 2000)->sum('quantity') }}</p>
                </div>
            </div>

            <div class="mt-3 flex justify-end gap-1">
                <a href="{{ route('repackings.show', $repacking) }}" class="btn-ghost btn-sm">
                    <x-icon name="eye" class="h-4 w-4" /> Detail
                </a>
                <form action="{{ route('repackings.destroy', $repacking) }}" method="POST" onsubmit="return confirm('Hapus repacking ini?')">
                    @csrf @method('DELETE')
                    <button class="btn-sm inline-flex items-center gap-2 rounded-lg bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-600 transition active:scale-95">
                        <x-icon name="trash" class="h-4 w-4" /> Hapus
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="card">
            <x-empty icon="layers" title="Belum ada repacking"
                     desc="Pecah barang ball menjadi kemasan sedang dan kecil untuk dijual eceran."
                     :href="route('repackings.create')" cta="Tambah Repacking" />
        </div>
    @endforelse
</div>
@endsection
