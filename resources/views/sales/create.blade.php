@extends('layouts.app')
@section('title', 'Tambah Penjualan')

@section('content')
<h1 class="text-2xl font-bold mb-4">Tambah Penjualan</h1>

<div class="bg-white rounded-lg shadow p-6">
    <form action="{{ route('sales.store') }}" method="POST">
        @csrf
        <div class="grid md:grid-cols-3 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal *</label>
                <input type="date" name="sale_date" value="{{ old('sale_date', date('Y-m-d')) }}" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Customer</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Pembayaran</label>
                <select name="payment_method" class="w-full border rounded px-3 py-2">
                    <option value="Tunai" {{ old('payment_method') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                    <option value="Transfer" {{ old('payment_method') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                    <option value="QRIS" {{ old('payment_method') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                    <option value="Lainnya" {{ old('payment_method') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
        </div>

        <h3 class="font-semibold mb-2">Item Penjualan</h3>
        <div id="itemsContainer">
            <div class="flex gap-2 mb-2 items-end item-row">
                <div class="flex-1">
                    <select name="items[0][product_id]" class="product-select w-full border rounded px-3 py-2" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->default_price }}">{{ $product->name }} (Rp {{ number_format($product->default_price, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-24">
                    <input type="number" name="items[0][quantity]" placeholder="Qty" class="qty-input w-full border rounded px-3 py-2" min="1" required>
                </div>
                <div class="w-32">
                    <input type="number" name="items[0][unit_price]" placeholder="Harga" class="price-input w-full border rounded px-3 py-2" min="0" required readonly>
                </div>
                <div class="w-36 text-right text-sm font-medium subtotal-display">Rp 0</div>
                <button type="button" class="remove-item bg-red-500 text-white px-2 py-2 rounded hover:bg-red-600">X</button>
            </div>
        </div>

        <button type="button" id="addItem" class="mb-4 bg-gray-200 px-3 py-1 rounded hover:bg-gray-300 text-sm">+ Tambah Item</button>

        <div class="border-t pt-3 mb-4">
            <div class="text-right text-lg font-bold">Total: <span id="grandTotal">Rp 0</span></div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Catatan</label>
            <textarea name="notes" class="w-full border rounded px-3 py-2" rows="2">{{ old('notes') }}</textarea>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
            <a href="{{ route('sales.index') }}" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</a>
        </div>
    </form>
</div>

<script>
    const priceMap = {
        @foreach($products as $product)
            {{ $product->id }}: {{ $product->default_price }},
        @endforeach
    };

    function formatRupiah(num) {
        return 'Rp ' + num.toLocaleString('id-ID');
    }

    function updateSubtotal(row) {
        const qty = parseInt(row.querySelector('.qty-input').value) || 0;
        const price = parseInt(row.querySelector('.price-input').value) || 0;
        const subtotal = qty * price;
        row.querySelector('.subtotal-display').textContent = formatRupiah(subtotal);
        updateGrandTotal();
    }

    function updateGrandTotal() {
        let total = 0;
        document.querySelectorAll('.item-row').forEach(function(row) {
            const qty = parseInt(row.querySelector('.qty-input').value) || 0;
            const price = parseInt(row.querySelector('.price-input').value) || 0;
            total += qty * price;
        });
        document.getElementById('grandTotal').textContent = formatRupiah(total);
    }

    function bindRowEvents(row) {
        const select = row.querySelector('.product-select');
        const qtyInput = row.querySelector('.qty-input');
        const priceInput = row.querySelector('.price-input');

        select.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const price = selected.getAttribute('data-price') || 0;
            priceInput.value = price;
            updateSubtotal(row);
        });

        qtyInput.addEventListener('input', function() {
            updateSubtotal(row);
        });
    }

    // Bind first row
    bindRowEvents(document.querySelector('.item-row'));

    let itemIndex = 1;
    document.getElementById('addItem').addEventListener('click', function() {
        const container = document.getElementById('itemsContainer');
        const newRow = container.querySelector('.item-row').cloneNode(true);
        newRow.querySelectorAll('select, input').forEach(function(el) {
            el.name = el.name.replace(/\[\d+\]/, '[' + itemIndex + ']');
            if (el.tagName === 'SELECT') el.selectedIndex = 0;
            else el.value = '';
        });
        newRow.querySelector('.subtotal-display').textContent = 'Rp 0';
        container.appendChild(newRow);
        bindRowEvents(newRow);
        itemIndex++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            const rows = document.querySelectorAll('.item-row');
            if (rows.length > 1) {
                e.target.closest('.item-row').remove();
                updateGrandTotal();
            }
        }
    });
</script>
@endsection
