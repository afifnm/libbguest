@extends('layouts.admin')

@section('title', 'Dashboard')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold font-serif text-[#8B5E3C] dark:text-[#C8A27A]" style="font-family: 'Lora', serif">Dashboard</h1>
        <span class="text-sm text-[#9C8F85]">{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([
            ['label' => 'Hari Ini', 'value' => $stats['today'], 'color' => 'bg-[#8B5E3C]'],
            ['label' => 'Kemarin', 'value' => $stats['yesterday'], 'color' => 'bg-[#5B7553]'],
            ['label' => 'Minggu Ini', 'value' => $stats['this_week'], 'color' => 'bg-[#7B6B5C]'],
            ['label' => 'Bulan Ini', 'value' => $stats['this_month'], 'color' => 'bg-[#4A6741]'],
        ] as $card)
        <div class="bg-white dark:bg-[#292524] rounded-2xl border border-[#E8DFD0] dark:border-[#3A3530] p-4">
            <div class="text-2xl font-bold text-[#3F3A34] dark:text-[#E7E0D6]">{{ number_format($card['value']) }}</div>
            <div class="text-sm text-[#9C8F85] mt-1">{{ $card['label'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- Charts Row --}}
    <div class="grid lg:grid-cols-2 gap-4">
        {{-- 7 Days Chart --}}
        <div class="bg-white dark:bg-[#292524] rounded-2xl border border-[#E8DFD0] dark:border-[#3A3530] p-4">
            <h3 class="font-semibold text-sm text-[#3F3A34] dark:text-[#E7E0D6] mb-3">Traffic 7 Hari Terakhir</h3>
            <canvas id="chart7days" height="200"></canvas>
        </div>

        {{-- 6 Months Chart --}}
        <div class="bg-white dark:bg-[#292524] rounded-2xl border border-[#E8DFD0] dark:border-[#3A3530] p-4">
            <h3 class="font-semibold text-sm text-[#3F3A34] dark:text-[#E7E0D6] mb-3">Traffic 6 Bulan Terakhir</h3>
            <canvas id="chart6months" height="200"></canvas>
        </div>
    </div>

    {{-- Jam Ramai --}}
    <div class="bg-white dark:bg-[#292524] rounded-2xl border border-[#E8DFD0] dark:border-[#3A3530] p-4">
        <h3 class="font-semibold text-sm text-[#3F3A34] dark:text-[#E7E0D6] mb-3">Jam Ramai (Bulan Ini)</h3>
        <canvas id="chartHourly" height="120"></canvas>
    </div>

    {{-- Top Students --}}
    <div class="bg-white dark:bg-[#292524] rounded-2xl border border-[#E8DFD0] dark:border-[#3A3530] p-4">
        <h3 class="font-semibold text-sm text-[#3F3A34] dark:text-[#E7E0D6] mb-3">Top 10 Siswa Teraktif (3 Bulan)</h3>
        <div class="space-y-2">
            @forelse($topStudents as $i => $ts)
            <div class="flex items-center gap-3">
                <span class="text-sm font-bold text-[#9C8F85] w-5">{{ $i + 1 }}</span>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6] truncate">
                        {{ $ts->student->name ?? '-' }}
                    </div>
                    <div class="text-xs text-[#9C8F85]">{{ $ts->student->class_name ?? '-' }}</div>
                </div>
                <span class="text-sm font-bold text-[#8B5E3C] dark:text-[#C8A27A]">{{ $ts->total }}x</span>
            </div>
            @empty
            <p class="text-sm text-[#9C8F85]">Belum ada data kunjungan.</p>
            @endforelse
        </div>
    </div>

    {{-- Today Visits --}}
    <div class="bg-white dark:bg-[#292524] rounded-2xl border border-[#E8DFD0] dark:border-[#3A3530] p-4"
         x-data="{ refresh() { window.location.reload(); } }"
         x-init="setInterval(() => refresh(), 60000)">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold text-sm text-[#3F3A34] dark:text-[#E7E0D6]">Kunjungan Hari Ini ({{ $todayVisits->count() }})</h3>
            <span class="text-xs text-[#9C8F85]">Auto refresh tiap 60 detik</span>
        </div>

        {{-- Export Form --}}
        <form action="{{ route('admin.visits.export') }}" method="GET" class="flex flex-wrap gap-2 mb-4 p-3 bg-[#FAF6EF] dark:bg-[#1C1917] rounded-xl">
            <input type="date" name="from" class="border border-[#E8DFD0] dark:border-[#3A3530] rounded-lg px-3 py-1.5 text-sm bg-white dark:bg-[#292524] text-[#3F3A34] dark:text-[#E7E0D6]" required>
            <input type="date" name="to" class="border border-[#E8DFD0] dark:border-[#3A3530] rounded-lg px-3 py-1.5 text-sm bg-white dark:bg-[#292524] text-[#3F3A34] dark:text-[#E7E0D6]" required>
            <button type="submit" class="bg-[#5B7553] text-white text-sm font-medium px-4 py-1.5 rounded-lg hover:bg-[#4E6647] transition-colors">
                Export Excel
            </button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-[#E8DFD0] dark:border-[#3A3530] text-left">
                        <th class="pb-2 text-xs text-[#9C8F85] font-medium">Jam</th>
                        <th class="pb-2 text-xs text-[#9C8F85] font-medium">Nama</th>
                        <th class="pb-2 text-xs text-[#9C8F85] font-medium">Kelas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8DFD0] dark:divide-[#3A3530]">
                    @forelse($todayVisits as $visit)
                    <tr>
                        <td class="py-2 text-[#9C8F85]">{{ $visit->visited_at->format('H:i') }}</td>
                        <td class="py-2 font-medium text-[#3F3A34] dark:text-[#E7E0D6]">{{ $visit->student->name }}</td>
                        <td class="py-2 text-[#9C8F85]">{{ $visit->student->class_name }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="py-4 text-center text-[#9C8F85]">Belum ada kunjungan hari ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const chartColors = {
    primary: '#8B5E3C',
    accent: '#5B7553',
    grid: document.documentElement.classList.contains('dark') ? '#3A3530' : '#E8DFD0',
};

// 7 Days
new Chart(document.getElementById('chart7days'), {
    type: 'bar',
    data: {
        labels: {!! $last7Days->pluck('visit_date')->map(fn($d) => "'" . \Carbon\Carbon::parse($d)->format('d/m') . "'")->join(',') !!},
        datasets: [{ data: [{{ $last7Days->pluck('total')->join(',') }}], backgroundColor: '#8B5E3C', borderRadius: 6 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});

// 6 Months
new Chart(document.getElementById('chart6months'), {
    type: 'line',
    data: {
        labels: [{{ $last6Months->pluck('month')->map(fn($m) => "'" . $m . "'")->join(',') }}],
        datasets: [{ data: [{{ $last6Months->pluck('total')->join(',') }}], borderColor: '#5B7553', backgroundColor: '#5B755322', tension: 0.3, fill: true }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});

// Hourly
const hourlyData = @json($hourlyStats);
const hours = Array.from({length: 10}, (_, i) => i + 7);
new Chart(document.getElementById('chartHourly'), {
    type: 'bar',
    data: {
        labels: hours.map(h => h + ':00'),
        datasets: [{ data: hours.map(h => hourlyData[h]?.total ?? 0), backgroundColor: '#C8A27A', borderRadius: 4 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});
</script>
@endpush
