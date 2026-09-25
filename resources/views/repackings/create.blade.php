@extends('layouts.app')
@section('title', 'Tambah Repacking')
@section('subtitle', 'Pecah barang ball menjadi kemasan sedang dan kecil')

@section('actions')
    <a href="{{ route('repackings.index') }}" class="btn-ghost">
        <x-icon name="arrow-left" class="h-4 w-4" /> Kembali
    </a>
@endsection

@section('content')
<x-scan-bar class="mb-4 max-w-2xl" hint="Scan barcode vendor, lalu ketik jumlah hasil repack. Scan label ukuran sedang/kecil = hasil +1." />

<div class="card max-w-2xl p-6 sm:p-8">
    <form action="{{ route('repackings.store') }}" method="POST" class="space-y-5">
        @csrf

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="label" for="vendor_id">Vendor <span class="text-rose-500">*</span></label>
                <select id="vendor_id" name="vendor_id" class="input" required>
                    <option value="">— Pilih Vendor —</option>
                    @foreach($vendors as $vendor)
                        <option value="{{ $vendor->id }}" {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="label" for="repacking_date">Tanggal Repacking <span class="text-rose-500">*</span></label>
                <input id="repacking_date" type="date" name="repacking_date" value="{{ old('repacking_date', date('Y-m-d')) }}" class="input" required>
            </div>
        </div>

        <div>
            <label class="label" for="product_id">Barang Induk (Ball) <span class="text-rose-500">*</span></label>
            <select id="product_id" name="product_id" class="input" required>
                <option value="">— Pilih Barang —</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>{{ $product->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="label" for="ball_quantity">Jumlah Ball Direpack <span class="text-rose-500">*</span></label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-slate-400">
                    <x-icon name="archive" class="h-5 w-5" />
                </span>
                <input id="ball_quantity" type="number" name="ball_quantity" value="{{ old('ball_quantity', 1) }}" class="input pl-11" min="1" required>
            </div>
        </div>

        <!-- Hasil repacking -->
        <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-100">
            <h3 class="mb-4 flex items-center gap-2 text-sm font-bold text-slate-800">
                <x-icon name="layers" class="h-4 w-4 text-slate-400" />
                Hasil Repacking
            </h3>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-white p-4 ring-1 ring-emerald-200">
                    <label class="mb-1.5 flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-emerald-700" for="qty_7000">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Ukuran Sedang &middot; Rp 7.000
                    </label>
                    <input id="qty_7000" type="number" name="qty_7000" value="{{ old('qty_7000', 0) }}"
                           class="w-full rounded-lg border-0 bg-emerald-50/60 px-3 py-2.5 text-lg font-bold text-emerald-900 ring-1 ring-inset ring-emerald-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500"
                           min="0" required>
                </div>

                <div class="rounded-xl bg-white p-4 ring-1 ring-amber-200">
                    <label class="mb-1.5 flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-amber-700" for="qty_2000">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                        Ukuran Kecil &middot; Rp 2.000
                    </label>
                    <input id="qty_2000" type="number" name="qty_2000" value="{{ old('qty_2000', 0) }}"
                           class="w-full rounded-lg border-0 bg-amber-50/60 px-3 py-2.5 text-lg font-bold text-amber-900 ring-1 ring-inset ring-amber-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-amber-500"
                           min="0" required>
                </div>
            </div>

            <div class="mt-4 flex items-center justify-between border-t border-slate-200 pt-4">
                <span class="text-sm font-semibold text-slate-600">Perkiraan Nilai Hasil</span>
                <span id="repackValue" class="text-lg font-extrabold tabular-nums text-slate-900">Rp 0</span>
            </div>
        </div>

        <div>
            <label class="label" for="notes">Catatan</label>
            <textarea id="notes" name="notes" rows="2" class="input" placeholder="Opsional">{{ old('notes') }}</textarea>
        </div>

        <div class="flex gap-2 border-t border-slate-100 pt-5">
            <button type="submit" class="btn-primary">
                <x-icon name="check" class="h-4 w-4" /> Simpan
            </button>
            <a href="{{ route('repackings.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const sedang = document.getElementById('qty_7000');
        const kecil  = document.getElementById('qty_2000');
        const out    = document.getElementById('repackValue');

        function render() {
            const total = (parseInt(sedang.value) || 0) * 7000 + (parseInt(kecil.value) || 0) * 2000;
            out.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        sedang.addEventListener('input', render);
        kecil.addEventListener('input', render);
        render();

        // ---------- Scan barcode ----------
        const barcodes   = @json($barcodes);
        const vendorSel  = document.getElementById('vendor_id');
        const productSel = document.getElementById('product_id');
        const ballQty    = document.getElementById('ball_quantity');
        const ballIds    = @json($products->pluck('id'));
        let scannedVendor = null;

        vendorSel.addEventListener('change', function () { scannedVendor = null; });

        function bump(input) {
            input.value = (parseInt(input.value) || 0) + 1;
            render();
        }

        window.addEventListener('barcode:scan', function (e) {
            const code = e.detail.code;
            const item = barcodes[code];

            if (!item) {
                LyoScanBar.show('error', 'Barcode "' + code + '" belum terdaftar di vendor maupun barang.');
                return;
            }

            if (item.type === 'vendor') {
                if (scannedVendor === item.id) {
                    bump(ballQty);
                } else {
                    vendorSel.value = item.id;
                    ballQty.value = 1;
                    scannedVendor = item.id;
                    if (!productSel.value && ballIds.length === 1) productSel.value = ballIds[0];
                }
                LyoScanBar.show('ok', item.name + ' — ' + ballQty.value + ' ball. Ketik jumlah hasil repack.');
                // Langsung siap mengetik hasil repack
                sedang.focus();
                sedang.select();
                return;
            }

            if (item.category === 'repack_7000') {
                bump(sedang);
                LyoScanBar.show('ok', 'Ukuran sedang: ' + sedang.value + ' bungkus');
            } else if (item.category === 'repack_2000') {
                bump(kecil);
                LyoScanBar.show('ok', 'Ukuran kecil: ' + kecil.value + ' bungkus');
            } else {
                productSel.value = item.id;
                LyoScanBar.show('ok', 'Barang induk dipilih: ' + item.name);
            }
        });
    })();
</script>
@endpush
