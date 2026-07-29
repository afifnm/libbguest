<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class QrToken extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'token',
        'valid_date',
        'expires_at',
        'duration_value',
        'duration_unit',
        'created_at',
    ];

    protected $casts = [
        'valid_date' => 'date',
        'expires_at' => 'datetime',
        'duration_value' => 'integer',
        'created_at' => 'datetime',
    ];

    public static function getOrCreateActive(): self
    {
        if ($activeToken = static::active()) {
            return $activeToken;
        }

        $latestToken = static::query()->latest('created_at')->first();
        $durationValue = max(1, (int) ($latestToken?->duration_value ?? 1));
        $durationUnit = in_array($latestToken?->duration_unit, ['day', 'week', 'month'], true)
            ? $latestToken->duration_unit
            : 'month';

        return static::regenerate($durationValue, $durationUnit);
    }

    public static function active(): ?self
    {
        $now = now('Asia/Jakarta');

        return static::query()
            ->where(function ($query) use ($now): void {
                $query->where('expires_at', '>', $now)
                    ->orWhere(function ($legacyQuery) use ($now): void {
                        $legacyQuery->whereNull('expires_at')
                            ->whereDate('valid_date', $now->toDateString());
                    });
            })
            ->latest('created_at')
            ->first();
    }

    public static function isValid(string $token): bool
    {
        $now = now('Asia/Jakarta');

        return static::query()
            ->where('token', $token)
            ->where(function ($query) use ($now): void {
                $query->where('expires_at', '>', $now)
                    ->orWhere(function ($legacyQuery) use ($now): void {
                        $legacyQuery->whereNull('expires_at')
                            ->whereDate('valid_date', $now->toDateString());
                    });
            })
            ->exists();
    }

    public static function regenerate(int $durationValue, string $durationUnit): self
    {
        if ($durationValue < 1 || ! in_array($durationUnit, ['day', 'week', 'month'], true)) {
            throw new InvalidArgumentException('Durasi QR Code tidak valid.');
        }

        return DB::transaction(function () use ($durationValue, $durationUnit): self {
            $now = now('Asia/Jakarta');
            $today = $now->toDateString();
            $expiresAt = static::calculateExpiration($now, $durationValue, $durationUnit);

            static::query()
                ->where(function ($query) use ($now): void {
                    $query->where('expires_at', '>', $now)
                        ->orWhere(function ($legacyQuery) use ($now): void {
                            $legacyQuery->whereNull('expires_at')
                                ->whereDate('valid_date', $now->toDateString());
                        });
                })
                ->delete();

            static::query()->whereDate('valid_date', $today)->delete();

            return static::create([
                'token' => Str::random(40),
                'valid_date' => $today,
                'expires_at' => $expiresAt,
                'duration_value' => $durationValue,
                'duration_unit' => $durationUnit,
                'created_at' => $now,
            ]);
        });
    }

    private static function calculateExpiration(Carbon $startedAt, int $value, string $unit): Carbon
    {
        return match ($unit) {
            'day' => $startedAt->copy()->addDays($value),
            'week' => $startedAt->copy()->addWeeks($value),
            'month' => $startedAt->copy()->addMonthsNoOverflow($value),
        };
    }
}
