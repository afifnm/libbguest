<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Intervention\Image\Laravel\Facades\Image;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $books = Book::with(['images' => fn ($q) => $q->orderBy('sort_order')])
            ->when($request->search, fn ($q, $s) =>
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('author', 'like', "%{$s}%")
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.books.index', compact('books'));
    }

    public function create(): View
    {
        return view('admin.books.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title'        => ['required', 'string', 'max:200'],
            'synopsis'     => ['nullable', 'string'],
            'author'       => ['required', 'string', 'max:150'],
            'publisher'    => ['required', 'string', 'max:150'],
            'publish_year' => ['required', 'integer', 'min:1900', 'max:' . now()->year + 1],
            'covers'       => ['required', 'array', 'min:1', 'max:5'],
            'covers.*'     => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $book = Book::create([
            'title'        => $data['title'],
            'synopsis'     => $data['synopsis'],
            'author'       => $data['author'],
            'publisher'    => $data['publisher'],
            'publish_year' => $data['publish_year'],
        ]);

        $this->processAndSaveImages($book, $request->file('covers'));

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Book $book): View
    {
        $book->load('images');
        return view('admin.books.show', compact('book'));
    }

    public function edit(Book $book): View
    {
        $book->load('images');
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $data = $request->validate([
            'title'        => ['required', 'string', 'max:200'],
            'synopsis'     => ['nullable', 'string'],
            'author'       => ['required', 'string', 'max:150'],
            'publisher'    => ['required', 'string', 'max:150'],
            'publish_year' => ['required', 'integer', 'min:1900', 'max:' . now()->year + 1],
            'covers'       => ['nullable', 'array', 'max:5'],
            'covers.*'     => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $book->update([
            'title'        => $data['title'],
            'synopsis'     => $data['synopsis'],
            'author'       => $data['author'],
            'publisher'    => $data['publisher'],
            'publish_year' => $data['publish_year'],
        ]);

        if ($request->hasFile('covers')) {
            $nextSort = $book->images()->max('sort_order') + 1;
            $this->processAndSaveImages($book, $request->file('covers'), $nextSort);
        }

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        foreach ($book->images as $image) {
            Storage::disk('public')->delete($image->path);
            Storage::disk('public')->delete(str_replace('.webp', '_thumb.webp', $image->path));
        }
        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }

    public function uploadImages(Request $request, Book $book): JsonResponse
    {
        $request->validate([
            'covers'   => ['required', 'array', 'max:5'],
            'covers.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $nextSort = $book->images()->max('sort_order') + 1;
        $images   = $this->processAndSaveImages($book, $request->file('covers'), $nextSort);

        return response()->json(['images' => $images]);
    }

    public function deleteImage(Book $book, BookImage $image): JsonResponse
    {
        abort_if($image->book_id !== $book->id, 404);

        Storage::disk('public')->delete($image->path);
        Storage::disk('public')->delete(str_replace('.webp', '_thumb.webp', $image->path));
        $image->delete();

        return response()->json(['ok' => true]);
    }

    public function sortImage(Request $request, Book $book, BookImage $image): JsonResponse
    {
        abort_if($image->book_id !== $book->id, 404);

        $request->validate(['sort_order' => ['required', 'integer', 'min:0']]);
        $image->update(['sort_order' => $request->sort_order]);

        return response()->json(['ok' => true]);
    }

    private function processAndSaveImages(Book $book, array $files, int $startSort = 0): array
    {
        $saved = [];
        $sort  = $startSort;

        foreach ($files as $file) {
            $hash    = Str::random(32);
            $dirPath = 'books/' . $book->id;

            Storage::disk('public')->makeDirectory($dirPath);

            $displayPath = "{$dirPath}/{$hash}.webp";
            $thumbPath   = "{$dirPath}/{$hash}_thumb.webp";

            $displayAbsPath = Storage::disk('public')->path($displayPath);
            $thumbAbsPath   = Storage::disk('public')->path($thumbPath);

            Image::read($file->getRealPath())
                ->scale(width: 800)
                ->toWebp(quality: 85)
                ->save($displayAbsPath);

            Image::read($file->getRealPath())
                ->scale(width: 300)
                ->toWebp(quality: 80)
                ->save($thumbAbsPath);

            $image = $book->images()->create([
                'path'       => $displayPath,
                'sort_order' => $sort++,
            ]);

            $saved[] = $image;
        }

        return $saved;
    }
}
