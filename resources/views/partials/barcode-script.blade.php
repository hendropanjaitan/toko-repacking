{{--
    Skrip bersama untuk barcode (dimuat sekali per halaman).

    - Scanner USB/Bluetooth bekerja seperti keyboard: mengetik kode sangat cepat lalu Enter.
      LyoBarcode.listen() menangkap "ketikan cepat" itu di mana pun fokus berada, lalu
      memancarkan event `barcode:scan` di window dengan detail { code }.
    - LyoBarcode.openCamera(onCode) membuka kamera (HP/laptop) untuk memindai QR code / barcode.
    - LyoBarcode.qrSvg(text) membuat gambar QR code (SVG) untuk pratinjau dan label cetak.
--}}
@once
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.js"></script>
<script>
window.LyoBarcode = (function () {
    const MAX_GAP_MS = 50;   // jeda maksimum antar karakter dari alat scanner
    const MIN_LENGTH = 4;    // kode terpendek yang dianggap hasil scan

    let audioCtx = null;
    function beep(ok = true) {
        try {
            audioCtx = audioCtx || new (window.AudioContext || window.webkitAudioContext)();
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.frequency.value = ok ? 1250 : 320;
            gain.gain.value = 0.08;
            osc.connect(gain).connect(audioCtx.destination);
            osc.start();
            osc.stop(audioCtx.currentTime + (ok ? 0.09 : 0.25));
        } catch (e) { /* audio tidak wajib */ }
    }

    function emit(code) {
        code = String(code || '').trim();
        if (code) window.dispatchEvent(new CustomEvent('barcode:scan', { detail: { code } }));
    }

    // ---------- Scanner alat (keyboard wedge) ----------
    let listening = false;
    function listen() {
        if (listening) return;
        listening = true;

        let buffer = '', lastAt = 0, target = null, snapshot = null;

        document.addEventListener('keydown', function (e) {
            if (e.ctrlKey || e.altKey || e.metaKey) return;
            // Kolom yang menangani scan sendiri (mis. kolom barcode di form vendor)
            if (e.target.closest && e.target.closest('[data-barcode-own]')) return;

            const now = performance.now();

            if (e.key === 'Enter') {
                if (buffer.length >= MIN_LENGTH && now - lastAt <= MAX_GAP_MS * 2) {
                    e.preventDefault();
                    // Kembalikan isi kolom yang sempat "terketik" oleh scanner
                    if (target && snapshot !== null && 'value' in target) {
                        target.value = snapshot;
                        target.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                    emit(buffer);
                }
                buffer = '';
                return;
            }

            if (e.key.length !== 1) return;

            if (now - lastAt > MAX_GAP_MS) {
                // Awal rangkaian ketikan baru
                buffer = '';
                target = e.target;
                snapshot = ('value' in target && target.type !== 'checkbox') ? target.value : null;
            }
            buffer += e.key;
            lastAt = now;
        }, true);
    }

    // ---------- Kamera ----------
    const LIB_URL = 'https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js';
    let libPromise = null;
    function loadLib() {
        if (window.Html5Qrcode) return Promise.resolve();
        libPromise = libPromise || new Promise(function (resolve, reject) {
            const s = document.createElement('script');
            s.src = LIB_URL;
            s.onload = resolve;
            s.onerror = function () { libPromise = null; reject(new Error('Gagal memuat library kamera. Periksa koneksi internet.')); };
            document.head.appendChild(s);
        });
        return libPromise;
    }

    let modal = null, reader = null, lastCode = '', lastCodeAt = 0;

    function buildModal() {
        modal = document.createElement('div');
        modal.className = 'fixed inset-0 z-[60] flex items-end justify-center bg-slate-900/70 p-4 backdrop-blur-sm sm:items-center';
        modal.innerHTML = `
            <div class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
                    <p class="text-sm font-bold text-slate-800">Scan QR Code dengan Kamera</p>
                    <button type="button" data-close class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="bg-slate-900"><div id="lyoCameraView" class="w-full"></div></div>
                <p data-status class="px-5 py-3 text-center text-xs font-medium text-slate-500">Menyalakan kamera…</p>
            </div>`;
        modal.addEventListener('click', function (e) {
            if (e.target === modal || e.target.closest('[data-close]')) closeCamera();
        });
        document.body.appendChild(modal);
    }

    function setCameraStatus(text, tone) {
        const el = modal && modal.querySelector('[data-status]');
        if (!el) return;
        el.textContent = text;
        el.className = 'px-5 py-3 text-center text-xs font-medium ' + (tone === 'error' ? 'text-rose-600' : 'text-slate-500');
    }

    async function openCamera(onCode, opts = {}) {
        buildModal();

        if (!window.isSecureContext || !navigator.mediaDevices) {
            setCameraStatus('Kamera hanya bisa dipakai lewat alamat localhost atau HTTPS. Gunakan alat scanner, atau buka aplikasi lewat http://127.0.0.1:8000.', 'error');
            return;
        }

        try {
            await loadLib();
            const F = window.Html5QrcodeSupportedFormats;
            reader = new window.Html5Qrcode('lyoCameraView', {
                verbose: false,
                formatsToSupport: [F.CODE_128, F.CODE_39, F.EAN_13, F.EAN_8, F.UPC_A, F.UPC_E, F.ITF, F.QR_CODE],
            });
            await reader.start(
                { facingMode: 'environment' },
                { fps: 12, qrbox: function (w, h) { const s = Math.floor(Math.min(260, w * 0.75, h * 0.75)); return { width: s, height: s }; } },
                function (decoded) {
                    const now = Date.now();
                    // Hindari satu barcode terbaca berkali-kali dalam sekejap
                    if (decoded === lastCode && now - lastCodeAt < 1500) return;
                    lastCode = decoded; lastCodeAt = now;
                    onCode(decoded);
                    if (opts.closeOnScan) closeCamera();
                    else setCameraStatus('Terbaca: ' + decoded + ' — arahkan ke QR code berikutnya');
                }
            );
            setCameraStatus(opts.closeOnScan ? 'Arahkan kamera ke QR code' : 'Arahkan kamera ke QR code. Kamera tetap menyala untuk scan berikutnya.');
        } catch (err) {
            setCameraStatus((err && err.message) || 'Kamera tidak bisa dibuka. Pastikan izin kamera sudah diberikan.', 'error');
        }
    }

    async function closeCamera() {
        try { if (reader && reader.isScanning) await reader.stop(); } catch (e) {}
        reader = null;
        modal?.remove();
        modal = null;
    }

    // ---------- Gambar QR code ----------
    function qrSvg(text) {
        const qr = window.qrcode(0, 'M');
        qr.addData(String(text));
        qr.make();
        return qr.createSvgTag({ cellSize: 4, margin: 4, scalable: true })
            .replace('preserveAspectRatio="xMinYMin meet"', 'preserveAspectRatio="xMidYMid meet"');
    }

    return { listen, emit, beep, openCamera, closeCamera, qrSvg };
})();
</script>
@endpush
@endonce
