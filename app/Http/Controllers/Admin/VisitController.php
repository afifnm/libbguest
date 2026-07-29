<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'major' => ['nullable', 'string', 'max:20'],
            'entry_year' => ['nullable', 'integer', 'min:2000', 'max:'.(now()->year + 1)],
            'per_page' => ['nullable', 'integer', 'in:25,50,100'],
        ]);

        $filteredQuery = Visit::query()->filter($filters);
        $totalVisits = (clone $filteredQuery)->count();
        $activeDays = (clone $filteredQuery)->distinct()->count('visit_date');

        $stats = [
            'total' => $totalVisits,
            'unique_students' => (clone $filteredQuery)->distinct()->count('student_id'),
            'today' => (clone $filteredQuery)
                ->whereDate('visit_date', now('Asia/Jakarta')->toDateString())
                ->count(),
            'daily_average' => $activeDays > 0 ? round($totalVisits / $activeDays, 1) : 0,
        ];

        $hourExpression = DB::connection()->getDriverName() === 'sqlite'
            ? "CAST(strftime('%H', visited_at) AS INTEGER)"
            : 'HOUR(visited_at)';

        $peakHour = (clone $filteredQuery)
            ->selectRaw("{$hourExpression} as hour, COUNT(*) as total")
            ->groupBy('hour')
            ->orderByDesc('total')
            ->orderBy('hour')
            ->first();

        $dailyTrend = (clone $filteredQuery)
            ->selectRaw('visit_date, COUNT(*) as total')
            ->groupBy('visit_date')
            ->orderByDesc('visit_date')
            ->limit(14)
            ->get()
            ->reverse()
            ->values();

        $trendMaximum = max(1, (int) $dailyTrend->max('total'));

        $topStudents = (clone $filteredQuery)
            ->select('student_id', DB::raw('COUNT(*) as total'))
            ->with(['student:id,nis,name,entry_year,major_code,is_active'])
            ->groupBy('student_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $monthStart = now('Asia/Jakarta')->startOfMonth()->toDateString();
        $monthEnd = now('Asia/Jakarta')->endOfMonth()->toDateString();
        $perPage = (int) ($filters['per_page'] ?? 25);

        $visits = (clone $filteredQuery)
            ->with(['student' => function ($query) use ($monthStart, $monthEnd): void {
                $query->select(['id', 'nis', 'name', 'entry_year', 'major_code', 'is_active'])
                    ->withCount([
                        'visits as monthly_visits_count' => fn (Builder $visitQuery) =>
                            $visitQuery->whereBetween('visit_date', [$monthStart, $monthEnd]),
                    ]);
            }])
            ->orderByDesc('visited_at')
            ->paginate($perPage)
            ->withQueryString();

        $majors = Student::query()
            ->where('major_code', '<>', '')
            ->distinct()
            ->orderBy('major_code')
            ->pluck('major_code');

        $entryYears = Student::query()
            ->distinct()
            ->orderByDesc('entry_year')
            ->pluck('entry_year');

        return view('admin.visits.index', compact(
            'visits',
            'stats',
            'filters',
            'peakHour',
            'dailyTrend',
            'trendMaximum',
            'topStudents',
            'majors',
            'entryYears',
        ));
    }
}
