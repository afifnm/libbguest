@extends('layouts.app')

@section('title', 'Scan QR — ' . config('app.name'))

@push('head')
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
@endpush

@section('content')
<div class="max-w-lg mx-auto px-4 pt-6 pb-4">

    {{-- Header --}}
    <div class="flex items-start justify-between mb-6">
        <div>
            <h1 class="text-lg font-bold text-[#3F3A34] dark:text-[#E7E0D6]" style="font-family: 'Lora', serif">
                Scan QR Presensi
            </h1>
            <p class="text-sm text-[#9C8F85] dark:text-[#7A6F65] mt-0.5">
                Arahkan kamera ke QR code di perpustakaan
            </p>
        </div>
        <button @click="toggle()" class="p-2 rounded-xl hover:bg-white dark:hover:bg-[#292524] transition-colors flex-shrink-0">
            <svg x-show="!isDark" class="w-5 h-5 text-[#9C8F85]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
            </svg>
            <svg x-show="isDark" class="w-5 h-5 text-[#9C8F85]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
            </svg>
        </button>
    </div>

    {{-- Camera viewport --}}
    <div class="relative rounded-2xl overflow-hidden bg-black shadow-lg" style="aspect-ratio:1">
        <div id="qr-reader" class="w-full h-full"></div>

        {{-- Scan frame overlay --}}
        <div id="scan-overlay" class="absolute inset-0 pointer-events-none flex items-center justify-center">
            <div class="relative w-52 h-52">
                {{-- Corner brackets --}}
                <span class="absolute top-0 left-0 w-8 h-8 border-t-4 border-l-4 border-[#8B5E3C] rounded-tl-lg"></span>
                <span class="absolute top-0 right-0 w-8 h-8 border-t-4 border-r-4 border-[#8B5E3C] rounded-tr-lg"></span>
                <span class="absolute bottom-0 left-0 w-8 h-8 border-b-4 border-l-4 border-[#8B5E3C] rounded-bl-lg"></span>
                <span class="absolute bottom-0 right-0 w-8 h-8 border-b-4 border-r-4 border-[#8B5E3C] rounded-br-lg"></span>
                {{-- Scan line animation --}}
                <div id="scan-line" class="absolute left-2 right-2 h-0.5 bg-[#8B5E3C]/70 top-0 rounded"
                     style="animation: scanline 2s linear infinite;"></div>
            </div>
        </div>
    </div>

    {{-- Status --}}
    <div id="status-area" class="mt-4 text-center">
        <p id="status-text" class="text-sm text-[#9C8F85]">Menunggu QR code...</p>
    </div>

    {{-- Error / no-camera fallback --}}
    <div id="error-area" class="hidden mt-4">
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl p-4 text-center">
            <p id="error-text" class="text-sm text-red-600 dark:text-red-400 mb-3"></p>
            <p class="text-xs text-[#9C8F85]">
                Pastikan browser memiliki izin kamera, atau minta petugas untuk memindai QR code melalui halaman kunjungan.
            </p>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<style>
    @keyframes scanline {
        0%   { top: 4px; opacity: 1; }
        90%  { top: calc(100% - 4px); opacity: 1; }
        100% { top: calc(100% - 4px); opacity: 0; }
    }
    /* hide default html5-qrcode UI elements */
    #qr-reader__header_message,
    #qr-reader__status_span,
    #qr-reader__dashboard,
    #qr-reader select,
    #qr-reader button {
        display: none !important;
    }
    #qr-reader video {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        border-radius: 0 !important;
    }
</style>
<script>
(function () {
    const statusText  = document.getElementById('status-text');
    const errorArea   = document.getElementById('error-area');
    const errorText   = document.getElementById('error-text');
    const scanOverlay = document.getElementById('scan-overlay');

    let scanned = false;

    function showError(msg) {
        errorArea.classList.remove('hidden');
        errorText.textContent = msg;
        scanOverlay.classList.add('hidden');
        statusText.textContent = '';
    }

    function onScanSuccess(decodedText) {
        if (scanned) return;
        scanned = true;

        let token = null;
        try {
            const url = new URL(decodedText);
            token = url.searchParams.get('t');
        } catch (_) {
            // decodedText might be just the token itself
            if (/^[a-f0-9]{40}$/i.test(decodedText)) token = decodedText;
        }

        if (!token) {
            statusText.textContent = 'QR code tidak dikenali, coba lagi.';
            scanned = false;
            return;
        }

        statusText.textContent = 'QR code terdeteksi, memproses...';
        statusText.classList.remove('text-[#9C8F85]');
        statusText.classList.add('text-[#5B7553]', 'font-semibold');

        html5QrCode.stop().then(() => {
            window.location.href = '{{ route("student.visit") }}?t=' + encodeURIComponent(token);
        }).catch(() => {
            window.location.href = '{{ route("student.visit") }}?t=' + encodeURIComponent(token);
        });
    }

    const html5QrCode = new Html5Qrcode('qr-reader');

    Html5Qrcode.getCameras().then(cameras => {
        if (!cameras || cameras.length === 0) {
            showError('Tidak ada kamera yang terdeteksi di perangkat ini.');
            return;
        }

        // prefer back/environment camera
        const cam = cameras.find(c => /back|rear|environment/i.test(c.label)) || cameras[cameras.length - 1];

        html5QrCode.start(
            { deviceId: { exact: cam.id } },
            { fps: 10, qrbox: { width: 210, height: 210 }, aspectRatio: 1 },
            onScanSuccess,
            () => {}
        ).catch(err => {
            // fallback: try facingMode environment
            html5QrCode.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 210, height: 210 }, aspectRatio: 1 },
                onScanSuccess,
                () => {}
            ).catch(err2 => {
                showError('Tidak dapat mengakses kamera: ' + (err2.message || err2));
            });
        });
    }).catch(err => {
        showError('Izin kamera ditolak atau tidak tersedia: ' + (err.message || err));
    });
})();
</script>
@endpush
