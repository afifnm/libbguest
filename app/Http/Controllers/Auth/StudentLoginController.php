<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentLoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.student-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'nis' => ['required', 'string', 'max:20'],
        ]);

        $student = Student::where('nis', $request->nis)
            ->where('is_active', true)
            ->first();

        if (! $student) {
            return back()
                ->withInput()
                ->withErrors(['nis' => 'NIS tidak ditemukan, hubungi petugas perpustakaan.']);
        }

        Auth::guard('student')->login($student, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('student.catalog'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
