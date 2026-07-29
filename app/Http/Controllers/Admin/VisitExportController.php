<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;

class VisitExportController extends Controller
{
    public function export(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'major' => ['nullable', 'string', 'max:20'],
            'entry_year' => ['nullable', 'integer', 'min:2000', 'max:'.(now()->year + 1)],
        ]);

        $visits = Visit::with('student')
            ->filter($filters)
            ->orderBy('visit_date')
            ->orderBy('visited_at')
            ->get()
            ->map(fn ($v) => [
                $v->visit_date->format('d/m/Y'),
                $v->visited_at->format('H:i'),
                $v->student->nis ?? '-',
                $v->student->name ?? '-',
                $v->student->class_name ?? '-',
                $v->student->entry_year ?? '-',
                $v->student->major_code ?? '-',
            ]);

        $export = new class($visits) implements FromCollection, WithHeadings {
            public function __construct(private $data) {}
            public function collection() { return $this->data; }
            public function headings(): array {
                return ['Tanggal', 'Jam', 'NIS', 'Nama Siswa', 'Kelas', 'Tahun Masuk', 'Jurusan'];
            }
        };

        $range = ($filters['from'] ?? 'awal').'_'.($filters['to'] ?? 'sekarang');

        return Excel::download($export, "rekap_kunjungan_{$range}.xlsx");
    }
}
