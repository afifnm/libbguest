<?php

use App\Models\QrToken;
use Illuminate\Support\Facades\Schedule;

// Rotate QR token setiap hari jam 00:01 WIB
Schedule::call(function () {
    QrToken::getOrCreateToday();
})->dailyAt('00:01')->timezone('Asia/Jakarta');

// Bersihkan token lama (lebih dari 30 hari) setiap minggu
Schedule::call(function () {
    QrToken::where('valid_date', '<', now('Asia/Jakarta')->subDays(30)->toDateString())->delete();
})->weekly();
