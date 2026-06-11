<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    protected $rememberTokenName = null;

    protected $fillable = [
        'nis',
        'name',
        'entry_year',
        'major_code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'entry_year' => 'integer',
    ];

    public $timestamps = true;

    protected function grade(): Attribute
    {
        return Attribute::get(function (): string {
            $now = now('Asia/Jakarta');
            $diff = $now->year - $this->entry_year;
            $tingkat = $now->month >= 7 ? $diff + 1 : $diff;

            return match (true) {
                $tingkat <= 0  => 'Belum Aktif',
                $tingkat === 1 => 'X',
                $tingkat === 2 => 'XI',
                $tingkat === 3 => 'XII',
                default        => 'Alumni',
            };
        });
    }

    protected function className(): Attribute
    {
        return Attribute::get(fn (): string =>
            trim($this->grade . ' ' . $this->major_code)
        );
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    public function hasVisitedToday(): bool
    {
        return $this->visits()
            ->whereDate('visit_date', now('Asia/Jakarta')->toDateString())
            ->exists();
    }
}
