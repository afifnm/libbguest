<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $latestBooks = Book::with(['images' => fn ($q) => $q->orderBy('sort_order')->limit(1)])
            ->latest()
            ->limit(10)
            ->get();

        return view('student.catalog', compact('latestBooks'));
    }

    public function show(string $slug): View
    {
        $book = Book::with('images')->where('slug', $slug)->firstOrFail();

        return view('student.book-detail', compact('book'));
    }

    public function profile(): View
    {
        $student = Auth::guard('student')->user();
        $totalVisits = $student->visits()->count();
        $thisMonthVisits = $student->visits()
            ->whereMonth('visit_date', now('Asia/Jakarta')->month)
            ->whereYear('visit_date', now('Asia/Jakarta')->year)
            ->count();

        return view('student.profile', compact('student', 'totalVisits', 'thisMonthVisits'));
    }

    public function search(Request $request): JsonResponse
    {
        $query = trim($request->get('q', ''));

        $books = Book::with(['images' => fn ($q) => $q->orderBy('sort_order')->limit(1)])
            ->when(strlen($query) >= 2, function ($q) use ($query) {
                $q->whereFullText(['title', 'author'], $query)
                  ->orWhere('title', 'like', "%{$query}%")
                  ->orWhere('author', 'like', "%{$query}%");
            })
            ->cursorPaginate(20);

        return response()->json([
            'books'       => $books->items(),
            'next_cursor' => $books->nextCursor()?->encode(),
        ]);
    }

    public function paginate(Request $request): JsonResponse
    {
        $books = Book::with(['images' => fn ($q) => $q->orderBy('sort_order')->limit(1)])
            ->cursorPaginate(20, ['*'], 'cursor', $request->get('cursor'));

        return response()->json([
            'books'       => $books->items(),
            'next_cursor' => $books->nextCursor()?->encode(),
        ]);
    }
}
