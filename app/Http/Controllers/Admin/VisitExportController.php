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
        $request->validate([
            'from' => ['required', 'date'],
            'to'   => ['required', 'date', 'after_or_equal:from'],
        ]);

        $from = $request->from;
        $to   = $request->to;

        $visits = Visit::with('student')
            ->whereBetween('visit_date', [$from, $to])
            ->orderBy('visit_date')
            ->orderBy('visited_at')
            ->get()
            ->map(fn ($v) => [
                $v->visit_date->format('d/m/Y'),
                $v->visited_at->format('H:i'),
                $v->student->nis ?? '-',
                $v->student->name ?? '-',
                $v->student->class_name ?? '-',
            ]);

        $export = new class($visits) implements FromCollection, WithHeadings {
            public function __construct(private $data) {}
            public function collection() { return $this->data; }
            public function headings(): array {
                return ['Tanggal', 'Jam', 'NIS', 'Nama Siswa', 'Kelas'];
            }
        };

        return Excel::download($export, "rekap_kunjungan_{$from}_{$to}.xlsx");
    }
}
