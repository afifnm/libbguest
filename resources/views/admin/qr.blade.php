@extends('layouts.admin')

@section('title', 'QR Code Buku Tamu')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold font-serif text-[#8B5E3C] dark:text-[#C8A27A]" style="font-family: 'Lora', serif">QR Code Buku Tamu</h1>
        <form method="POST" action="{{ route('admin.qr.regenerate') }}">
            @csrf
            <button type="submit"
                class="bg-[#8B5E3C] text-white text-sm font-medium px-4 py-2 rounded-xl hover:bg-[#7A5235] transition-colors min-h-[44px]"
                onclick="return confirm('Regenerate QR Code hari ini?')">
                🔄 Regenerate
            </button>
        </form>
    </div>

    <div class="max-w-sm mx-auto">
        <div class="bg-white dark:bg-[#292524] rounded-2xl border border-[#E8DFD0] dark:border-[#3A3530] p-6 text-center" id="qr-card">
            {{-- Logo + School --}}
            <div class="mb-4">
                <div class="text-3xl mb-1">📚</div>
                <h2 class="font-bold text-lg text-[#8B5E3C]" style="font-family: 'Lora', serif">SMKN 2 Karanganyar</h2>
                <p class="text-sm text-[#9C8F85]">Perpustakaan Digital</p>
            </div>

            {{-- QR Code --}}
            <div class="flex justify-center my-6">
                {!! $qrSvg !!}
            </div>

            <p class="text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6] mb-1">
                Scan untuk mengisi buku tamu
            </p>
            <p class="text-xs text-[#9C8F85]">
                Berlaku: {{ $qrToken->valid_date->format('d F Y') }}
            </p>
        </div>

        {{-- Print Button --}}
        <button onclick="window.print()"
            class="mt-4 w-full bg-[#5B7553] text-white font-semibold py-3 rounded-xl hover:bg-[#4E6647] transition-colors flex items-center justify-center gap-2">
            🖨️ Print QR Code
        </button>

        <div class="mt-3 p-3 bg-[#FAF6EF] dark:bg-[#1C1917] rounded-xl text-xs text-[#9C8F85] space-y-1">
            <p><strong>URL Kunjungan:</strong></p>
            <p class="break-all font-mono text-[#8B5E3C]">{{ $visitUrl }}</p>
        </div>
    </div>
</div>
@endsection

@push('head')
<style>
@media print {
    body * { visibility: hidden; }
    #qr-card, #qr-card * { visibility: visible; }
    #qr-card {
        position: fixed !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        width: 14cm !important;
        border: 2px solid #8B5E3C !important;
        padding: 2cm !important;
    }
    #qr-card svg { width: 12cm !important; height: 12cm !important; }
}
</style>
@endpush
