@extends('layouts.app')
@section('title', 'Tambah Pembelian')
@section('subtitle', 'Catat pembelian barang ball dari vendor')

@section('actions')
    <a href="{{ route('purchases.index') }}" class="btn-ghost">
        <x-icon name="arrow-left" class="h-4 w-4" /> Kembali
    </a>
@endsection

@section('content')
<x-scan-bar class="mb-4 max-w-2xl" hint="Scan barcode vendor untuk mengisi form. Scan vendor yang sama lagi = jumlah ball +1." />

<div class="card max-w-2xl p-6 sm:p-8">
    <form action="{{ route('purchases.store') }}" method="POST" class="space-y-5">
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
                <label class="label" for="purchase_date">Tanggal Pembelian <span class="text-rose-500">*</span></label>
                <input id="purchase_date" type="date" name="purchase_date" value="{{ old('purchase_date', date('Y-m-d')) }}" class="input" required>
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

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="label" for="quantity">Jumlah Ball <span class="text-rose-500">*</span></label>
                <input id="quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" class="input" min="1" required>
            </div>

            <div>
                <label class="label" for="unit_price">Harga per Ball <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-sm font-semibold text-slate-400">Rp</span>
                    <input id="unit_price" type="number" name="unit_price" value="{{ old('unit_price') }}" class="input pl-11" min="0" required>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-sky-50 p-4 ring-1 ring-sky-100">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-sky-900">Perkiraan Total Biaya</span>
                <span id="totalPreview" class="text-xl font-extrabold tabular-nums text-sky-700">Rp 0</span>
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
            <a href="{{ route('purchases.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const qty   = document.getElementById('quantity');
        const price = document.getElementById('unit_price');
        const out   = document.getElementById('totalPreview');

        function render() {
            const total = (parseInt(qty.value) || 0) * (parseInt(price.value) || 0);
            out.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        qty.addEventListener('input', render);
        price.addEventListener('input', render);
        render();

        // ---------- Scan barcode ----------
        const barcodes   = @json($barcodes);
        const lastPrices = @json($lastPrices);
        const vendorSel  = document.getElementById('vendor_id');
        const productSel = document.getElementById('product_id');
        const ballIds    = @json($products->pluck('id'));
        let scannedVendor = null;

        // Ganti vendor manual = hitungan scan dimulai lagi
        vendorSel.addEventListener('change', function () { scannedVendor = null; });

        function fillPrice() {
            const last = lastPrices[vendorSel.value + '-' + productSel.value];
            if (last !== undefined) price.value = Math.round(last);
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
                    qty.value = (parseInt(qty.value) || 0) + 1;
                } else {
                    vendorSel.value = item.id;
                    qty.value = 1;
                    scannedVendor = item.id;
                    if (!productSel.value && ballIds.length === 1) productSel.value = ballIds[0];
                    fillPrice();
                }
                render();
                LyoScanBar.show('ok', item.name + ' — ' + qty.value + ' ball. ' + (price.value ? 'Periksa harga lalu simpan.' : 'Isi harga per ball lalu simpan.'));
                return;
            }

            if (item.category !== 'ball') {
                LyoScanBar.show('error', item.name + ' adalah barang hasil repack, bukan ball dari vendor.');
                return;
            }

            productSel.value = item.id;
            fillPrice();
            render();
            LyoScanBar.show('ok', 'Barang dipilih: ' + item.name);
        });
    })();
</script>
@endpush
