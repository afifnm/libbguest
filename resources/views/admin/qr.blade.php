@extends('layouts.admin')

@section('title', 'QR Code Buku Tamu')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-400 via-blue-500 to-cyan-400 p-5 text-white shadow-lg shadow-sky-400/25 lg:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="mb-1 text-xs font-semibold uppercase tracking-[0.18em] text-white/75">Buku Tamu Digital</p>
                <h1 class="text-xl font-bold lg:text-2xl" style="font-family: 'Lora', serif">QR Code Kunjungan</h1>
                <p class="mt-1 text-sm text-white/85">Satu QR dapat digunakan sampai masa berlaku berakhir.</p>
            </div>
            <div class="rounded-2xl border border-white/25 bg-white/15 px-4 py-3 backdrop-blur">
                <p class="text-xs text-white/75">Status QR</p>
                <p class="mt-0.5 flex items-center gap-2 text-sm font-bold">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-300"></span>
                    Aktif sampai {{ $qrToken->expires_at->format('d/m/Y H:i') }} WIB
                </p>
            </div>
        </div>
    </div>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,420px)_minmax(0,1fr)]">
        <div>
            <div class="rounded-3xl border border-[#D7EAF8] bg-white p-6 text-center shadow-sm dark:border-[#1E3A4F] dark:bg-[#0F2538]" id="qr-card">
                <div class="mb-4">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-100 text-2xl">📚</div>
                    <h2 class="text-lg font-bold text-[#0284C7] dark:text-[#7DD3FC]" style="font-family: 'Lora', serif">SMKN 2 Karanganyar</h2>
                    <p class="text-sm text-[#64748B]">Perpustakaan Digital</p>
                </div>

                <div class="my-5 flex justify-center rounded-2xl border border-sky-100 bg-white p-3">
                    {!! $qrSvg !!}
                </div>

                <p class="text-sm font-semibold text-[#1E3A5F] dark:text-[#E6F4FF]">Scan untuk mengisi buku tamu</p>
                <div class="mt-3 rounded-xl bg-[#F4F9FF] px-3 py-2 text-xs text-[#64748B] dark:bg-[#071827]">
                    Berlaku {{ $qrToken->created_at->format('d/m/Y H:i') }}–{{ $qrToken->expires_at->format('d/m/Y H:i') }} WIB
                </div>
            </div>

            <button onclick="window.print()"
                class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-[#0284C7] py-3 font-semibold text-white transition-colors hover:bg-[#0369A1]">
                🖨️ Cetak QR Code
            </button>
        </div>

        <div class="space-y-4">
            <div class="rounded-2xl border border-[#D7EAF8] bg-white p-5 dark:border-[#1E3A4F] dark:bg-[#0F2538]">
                <div class="mb-4">
                    <h2 class="font-bold text-[#1E3A5F] dark:text-[#E6F4FF]">Atur Masa Berlaku</h2>
                    <p class="mt-1 text-sm text-[#64748B]">Default 1 bulan. QR tidak berubah setiap hari, jadi tidak perlu dicetak ulang selama masih aktif.</p>
                </div>

                <form method="POST" action="{{ route('admin.qr.regenerate') }}" class="space-y-4"
                      onsubmit="return confirm('Buat QR baru? QR yang sedang aktif akan langsung dinonaktifkan.')">
                    @csrf
                    <div class="grid gap-3 sm:grid-cols-[minmax(0,140px)_minmax(0,1fr)]">
                        <div>
                            <label for="duration_value" class="mb-1.5 block text-sm font-medium text-[#1E3A5F] dark:text-[#E6F4FF]">Durasi</label>
                            <input id="duration_value" name="duration_value" type="number" min="1" required
                                value="{{ old('duration_value', $qrToken->duration_value) }}"
                                class="input-field">
                        </div>
                        <div>
                            <label for="duration_unit" class="mb-1.5 block text-sm font-medium text-[#1E3A5F] dark:text-[#E6F4FF]">Satuan</label>
                            <select id="duration_unit" name="duration_unit" class="input-field">
                                <option value="day" @selected(old('duration_unit', $qrToken->duration_unit) === 'day')>Hari</option>
                                <option value="week" @selected(old('duration_unit', $qrToken->duration_unit) === 'week')>Minggu</option>
                                <option value="month" @selected(old('duration_unit', $qrToken->duration_unit) === 'month')>Bulan</option>
                            </select>
                        </div>
                    </div>

                    @error('duration_value')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    @error('duration_unit')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="btn-primary w-full sm:w-auto">
                        🔄 Terapkan dan Buat QR Baru
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-sky-200 bg-sky-50 p-4 text-sm text-sky-900 dark:border-sky-900/60 dark:bg-sky-950/40 dark:text-sky-200">
                <p class="font-semibold">URL kunjungan</p>
                <p class="mt-1 break-all font-mono text-xs text-[#0284C7] dark:text-[#7DD3FC]">{{ $visitUrl }}</p>
                <p class="mt-3 text-xs text-sky-700 dark:text-sky-300">Masa berlaku dapat diubah kapan saja. Membuat QR baru akan membatalkan QR sebelumnya.</p>
            </div>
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
        border: 2px solid #0284C7 !important;
        padding: 2cm !important;
        background: white !important;
    }
    #qr-card svg { width: 12cm !important; height: 12cm !important; }
}
</style>
@endpush
