<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class QrToken extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'token',
        'valid_date',
        'created_at',
    ];

    protected $casts = [
        'valid_date' => 'date',
        'created_at' => 'datetime',
    ];

    public static function getOrCreateToday(): self
    {
        $today = now('Asia/Jakarta')->toDateString();

        return static::firstOrCreate(
            ['valid_date' => $today],
            ['token' => Str::random(40), 'created_at' => now()]
        );
    }

    public static function isValid(string $token): bool
    {
        $today = now('Asia/Jakarta')->toDateString();

        return static::where('token', $token)
            ->where('valid_date', $today)
            ->exists();
    }

    public static function regenerateToday(): self
    {
        $today = now('Asia/Jakarta')->toDateString();

        static::where('valid_date', $today)->delete();

        return static::create([
            'token'      => Str::random(40),
            'valid_date' => $today,
            'created_at' => now(),
        ]);
    }
}
