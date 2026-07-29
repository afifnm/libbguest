<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visit extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'student_id',
        'visit_date',
        'visited_at',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'visited_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->whereHas('student', function (Builder $studentQuery) use ($search): void {
                    $studentQuery->where(function (Builder $identityQuery) use ($search): void {
                        $identityQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('nis', 'like', "%{$search}%");
                    });
                });
            })
            ->when($filters['from'] ?? null, fn (Builder $query, string $from) =>
                $query->whereDate('visit_date', '>=', $from)
            )
            ->when($filters['to'] ?? null, fn (Builder $query, string $to) =>
                $query->whereDate('visit_date', '<=', $to)
            )
            ->when($filters['major'] ?? null, fn (Builder $query, string $major) =>
                $query->whereHas('student', fn (Builder $studentQuery) =>
                    $studentQuery->where('major_code', $major)
                )
            )
            ->when($filters['entry_year'] ?? null, fn (Builder $query, int|string $entryYear) =>
                $query->whereHas('student', fn (Builder $studentQuery) =>
                    $studentQuery->where('entry_year', (int) $entryYear)
                )
            );
    }
}
