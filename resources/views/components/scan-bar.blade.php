@props(['hint' => 'Arahkan scanner ke barcode, atau tekan tombol kamera.'])

{{-- Kotak scan: menerima input alat scanner di mana pun fokus berada + tombol kamera. --}}
<div {{ $attributes->merge(['class' => 'card overflow-hidden ring-2 ring-brand-200']) }}>
    <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:p-5">
        <span class="hidden h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700 sm:flex">
            <x-icon name="barcode" class="h-6 w-6" />
        </span>

        <div class="relative flex-1" data-barcode-own>
            <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-brand-500 sm:hidden">
                <x-icon name="barcode" class="h-5 w-5" />
            </span>
            <input id="scanInput" type="text" inputmode="text" autocomplete="off" autocapitalize="off" spellcheck="false"
                   class="input pl-11 font-mono text-base sm:pl-3.5"
                   placeholder="Scan QR code / barcode di sini…" aria-label="Kolom scan QR code">
        </div>

        <button type="button" id="scanCameraBtn" class="btn-ghost shrink-0">
            <x-icon name="camera" class="h-4 w-4" /> Kamera
        </button>
    </div>

    <div id="scanStatus" class="flex items-center gap-2 border-t border-slate-100 bg-slate-50/80 px-5 py-2.5 text-xs font-medium text-slate-500">
        <span data-dot class="h-2 w-2 shrink-0 rounded-full bg-slate-300"></span>
        <span data-text>{{ $hint }}</span>
    </div>
</div>

@include('partials.barcode-script')

@once
@push('scripts')
<script>
window.LyoScanBar = (function () {
    const input  = document.getElementById('scanInput');
    const status = document.getElementById('scanStatus');
    const tones  = {
        ok:    ['bg-emerald-50 text-emerald-800', 'bg-emerald-500'],
        warn:  ['bg-amber-50 text-amber-800',     'bg-amber-500'],
        error: ['bg-rose-50 text-rose-800',       'bg-rose-500'],
        idle:  ['bg-slate-50/80 text-slate-500',  'bg-slate-300'],
    };

    function show(tone, text) {
        const [box, dot] = tones[tone] || tones.idle;
        status.className = 'flex items-center gap-2 border-t border-slate-100 px-5 py-2.5 text-xs font-medium ' + box;
        status.querySelector('[data-dot]').className = 'h-2 w-2 shrink-0 rounded-full ' + dot;
        status.querySelector('[data-text]').textContent = text;
        if (tone === 'ok' || tone === 'error') LyoBarcode.beep(tone === 'ok');
    }

    // Enter di kolom scan = kirim kode (jangan submit form)
    input.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        LyoBarcode.emit(input.value);
        input.value = '';
    });

    document.getElementById('scanCameraBtn').addEventListener('click', function () {
        LyoBarcode.openCamera(LyoBarcode.emit);
    });

    LyoBarcode.listen();

    return { show, focus: function () { input.focus(); } };
})();
</script>
@endpush
@endonce
