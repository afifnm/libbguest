@extends('layouts.admin')

@section('title', 'Data Kunjungan')

@section('content')
<div class="space-y-5">
    <div class="animate-rise rounded-3xl bg-gradient-to-r from-sky-400 via-blue-500 to-cyan-400 p-5 text-white shadow-lg shadow-sky-400/25 lg:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/20 text-3xl backdrop-blur">📋</span>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-white/75">Monitoring Perpustakaan</p>
                    <h1 class="text-xl font-bold lg:text-2xl" style="font-family: 'Lora', serif">Data Kunjungan</h1>
                    <p class="mt-1 text-sm text-white/85">Pantau aktivitas, tren, dan siswa yang aktif berkunjung.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.visits.export', request()->only(['search', 'from', 'to', 'major', 'entry_year'])) }}"
                   class="flex min-h-[44px] items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-[#0284C7] shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md">
                    📥 Export Excel
                </a>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap gap-2 text-xs font-semibold">
        <a href="{{ route('admin.visits.index', ['from' => now('Asia/Jakarta')->toDateString(), 'to' => now('Asia/Jakarta')->toDateString()]) }}"
           class="rounded-full border border-sky-200 bg-white px-3 py-1.5 text-sky-700 hover:bg-sky-50 dark:border-sky-900 dark:bg-[#0F2538] dark:text-sky-300">Hari Ini</a>
        <a href="{{ route('admin.visits.index', ['from' => now('Asia/Jakarta')->startOfWeek()->toDateString(), 'to' => now('Asia/Jakarta')->toDateString()]) }}"
           class="rounded-full border border-sky-200 bg-white px-3 py-1.5 text-sky-700 hover:bg-sky-50 dark:border-sky-900 dark:bg-[#0F2538] dark:text-sky-300">Minggu Ini</a>
        <a href="{{ route('admin.visits.index', ['from' => now('Asia/Jakarta')->startOfMonth()->toDateString(), 'to' => now('Asia/Jakarta')->toDateString()]) }}"
           class="rounded-full border border-sky-200 bg-white px-3 py-1.5 text-sky-700 hover:bg-sky-50 dark:border-sky-900 dark:bg-[#0F2538] dark:text-sky-300">Bulan Ini</a>
        <a href="{{ route('admin.visits.index') }}"
           class="rounded-full border border-[#D7EAF8] bg-white px-3 py-1.5 text-[#64748B] hover:bg-[#F4F9FF] dark:border-[#1E3A4F] dark:bg-[#0F2538]">Semua Data</a>
    </div>

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach([
            ['label' => 'Total Hasil', 'value' => number_format($stats['total']), 'icon' => '📚', 'tone' => 'bg-sky-100 text-sky-700 dark:bg-sky-900/30 dark:text-sky-300'],
            ['label' => 'Siswa Unik', 'value' => number_format($stats['unique_students']), 'icon' => '🎓', 'tone' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300'],
            ['label' => 'Hari Ini', 'value' => number_format($stats['today']), 'icon' => '🗓️', 'tone' => 'bg-cyan-100 text-cyan-700 dark:bg-cyan-900/30 dark:text-cyan-300'],
            ['label' => 'Rata-rata/Hari', 'value' => number_format($stats['daily_average'], 1), 'icon' => '📈', 'tone' => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300'],
        ] as $card)
        <div class="rounded-2xl border border-[#D7EAF8] bg-white p-4 shadow-sm dark:border-[#1E3A4F] dark:bg-[#0F2538]">
            <div class="mb-3 flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-[#64748B]">{{ $card['label'] }}</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl {{ $card['tone'] }}">{{ $card['icon'] }}</span>
            </div>
            <p class="text-2xl font-bold text-[#1E3A5F] dark:text-[#E6F4FF]">{{ $card['value'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid gap-4 lg:grid-cols-[minmax(0,2fr)_minmax(280px,1fr)]">
        <div class="rounded-2xl border border-[#D7EAF8] bg-white p-4 dark:border-[#1E3A4F] dark:bg-[#0F2538]">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="font-bold text-[#1E3A5F] dark:text-[#E6F4FF]">Tren Kunjungan</h2>
                    <p class="text-xs text-[#64748B]">Maksimal 14 hari aktif terakhir sesuai filter.</p>
                </div>
                <span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700 dark:bg-sky-900/30 dark:text-sky-300">
                    Jam ramai: {{ $peakHour ? str_pad((string) $peakHour->hour, 2, '0', STR_PAD_LEFT).':00' : '—' }}
                </span>
            </div>

            @if($dailyTrend->isNotEmpty())
            <div class="overflow-x-auto pb-1">
                <div class="flex h-40 min-w-[560px] items-end gap-2 border-b border-[#D7EAF8] px-1 dark:border-[#1E3A4F]">
                    @foreach($dailyTrend as $day)
                    @php $barHeight = max(8, (int) round(((int) $day->total / $trendMaximum) * 100)); @endphp
                    <div class="group flex h-full min-w-8 flex-1 flex-col items-center justify-end gap-1" title="{{ $day->visit_date->format('d/m/Y') }}: {{ $day->total }} kunjungan">
                        <span class="text-[10px] font-bold text-[#0284C7] opacity-0 transition-opacity group-hover:opacity-100">{{ $day->total }}</span>
                        <div class="w-full max-w-9 rounded-t-lg bg-gradient-to-t from-[#0284C7] to-[#7DD3FC] transition-all group-hover:from-blue-600" style="height: {{ $barHeight }}%"></div>
                        <span class="pb-1 text-[10px] text-[#64748B]">{{ $day->visit_date->format('d/m') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @else
            <div class="flex h-36 items-center justify-center rounded-xl bg-[#F4F9FF] text-sm text-[#64748B] dark:bg-[#071827]">Belum ada data tren.</div>
            @endif
        </div>

        <div class="rounded-2xl border border-[#D7EAF8] bg-white p-4 dark:border-[#1E3A4F] dark:bg-[#0F2538]">
            <h2 class="font-bold text-[#1E3A5F] dark:text-[#E6F4FF]">Siswa Teraktif</h2>
            <p class="mb-4 text-xs text-[#64748B]">Berdasarkan filter yang sedang digunakan.</p>
            <div class="space-y-3">
                @forelse($topStudents as $topVisit)
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-xs font-bold text-sky-700 dark:bg-sky-900/30 dark:text-sky-300">{{ $loop->iteration }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-[#1E3A5F] dark:text-[#E6F4FF]">{{ $topVisit->student?->name ?? 'Siswa terhapus' }}</p>
                        <p class="truncate text-xs text-[#64748B]">{{ $topVisit->student?->nis ?? '—' }} · {{ $topVisit->student?->class_name ?? '—' }}</p>
                    </div>
                    <span class="text-sm font-bold text-[#0284C7]">{{ $topVisit->total }}x</span>
                </div>
                @empty
                <p class="rounded-xl bg-[#F4F9FF] px-3 py-8 text-center text-sm text-[#64748B] dark:bg-[#071827]">Belum ada siswa teraktif.</p>
                @endforelse
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.visits.index') }}" class="rounded-2xl border border-[#D7EAF8] bg-white p-4 shadow-sm dark:border-[#1E3A4F] dark:bg-[#0F2538]">
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-6">
            <div class="sm:col-span-2 xl:col-span-2">
                <label for="search" class="mb-1 block text-xs font-semibold text-[#64748B]">Nama atau NIS</label>
                <input id="search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari siswa..." class="input-field !py-2.5 text-sm">
            </div>
            <div>
                <label for="from" class="mb-1 block text-xs font-semibold text-[#64748B]">Dari Tanggal</label>
                <input id="from" name="from" type="date" value="{{ $filters['from'] ?? '' }}" class="input-field !py-2.5 text-sm">
            </div>
            <div>
                <label for="to" class="mb-1 block text-xs font-semibold text-[#64748B]">Sampai Tanggal</label>
                <input id="to" name="to" type="date" value="{{ $filters['to'] ?? '' }}" class="input-field !py-2.5 text-sm">
            </div>
            <div>
                <label for="major" class="mb-1 block text-xs font-semibold text-[#64748B]">Jurusan/Rombel</label>
                <select id="major" name="major" class="input-field !py-2.5 text-sm">
                    <option value="">Semua</option>
                    @foreach($majors as $major)
                    <option value="{{ $major }}" @selected(($filters['major'] ?? '') === $major)>{{ $major }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="entry_year" class="mb-1 block text-xs font-semibold text-[#64748B]">Angkatan</label>
                <select id="entry_year" name="entry_year" class="input-field !py-2.5 text-sm">
                    <option value="">Semua</option>
                    @foreach($entryYears as $year)
                    <option value="{{ $year }}" @selected((string) ($filters['entry_year'] ?? '') === (string) $year)>{{ $year }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
            <div class="w-32">
                <label for="per_page" class="mb-1 block text-xs font-semibold text-[#64748B]">Baris</label>
                <select id="per_page" name="per_page" class="input-field !py-2 text-sm">
                    @foreach([25, 50, 100] as $size)
                    <option value="{{ $size }}" @selected((int) ($filters['per_page'] ?? 25) === $size)>{{ $size }} data</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                @if(request()->hasAny(['search', 'from', 'to', 'major', 'entry_year', 'per_page']))
                <a href="{{ route('admin.visits.index') }}" class="flex min-h-[44px] items-center rounded-xl bg-[#F4F9FF] px-4 text-sm font-semibold text-[#64748B] hover:bg-[#D7EAF8] dark:bg-[#071827] dark:hover:bg-[#1E3A4F]">Reset</a>
                @endif
                <button type="submit" class="btn-primary">Terapkan Filter</button>
            </div>
        </div>

        @if($errors->any())
        <p class="mt-3 text-sm text-red-500">{{ $errors->first() }}</p>
        @endif
    </form>

    <div class="overflow-hidden rounded-2xl border border-[#D7EAF8] bg-white shadow-sm dark:border-[#1E3A4F] dark:bg-[#0F2538]">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#D7EAF8] px-4 py-3 dark:border-[#1E3A4F]">
            <div>
                <h2 class="font-bold text-[#1E3A5F] dark:text-[#E6F4FF]">Daftar Kunjungan</h2>
                <p class="text-xs text-[#64748B]">
                    @if($visits->total())
                    Menampilkan {{ number_format($visits->firstItem()) }}–{{ number_format($visits->lastItem()) }} dari {{ number_format($visits->total()) }} data
                    @else
                    Tidak ada data yang sesuai
                    @endif
                </p>
            </div>
            <span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700 dark:bg-sky-900/30 dark:text-sky-300">Terbaru lebih dulu</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[860px] text-sm">
                <thead class="bg-gradient-to-r from-[#F4F9FF] to-sky-50/70 dark:from-[#071827] dark:to-[#071827]">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">No</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Siswa</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Kelas</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Jam</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-[#64748B]">Bulan Ini</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D7EAF8] dark:divide-[#1E3A4F]">
                    @forelse($visits as $visit)
                    <tr class="group transition-colors hover:bg-sky-50/60 dark:hover:bg-[#071827]">
                        <td class="px-4 py-3 text-[#64748B]">{{ $visits->firstItem() + $loop->index }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-sky-400 to-blue-500 text-sm font-bold text-white shadow-sm">
                                    {{ mb_strtoupper(mb_substr($visit->student?->name ?? '?', 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="max-w-[240px] truncate font-semibold text-[#1E3A5F] dark:text-[#E6F4FF]">{{ $visit->student?->name ?? 'Siswa terhapus' }}</p>
                                    <p class="text-xs text-[#64748B]">NIS {{ $visit->student?->nis ?? '—' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">{{ $visit->student?->class_name ?? '—' }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-[#1E3A5F] dark:text-[#E6F4FF]">{{ $visit->visit_date->translatedFormat('d M Y') }}</p>
                            <p class="text-xs text-[#64748B]">{{ $visit->visit_date->isoFormat('dddd') }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-mono font-bold text-[#0284C7]">{{ $visit->visited_at->format('H:i') }}</span>
                            <span class="text-xs text-[#64748B]"> WIB</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex min-w-10 justify-center rounded-full bg-cyan-50 px-2.5 py-1 text-xs font-bold text-cyan-700 dark:bg-cyan-900/30 dark:text-cyan-300">{{ $visit->student?->monthly_visits_count ?? 0 }}x</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-14 text-center">
                            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-50 text-3xl dark:bg-sky-900/20">📭</div>
                            <p class="font-semibold text-[#1E3A5F] dark:text-[#E6F4FF]">Belum ada data kunjungan</p>
                            <p class="mt-1 text-sm text-[#64748B]">Coba ubah filter atau tunggu siswa melakukan scan QR.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($visits->hasPages())
        <div class="border-t border-[#D7EAF8] px-4 py-3 dark:border-[#1E3A4F]">{{ $visits->links() }}</div>
        @endif
    </div>
</div>
@endsection
