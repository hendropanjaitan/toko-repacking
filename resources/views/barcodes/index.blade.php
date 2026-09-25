@extends('layouts.app')
@section('title', 'Label QR Code')
@section('subtitle', 'Cetak QR Jual, QR Beli, dan QR Packing')

@section('actions')
    <button type="button" id="printBtn" class="btn-primary">
        <x-icon name="printer" class="h-4 w-4" /> Cetak Label
    </button>
@endsection

@php
    $vendorLabels = fn (string $sub, int $copies) => $vendors->map(fn ($v) => [
        'name' => $v->name, 'barcode' => $v->barcode, 'sub' => $sub, 'copies' => $copies,
    ]);

    $groups = [
        ['title' => 'QR Jual', 'icon' => 'banknotes', 'tone' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
         'desc' => 'Tempel di kemasan repack atau di ball yang dijual utuh. Scan di halaman Penjualan: 1 scan = 1 unit terjual.',
         'items' => $products->sortBy(fn ($p) => $p->category === 'ball' ? 1 : 0)->map(fn ($p) => [
             'name' => $p->category === 'ball' ? $p->name . ' (jual 1 ball)' : $p->name,
             'barcode' => $p->barcode,
             'sub' => 'Rp ' . number_format($p->default_price, 0, ',', '.') . ($p->category === 'ball' ? ' / ball' : ''),
             'copies' => $p->category === 'ball' ? 1 : 10,
         ])],
        ['title' => 'QR Beli', 'icon' => 'cart', 'tone' => 'bg-sky-50 text-sky-700 ring-sky-200',
         'desc' => 'Tempel di karung/ball yang datang dari vendor. Scan di halaman Pembelian: 1 scan = 1 ball.',
         'items' => $vendorLabels('QR Beli', 1)],
        ['title' => 'QR Packing', 'icon' => 'layers', 'tone' => 'bg-amber-50 text-amber-700 ring-amber-200',
         'desc' => 'Scan di halaman Repacking, lalu isi hasil packing. Kodenya sama dengan QR Beli, jadi label di karung sudah bisa dipakai. Cetak di sini hanya jika perlu label terpisah.',
         'items' => $vendorLabels('QR Packing', 0)],
    ];
@endphp

@section('content')
<div class="no-print mb-4 flex items-start gap-3 rounded-2xl bg-sky-50 p-4 text-sm text-sky-900 ring-1 ring-sky-100">
    <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-sky-600" />
    <p>Atur jumlah label yang mau dicetak, lalu tekan <b>Cetak Label</b>. Ukuran label 50 × 30 mm, cocok untuk kertas stiker A4 atau printer label. Isi 0 untuk melewati. QR code bisa di-scan dengan kamera HP atau scanner 2D.</p>
</div>

<div class="no-print space-y-6">
    @foreach($groups as $group)
        <section>
            <div class="mb-3 flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl ring-1 {{ $group['tone'] }}">
                    <x-icon :name="$group['icon']" class="h-5 w-5" />
                </span>
                <div>
                    <h2 class="text-base font-extrabold text-slate-800">{{ $group['title'] }}</h2>
                    <p class="text-xs text-slate-500">{{ $group['desc'] }}</p>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                @forelse($group['items'] as $item)
                    <div class="card flex flex-col p-4" data-label
                         data-name="{{ $item['name'] }}" data-sub="{{ $item['sub'] }}" data-code="{{ $item['barcode'] }}">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate font-bold text-slate-900">{{ $item['name'] }}</p>
                                <p class="text-xs text-slate-500">{{ $item['sub'] }}</p>
                            </div>
                            <label class="flex shrink-0 items-center gap-2 text-xs font-semibold text-slate-500">
                                Jumlah
                                <input type="number" min="0" max="500" value="{{ $item['copies'] }}" data-copies class="input input-sm w-20 text-center">
                            </label>
                        </div>
                        <div class="mt-3 flex items-center gap-3 rounded-xl bg-white p-2 ring-1 ring-slate-200">
                            <div class="qr-preview h-20 w-20 shrink-0 [&>svg]:h-full [&>svg]:w-full" data-code="{{ $item['barcode'] }}"></div>
                            <span class="truncate font-mono text-xs font-semibold text-slate-500">{{ $item['barcode'] }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">Belum ada data.</p>
                @endforelse
            </div>
        </section>
    @endforeach
</div>

<div id="printSheet" aria-hidden="true"></div>

@include('partials.barcode-script')
@endsection

@push('head')
<style>
    #printSheet { display: none; }
    @media print {
        @page { size: A4; margin: 8mm; }
        body * { visibility: hidden; }
        #printSheet, #printSheet * { visibility: visible; }
        #printSheet { display: grid; position: absolute; inset: 0 auto auto 0; grid-template-columns: repeat(auto-fill, 50mm); gap: 2mm; }
        .print-label { width: 50mm; height: 30mm; box-sizing: border-box; padding: 1.5mm; border: 0.2mm dashed #cbd5e1;
                       display: flex; align-items: center; gap: 1.5mm; overflow: hidden; break-inside: avoid; }
        .print-label .q { width: 26mm; height: 26mm; flex-shrink: 0; }
        .print-label .q svg { width: 100%; height: 100%; }
        .print-label .t { min-width: 0; display: flex; flex-direction: column; gap: 1mm; }
        .print-label .n { font: 700 8pt/1.15 sans-serif; color: #000; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; }
        .print-label .s { font: 600 7.5pt/1.1 sans-serif; color: #222; }
        .print-label .c { font: 500 6pt/1.1 monospace; color: #444; word-break: break-all; }
    }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        document.querySelectorAll('.qr-preview').forEach(function (el) {
            el.innerHTML = LyoBarcode.qrSvg(el.dataset.code);
        });

        function esc(s) {
            return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; });
        }

        document.getElementById('printBtn').addEventListener('click', function () {
            const sheet = document.getElementById('printSheet');
            sheet.innerHTML = '';

            document.querySelectorAll('[data-label]').forEach(function (card) {
                const copies = Math.min(500, parseInt(card.querySelector('[data-copies]').value) || 0);
                for (let i = 0; i < copies; i++) {
                    const label = document.createElement('div');
                    label.className = 'print-label';
                    label.innerHTML = '<div class="q">' + LyoBarcode.qrSvg(card.dataset.code) + '</div>'
                        + '<div class="t"><span class="n">' + esc(card.dataset.name) + '</span>'
                        + '<span class="s">' + esc(card.dataset.sub) + '</span>'
                        + '<span class="c">' + esc(card.dataset.code) + '</span></div>';
                    sheet.appendChild(label);
                }
            });

            if (!sheet.children.length) {
                alert('Isi jumlah label minimal 1 pada salah satu QR code.');
                return;
            }
            window.print();
        });
    })();
</script>
@endpush
