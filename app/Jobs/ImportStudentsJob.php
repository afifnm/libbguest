<?php

namespace App\Jobs;

use App\Models\Student;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ImportStudentsJob implements ShouldQueue
{
    use Queueable;

    public int $timeout = 300;

    public function __construct(
        private readonly string $filePath,
        private readonly string $mode,
        private readonly string $jobKey,
    ) {}

    public function handle(): void
    {
        $rows    = Excel::toArray(null, Storage::path($this->filePath))[0] ?? [];
        $header  = array_map('trim', array_shift($rows) ?? []);

        $colMap  = array_flip($header);
        $success = 0;
        $errors  = [];
        $chunk   = [];

        foreach ($rows as $i => $row) {
            $rowNum = $i + 2;

            $nis        = trim((string) ($row[$colMap['nis'] ?? -1] ?? ''));
            $name       = trim((string) ($row[$colMap['nama'] ?? -1] ?? ''));
            $entryYear  = (int) ($row[$colMap['tahun_masuk'] ?? -1] ?? 0);
            $majorCode  = trim((string) ($row[$colMap['jurusan_kode'] ?? -1] ?? ''));

            if (! preg_match('/^\d+$/', $nis)) {
                $errors[] = "Baris {$rowNum}: NIS tidak valid ({$nis})";
                continue;
            }
            if (empty($name)) {
                $errors[] = "Baris {$rowNum}: Nama kosong";
                continue;
            }
            if ($entryYear < 2000 || $entryYear > now()->year + 1) {
                $errors[] = "Baris {$rowNum}: Tahun masuk tidak valid ({$entryYear})";
                continue;
            }

            $chunk[] = compact('nis', 'name', 'entryYear', 'majorCode');

            if (count($chunk) >= 200) {
                $this->persistChunk($chunk, $errors, $success);
                $chunk = [];
            }
        }

        if (! empty($chunk)) {
            $this->persistChunk($chunk, $errors, $success);
        }

        Storage::delete($this->filePath);

        Cache::put($this->jobKey, [
            'done'    => true,
            'success' => $success,
            'errors'  => $errors,
        ], 3600);
    }

    private function persistChunk(array $chunk, array &$errors, int &$success): void
    {
        foreach ($chunk as $row) {
            try {
                if ($this->mode === 'update') {
                    Student::updateOrCreate(
                        ['nis' => $row['nis']],
                        ['name' => $row['name'], 'entry_year' => $row['entryYear'], 'major_code' => $row['majorCode'], 'is_active' => true]
                    );
                } else {
                    $exists = Student::where('nis', $row['nis'])->exists();
                    if ($exists) {
                        $errors[] = "NIS {$row['nis']} sudah ada (dilewati)";
                        continue;
                    }
                    Student::create([
                        'nis'        => $row['nis'],
                        'name'       => $row['name'],
                        'entry_year' => $row['entryYear'],
                        'major_code' => $row['majorCode'],
                        'is_active'  => true,
                    ]);
                }
                $success++;
            } catch (\Throwable $e) {
                $errors[] = "NIS {$row['nis']}: {$e->getMessage()}";
            }
        }
    }
}
