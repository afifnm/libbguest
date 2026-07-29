<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = Cache::remember('admin.dashboard.stats', 600, function () {
            $today     = now('Asia/Jakarta')->toDateString();
            $yesterday = now('Asia/Jakarta')->subDay()->toDateString();
            $weekStart = now('Asia/Jakarta')->startOfWeek()->toDateString();
            $monthStart = now('Asia/Jakarta')->startOfMonth()->toDateString();

            return [
                'today'       => Visit::where('visit_date', $today)->count(),
                'yesterday'   => Visit::where('visit_date', $yesterday)->count(),
                'this_week'   => Visit::whereBetween('visit_date', [$weekStart, $today])->count(),
                'this_month'  => Visit::whereBetween('visit_date', [$monthStart, $today])->count(),
            ];
        });

        $last7Days = Cache::remember('admin.dashboard.last7days.v2', 600, function () {
            $rows = Visit::select(DB::raw('visit_date, COUNT(*) as total'))
                ->where('visit_date', '>=', now('Asia/Jakarta')->subDays(6)->toDateString())
                ->groupBy('visit_date')
                ->orderBy('visit_date')
                ->get();

            return [
                'labels' => $rows->map(fn ($row) => $row->visit_date->format('d/m'))->all(),
                'totals' => $rows->map(fn ($row) => (int) $row->total)->all(),
            ];
        });

        $last6Months = Cache::remember('admin.dashboard.last6months.v2', 600, function () {
            $rows = Visit::select(DB::raw('DATE_FORMAT(visit_date, "%Y-%m") as month, COUNT(*) as total'))
                ->where('visit_date', '>=', now('Asia/Jakarta')->subMonths(5)->startOfMonth()->toDateString())
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            return [
                'labels' => $rows->pluck('month')->all(),
                'totals' => $rows->map(fn ($row) => (int) $row->total)->all(),
            ];
        });

        $topStudents = Cache::remember('admin.dashboard.top_students.v2', 600, function () {
            return Visit::select('student_id', DB::raw('COUNT(*) as total'))
                ->with('student')
                ->where('visit_date', '>=', now('Asia/Jakarta')->subMonths(3)->toDateString())
                ->groupBy('student_id')
                ->orderByDesc('total')
                ->limit(10)
                ->get()
                ->map(fn ($row) => [
                    'name' => $row->student?->name ?? '-',
                    'class_name' => $row->student?->class_name ?? '-',
                    'total' => (int) $row->total,
                ])
                ->values()
                ->all();
        });

        $hourlyStats = Cache::remember('admin.dashboard.hourly.v2', 600, function () {
            return Visit::select(DB::raw('HOUR(visited_at) as hour, COUNT(*) as total'))
                ->whereBetween('visit_date', [
                    now('Asia/Jakarta')->startOfMonth()->toDateString(),
                    now('Asia/Jakarta')->toDateString(),
                ])
                ->groupBy('hour')
                ->orderBy('hour')
                ->get()
                ->mapWithKeys(fn ($row) => [(int) $row->hour => (int) $row->total])
                ->all();
        });

        $todayVisits = Visit::with('student')
            ->where('visit_date', now('Asia/Jakarta')->toDateString())
            ->orderByDesc('visited_at')
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'last7Days', 'last6Months', 'topStudents', 'hourlyStats', 'todayVisits'
        ));
    }
}
