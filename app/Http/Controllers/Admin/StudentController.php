<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ImportStudentsJob;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    private const IMPORT_HEADERS = ['nis', 'nama', 'tahun_masuk', 'jurusan_kode'];

    public function index(Request $request): View
    {
        $students = Student::when($request->search, fn ($q, $s) =>
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('nis', 'like', "%{$s}%")
            )
            ->when($request->status, fn ($q, $s) =>
                $q->where('is_active', $s === 'active')
            )
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    public function create(): View
    {
        return view('admin.students.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nis'        => ['required', 'string', 'max:20', 'unique:students', 'regex:/^\d+$/'],
            'name'       => ['required', 'string', 'max:100'],
            'entry_year' => ['required', 'integer', 'min:2000', 'max:' . (now()->year + 1)],
            'major_code' => ['nullable', 'string', 'max:20'],
            'is_active'  => ['boolean'],
        ]);

        Student::create([
            'nis'        => $data['nis'],
            'name'       => $data['name'],
            'entry_year' => $data['entry_year'],
            'major_code' => $data['major_code'] ?? '',
            'is_active'  => $data['is_active'] ?? true,
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit(Student $student): View
    {
        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $data = $request->validate([
            'nis'        => ['required', 'string', 'max:20', 'unique:students,nis,' . $student->id, 'regex:/^\d+$/'],
            'name'       => ['required', 'string', 'max:100'],
            'entry_year' => ['required', 'integer', 'min:2000', 'max:' . (now()->year + 1)],
            'major_code' => ['nullable', 'string', 'max:20'],
            'is_active'  => ['boolean'],
        ]);

        $student->update([
            'nis'        => $data['nis'],
            'name'       => $data['name'],
            'entry_year' => $data['entry_year'],
            'major_code' => $data['major_code'] ?? '',
            'is_active'  => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil dihapus.');
    }

    public function downloadTemplate(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $headers = self::IMPORT_HEADERS;
        $path    = storage_path('app/student_import_template.xlsx');

        // Create a simple template using PHP array export
        $data    = [['100001', 'Nama Lengkap Siswa', '2025', 'RC']];

        $writer = \Maatwebsite\Excel\Facades\Excel::raw(
            new class($headers, $data) implements \Maatwebsite\Excel\Concerns\FromArray {
                public function __construct(
                    private array $headers,
                    private array $rows
                ) {}
                public function array(): array
                {
                    return [$this->headers, ...$this->rows];
                }
            },
            \Maatwebsite\Excel\Excel::XLSX
        );

        return response()->streamDownload(
            fn () => print($writer),
            'template_import_siswa.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    public function importPreview(Request $request): View|RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx', 'max:5120'],
            'mode' => ['required', 'in:skip,update'],
        ]);

        $path = $request->file('file')->store('imports', 'local');
        $rows = Excel::toArray(null, Storage::path($path))[0] ?? [];

        $header = array_map(
            fn ($value) => strtolower(trim((string) $value)),
            array_shift($rows) ?? []
        );

        if ($header !== self::IMPORT_HEADERS) {
            Storage::delete($path);

            return redirect()->route('admin.students.index')
                ->withErrors([
                    'file' => 'Urutan kolom wajib: nis, nama, tahun_masuk, jurusan_kode.',
                ]);
        }

        $colMap  = array_flip($header);
        $preview = [];
        $errors  = [];

        foreach (array_slice($rows, 0, 10) as $i => $row) {
            $nis       = trim((string) ($row[$colMap['nis'] ?? -1] ?? ''));
            $name      = trim((string) ($row[$colMap['nama'] ?? -1] ?? ''));
            $entryYear = (int) ($row[$colMap['tahun_masuk'] ?? -1] ?? 0);
            $major     = trim((string) ($row[$colMap['jurusan_kode'] ?? -1] ?? ''));

            $rowErrors = [];
            if (! preg_match('/^\d+$/', $nis)) $rowErrors[] = 'NIS tidak valid';
            if (empty($name)) $rowErrors[] = 'Nama kosong';
            if ($entryYear < 2000) $rowErrors[] = 'Tahun masuk tidak valid';

            $preview[] = compact('nis', 'name', 'entryYear', 'major', 'rowErrors');
        }

        return view('admin.students.import-preview', [
            'path'       => $path,
            'mode'       => $request->mode,
            'preview'    => $preview,
            'totalRows'  => count($rows),
        ]);
    }

    public function importConfirm(Request $request): RedirectResponse
    {
        $request->validate([
            'path' => ['required', 'string'],
            'mode' => ['required', 'in:skip,update'],
        ]);

        $jobKey = 'import_' . Str::random(16);

        ImportStudentsJob::dispatch($request->path, $request->mode, $jobKey)
            ->onQueue('default');

        return redirect()->route('admin.students.index')
            ->with('success', 'Import sedang diproses. Refresh halaman ini untuk melihat hasilnya.')
            ->with('job_key', $jobKey);
    }

    public function bulkDeactivate(Request $request): RedirectResponse
    {
        $request->validate([
            'entry_year' => ['required', 'integer'],
        ]);

        Student::where('entry_year', $request->entry_year)
            ->update(['is_active' => false]);

        return redirect()->route('admin.students.index')
            ->with('success', "Semua siswa angkatan {$request->entry_year} berhasil dinonaktifkan.");
    }
}
