@props(['value' => '', 'auto' => null])

{{-- Kolom barcode di form vendor/barang: scan barcode yang sudah ada, atau kosongkan agar dibuat otomatis. --}}
<div data-barcode-own>
    <label class="label" for="barcode">Kode QR / Barcode</label>
    <div class="flex gap-2">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-slate-400">
                <x-icon name="barcode" class="h-5 w-5" />
            </span>
            <input id="barcode" type="text" name="barcode" value="{{ $value }}" autocomplete="off" spellcheck="false"
                   data-auto="{{ $auto }}" class="input pl-11 font-mono" placeholder="{{ $auto ? $auto : 'Kosongkan = dibuat otomatis' }}">
        </div>
        <button type="button" id="barcodeCameraBtn" class="btn-ghost shrink-0" title="Scan pakai kamera">
            <x-icon name="camera" class="h-4 w-4" /><span class="hidden sm:inline">Kamera</span>
        </button>
    </div>
    <p class="mt-1.5 text-xs text-slate-500">
        Klik kolom lalu scan QR code / barcode yang sudah tertempel di barang, atau kosongkan agar aplikasi membuat kode sendiri untuk dicetak sebagai QR code.
    </p>
    <div id="barcodePreviewWrap" class="mt-3 hidden items-center gap-4 rounded-xl bg-white p-3 ring-1 ring-slate-200">
        <div id="barcodePreview" class="h-24 w-24 shrink-0 [&>svg]:h-full [&>svg]:w-full"></div>
        <div class="min-w-0">
            <p class="text-xs font-semibold text-slate-500">Pratinjau QR code</p>
            <p id="barcodePreviewText" class="truncate font-mono text-sm font-bold text-slate-800"></p>
        </div>
    </div>
</div>

@include('partials.barcode-script')

@push('scripts')
<script>
    (function () {
        const input = document.getElementById('barcode');
        const wrap  = document.getElementById('barcodePreviewWrap');

        function preview() {
            const code = input.value.trim() || input.dataset.auto;
            if (!code || !window.qrcode) { wrap.classList.add('hidden'); wrap.classList.remove('flex'); return; }
            document.getElementById('barcodePreview').innerHTML = LyoBarcode.qrSvg(code);
            document.getElementById('barcodePreviewText').textContent = code;
            wrap.classList.remove('hidden');
            wrap.classList.add('flex');
        }

        // Scanner alat mengetik lalu Enter: jangan sampai form ikut ter-submit
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); preview(); LyoBarcode.beep(true); }
        });
        input.addEventListener('input', preview);

        document.getElementById('barcodeCameraBtn').addEventListener('click', function () {
            LyoBarcode.openCamera(function (code) {
                input.value = code;
                preview();
                LyoBarcode.beep(true);
            }, { closeOnScan: true });
        });

        preview();
    })();
</script>
@endpush
