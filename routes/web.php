<?php

use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\StudentLoginController;
use App\Http\Controllers\Student\CatalogController;
use App\Http\Controllers\Student\VisitController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\QrController;
use App\Http\Controllers\Admin\VisitExportController;
use App\Http\Controllers\Admin\VisitController as AdminVisitController;
use Illuminate\Support\Facades\Route;

// -------------------------------------------
// Guest routes (siswa login page)
// -------------------------------------------
Route::middleware('guest:student')->group(function () {
    Route::get('/login', [StudentLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [StudentLoginController::class, 'login'])->middleware('throttle:10,1');
});

Route::post('/logout', [StudentLoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth.student');

// -------------------------------------------
// Siswa routes
// -------------------------------------------
Route::middleware('auth.student')->group(function () {
    Route::get('/', [CatalogController::class, 'index'])->name('student.catalog');
    Route::get('/buku/{slug}', [CatalogController::class, 'show'])->name('student.book.show');
    Route::get('/kunjungan', [VisitController::class, 'record'])->name('student.visit');
    Route::get('/scan', [VisitController::class, 'scan'])->name('student.scan');
    Route::get('/riwayat', [VisitController::class, 'history'])->name('student.history');
    Route::get('/profil', [CatalogController::class, 'profile'])->name('student.profile');

    // JSON endpoints for infinite scroll
    Route::get('/catalog/search', [CatalogController::class, 'search'])->name('student.catalog.search');
    Route::get('/catalog/paginate', [CatalogController::class, 'paginate'])->name('student.catalog.paginate');
});

// -------------------------------------------
// Admin auth
// -------------------------------------------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:web')->group(function () {
        Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminLoginController::class, 'login'])->middleware('throttle:10,1');
    });

    Route::post('/logout', [AdminLoginController::class, 'logout'])
        ->name('logout')
        ->middleware('auth:web');

    // -------------------------------------------
    // Admin protected routes
    // -------------------------------------------
    Route::middleware('auth:web')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // QR Code
        Route::get('/qr', [QrController::class, 'index'])->name('qr');
        Route::post('/qr/regenerate', [QrController::class, 'regenerate'])->name('qr.regenerate');

        // Books
        Route::resource('books', BookController::class);
        Route::post('/books/{book}/images', [BookController::class, 'uploadImages'])->name('books.images.upload');
        Route::delete('/books/{book}/images/{image}', [BookController::class, 'deleteImage'])->name('books.images.delete');
        Route::patch('/books/{book}/images/{image}/sort', [BookController::class, 'sortImage'])->name('books.images.sort');

        // Students
        Route::resource('students', StudentController::class);
        Route::get('/students/template/download', [StudentController::class, 'downloadTemplate'])->name('students.template');
        Route::post('/students/import', [StudentController::class, 'importPreview'])->name('students.import');
        Route::post('/students/import/confirm', [StudentController::class, 'importConfirm'])->name('students.import.confirm');
        Route::patch('/students/bulk/deactivate', [StudentController::class, 'bulkDeactivate'])->name('students.bulk.deactivate');

        // Visits
        Route::get('/visits', [AdminVisitController::class, 'index'])->name('visits.index');
        Route::get('/visits/export', [VisitExportController::class, 'export'])->name('visits.export');
    });
});
