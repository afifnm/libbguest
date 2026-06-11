<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\QrToken;
use App\Models\Visit;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function record(Request $request): View|RedirectResponse
    {
        $token = $request->get('t', '');

        if (! $token || ! QrToken::isValid($token)) {
            return view('student.visit-invalid');
        }

        $student = Auth::guard('student')->user();
        $today   = now('Asia/Jakarta');

        if ($student->hasVisitedToday()) {
            return view('student.visit-already', compact('student'));
        }

        try {
            Visit::create([
                'student_id' => $student->id,
                'visit_date' => $today->toDateString(),
                'visited_at' => $today,
            ]);
        } catch (UniqueConstraintViolationException) {
            return view('student.visit-already', compact('student'));
        }

        return view('student.visit-success', compact('student'));
    }

    public function scan(): View
    {
        return view('student.scan');
    }

    public function history(): View
    {
        $student = Auth::guard('student')->user();

        $visits = $student->visits()
            ->orderByDesc('visit_date')
            ->paginate(20);

        $thisMonthCount = $student->visits()
            ->whereMonth('visit_date', now('Asia/Jakarta')->month)
            ->whereYear('visit_date', now('Asia/Jakarta')->year)
            ->count();

        return view('student.history', compact('visits', 'thisMonthCount', 'student'));
    }
}
