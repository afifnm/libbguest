<?php

use App\Models\QrToken;
use Illuminate\Support\Facades\Schedule;

// Pastikan selalu tersedia satu QR aktif tanpa rotasi harian.
Schedule::call(function () {
    QrToken::getOrCreateActive();
})->dailyAt('00:01')->timezone('Asia/Jakarta');

// Bersihkan token yang sudah kedaluwarsa lebih dari 30 hari.
Schedule::call(function () {
    QrToken::where('expires_at', '<', now('Asia/Jakarta')->subDays(30))->delete();
})->weekly();
