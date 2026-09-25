@extends('layouts.app')
@section('title', 'Tambah Penjualan')
@section('subtitle', 'Catat transaksi penjualan ke customer')

@section('actions')
    <a href="{{ route('sales.index') }}" class="btn-ghost">
        <x-icon name="arrow-left" class="h-4 w-4" /> Kembali
    </a>
@endsection

@section('content')
<x-scan-bar class="mb-4" hint="Scan barcode kemasan yang laku. Setiap scan = qty +1, tidak perlu ketik manual." />

<form action="{{ route('sales.store') }}" method="POST" class="space-y-4">
    @csrf

    <!-- ===== Info transaksi ===== -->
    <div class="card p-6">
        <h2 class="mb-5 flex items-center gap-2 text-sm font-bold text-slate-800">
            <x-icon name="document" class="h-4 w-4 text-slate-400" />
            Informasi Transaksi
        </h2>

        <div class="grid gap-5 md:grid-cols-3">
            <div>
                <label class="label" for="sale_date">Tanggal <span class="text-rose-500">*</span></label>
                <input id="sale_date" type="date" name="sale_date" value="{{ old('sale_date', date('Y-m-d')) }}" class="input" required>
            </div>
            <div>
                <label class="label" for="customer_name">Customer</label>
                <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" class="input" placeholder="Nama pembeli (opsional)">
            </div>
            <div>
                <label class="label" for="payment_method">Pembayaran</label>
                <select id="payment_method" name="payment_method" class="input">
                    @foreach(['Tunai', 'Transfer', 'QRIS', 'Lainnya'] as $pm)
                        <option value="{{ $pm }}" {{ old('payment_method') == $pm ? 'selected' : '' }}>{{ $pm }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- ===== Item ===== -->
    <div class="card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 p-5">
            <h2 class="flex items-center gap-2 text-sm font-bold text-slate-800">
                <x-icon name="cube" class="h-4 w-4 text-slate-400" />
                Item Penjualan
            </h2>
            <button type="button" id="addItem" class="btn-ghost btn-sm">
                <x-icon name="plus" class="h-4 w-4" width="2.2" /> Tambah Item
            </button>
        </div>

        <!-- Column headers (desktop) -->
        <div class="hidden gap-3 border-b border-slate-100 bg-slate-50/80 px-5 py-2.5 md:grid md:grid-cols-12">
            <div class="col-span-5 text-[11px] font-bold uppercase tracking-wider text-slate-500">Barang</div>
            <div class="col-span-2 text-[11px] font-bold uppercase tracking-wider text-slate-500">Qty</div>
            <div class="col-span-2 text-[11px] font-bold uppercase tracking-wider text-slate-500">Harga</div>
            <div class="col-span-2 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">Subtotal</div>
            <div class="col-span-1"></div>
        </div>

        <div id="itemsContainer" class="divide-y divide-slate-100">
            <div class="item-row grid grid-cols-1 gap-3 p-5 md:grid-cols-12 md:items-center md:gap-3 md:py-3.5">
                <div class="md:col-span-5">
                    <label class="label md:hidden">Barang</label>
                    <select name="items[0][product_id]" class="product-select input" required>
                        <option value="">— Pilih Barang —</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->default_price }}">
                                {{ $product->name }} — Rp {{ number_format($product->default_price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3 md:col-span-4 md:grid-cols-2">
                    <div>
                        <label class="label md:hidden">Qty</label>
                        <input type="number" name="items[0][quantity]" placeholder="0" class="qty-input input" min="1" required>
                    </div>
                    <div>
                        <label class="label md:hidden">Harga</label>
                        <input type="number" name="items[0][unit_price]" placeholder="0" class="price-input input bg-slate-100 text-slate-500" min="0" required readonly>
                    </div>
                </div>

                <div class="flex items-center justify-between md:col-span-3 md:justify-end md:gap-3">
                    <span class="text-xs font-bold uppercase tracking-wide text-slate-400 md:hidden">Subtotal</span>
                    <span class="subtotal-display font-bold tabular-nums text-slate-900">Rp 0</span>
                    <button type="button" class="remove-item icon-btn-del shrink-0" title="Hapus item">
                        <x-icon name="trash" class="pointer-events-none h-[18px] w-[18px]" />
                    </button>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between gap-4 bg-slate-900 px-5 py-4 text-white">
            <span class="text-sm font-semibold text-slate-300">Total Penjualan</span>
            <span id="grandTotal" class="text-2xl font-extrabold tabular-nums">Rp 0</span>
        </div>
    </div>

    <!-- ===== Catatan & aksi ===== -->
    <div class="card p-6">
        <label class="label" for="notes">Catatan</label>
        <textarea id="notes" name="notes" rows="2" class="input" placeholder="Opsional">{{ old('notes') }}</textarea>

        <div class="mt-5 flex gap-2 border-t border-slate-100 pt-5">
            <button type="submit" class="btn-primary">
                <x-icon name="check" class="h-4 w-4" /> Simpan Penjualan
            </button>
            <a href="{{ route('sales.index') }}" class="btn-ghost">Batal</a>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function formatRupiah(num) {
        return 'Rp ' + num.toLocaleString('id-ID');
    }

    function rowTotal(row) {
        const qty   = parseInt(row.querySelector('.qty-input').value) || 0;
        const price = parseInt(row.querySelector('.price-input').value) || 0;
        return qty * price;
    }

    function updateSubtotal(row) {
        row.querySelector('.subtotal-display').textContent = formatRupiah(rowTotal(row));
        updateGrandTotal();
    }

    function updateGrandTotal() {
        let total = 0;
        document.querySelectorAll('.item-row').forEach(function (row) {
            total += rowTotal(row);
        });
        document.getElementById('grandTotal').textContent = formatRupiah(total);
    }

    function bindRowEvents(row) {
        const select     = row.querySelector('.product-select');
        const qtyInput   = row.querySelector('.qty-input');
        const priceInput = row.querySelector('.price-input');

        select.addEventListener('change', function () {
            priceInput.value = this.options[this.selectedIndex].getAttribute('data-price') || 0;
            updateSubtotal(row);
        });

        qtyInput.addEventListener('input', function () {
            updateSubtotal(row);
        });
    }

    bindRowEvents(document.querySelector('.item-row'));

    let itemIndex = 1;
    function addRow() {
        const container = document.getElementById('itemsContainer');
        const newRow    = container.querySelector('.item-row').cloneNode(true);

        newRow.querySelectorAll('select, input').forEach(function (el) {
            el.name = el.name.replace(/\[\d+\]/, '[' + itemIndex + ']');
            if (el.tagName === 'SELECT') el.selectedIndex = 0;
            else el.value = '';
        });

        newRow.querySelector('.subtotal-display').textContent = 'Rp 0';
        container.appendChild(newRow);
        bindRowEvents(newRow);
        itemIndex++;
        return newRow;
    }
    document.getElementById('addItem').addEventListener('click', addRow);

    // ---------- Scan barcode: tiap scan = qty +1 ----------
    const barcodes = @json($barcodes);

    function flash(row) {
        row.classList.add('bg-emerald-50');
        setTimeout(function () { row.classList.remove('bg-emerald-50'); }, 600);
    }

    window.addEventListener('barcode:scan', function (e) {
        const code = e.detail.code;
        const item = barcodes[code];

        if (!item) {
            LyoScanBar.show('error', 'Barcode "' + code + '" belum terdaftar di data barang.');
            return;
        }
        if (item.type === 'vendor') {
            LyoScanBar.show('error', 'Itu barcode vendor ' + item.name + ', bukan barang jualan.');
            return;
        }

        const rows = Array.from(document.querySelectorAll('.item-row'));
        let row = rows.find(function (r) { return r.querySelector('.product-select').value == item.id; });
        const qtyInput = function (r) { return r.querySelector('.qty-input'); };

        if (row) {
            qtyInput(row).value = (parseInt(qtyInput(row).value) || 0) + 1;
        } else {
            row = rows.find(function (r) { return !r.querySelector('.product-select').value; }) || addRow();
            const select = row.querySelector('.product-select');
            select.value = item.id;
            select.dispatchEvent(new Event('change'));
            qtyInput(row).value = 1;
        }

        updateSubtotal(row);
        flash(row);
        LyoScanBar.show('ok', item.name + ' × ' + qtyInput(row).value + '  ·  Total ' + document.getElementById('grandTotal').textContent);
    });

    // Datang dari scan di daftar penjualan: masukkan barang pertama
    @if(request()->filled('scan'))
        LyoBarcode.emit(@json(request('scan')));
        history.replaceState(null, '', @json(route('sales.create')));
    @endif

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-item');
        if (!btn) return;

        const rows = document.querySelectorAll('.item-row');
        if (rows.length > 1) {
            btn.closest('.item-row').remove();
            updateGrandTotal();
        }
    });
</script>
@endpush
