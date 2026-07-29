@extends('layouts.admin')

@section('title', 'Dashboard')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold font-serif text-[#0284C7] dark:text-[#7DD3FC]" style="font-family: 'Lora', serif">Dashboard</h1>
        <span class="text-sm text-[#64748B]">{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([
            ['label' => 'Hari Ini', 'value' => $stats['today'], 'color' => 'bg-[#0284C7]'],
            ['label' => 'Kemarin', 'value' => $stats['yesterday'], 'color' => 'bg-[#0EA5E9]'],
            ['label' => 'Minggu Ini', 'value' => $stats['this_week'], 'color' => 'bg-[#7B6B5C]'],
            ['label' => 'Bulan Ini', 'value' => $stats['this_month'], 'color' => 'bg-[#4A6741]'],
        ] as $card)
        <div class="bg-white dark:bg-[#0F2538] rounded-2xl border border-[#D7EAF8] dark:border-[#1E3A4F] p-4">
            <div class="text-2xl font-bold text-[#1E3A5F] dark:text-[#E6F4FF]">{{ number_format($card['value']) }}</div>
            <div class="text-sm text-[#64748B] mt-1">{{ $card['label'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- Charts Row --}}
    <div class="grid lg:grid-cols-2 gap-4">
        {{-- 7 Days Chart --}}
        <div class="bg-white dark:bg-[#0F2538] rounded-2xl border border-[#D7EAF8] dark:border-[#1E3A4F] p-4">
            <h3 class="font-semibold text-sm text-[#1E3A5F] dark:text-[#E6F4FF] mb-3">Traffic 7 Hari Terakhir</h3>
            <canvas id="chart7days" height="200"></canvas>
        </div>

        {{-- 6 Months Chart --}}
        <div class="bg-white dark:bg-[#0F2538] rounded-2xl border border-[#D7EAF8] dark:border-[#1E3A4F] p-4">
            <h3 class="font-semibold text-sm text-[#1E3A5F] dark:text-[#E6F4FF] mb-3">Traffic 6 Bulan Terakhir</h3>
            <canvas id="chart6months" height="200"></canvas>
        </div>
    </div>

    {{-- Jam Ramai --}}
    <div class="bg-white dark:bg-[#0F2538] rounded-2xl border border-[#D7EAF8] dark:border-[#1E3A4F] p-4">
        <h3 class="font-semibold text-sm text-[#1E3A5F] dark:text-[#E6F4FF] mb-3">Jam Ramai (Bulan Ini)</h3>
        <canvas id="chartHourly" height="120"></canvas>
    </div>

    {{-- Top Students --}}
    <div class="bg-white dark:bg-[#0F2538] rounded-2xl border border-[#D7EAF8] dark:border-[#1E3A4F] p-4">
        <h3 class="font-semibold text-sm text-[#1E3A5F] dark:text-[#E6F4FF] mb-3">Top 10 Siswa Teraktif (3 Bulan)</h3>
        <div class="space-y-2">
            @forelse($topStudents as $ts)
            <div class="flex items-center gap-3">
                <span class="text-sm font-bold text-[#64748B] w-5">{{ $loop->iteration }}</span>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-[#1E3A5F] dark:text-[#E6F4FF] truncate">
                        {{ $ts['name'] }}
                    </div>
                    <div class="text-xs text-[#64748B]">{{ $ts['class_name'] }}</div>
                </div>
                <span class="text-sm font-bold text-[#0284C7] dark:text-[#7DD3FC]">{{ $ts['total'] }}x</span>
            </div>
            @empty
            <p class="text-sm text-[#64748B]">Belum ada data kunjungan.</p>
            @endforelse
        </div>
    </div>

    {{-- Today Visits --}}
    <div class="bg-white dark:bg-[#0F2538] rounded-2xl border border-[#D7EAF8] dark:border-[#1E3A4F] p-4"
         x-data="{ refresh() { window.location.reload(); } }"
         x-init="setInterval(() => refresh(), 60000)">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold text-sm text-[#1E3A5F] dark:text-[#E6F4FF]">Kunjungan Hari Ini ({{ $todayVisits->count() }})</h3>
            <span class="text-xs text-[#64748B]">Auto refresh tiap 60 detik</span>
        </div>

        {{-- Export Form --}}
        <form action="{{ route('admin.visits.export') }}" method="GET" class="flex flex-wrap gap-2 mb-4 p-3 bg-[#F4F9FF] dark:bg-[#071827] rounded-xl">
            <input type="date" name="from" class="border border-[#D7EAF8] dark:border-[#1E3A4F] rounded-lg px-3 py-1.5 text-sm bg-white dark:bg-[#0F2538] text-[#1E3A5F] dark:text-[#E6F4FF]" required>
            <input type="date" name="to" class="border border-[#D7EAF8] dark:border-[#1E3A4F] rounded-lg px-3 py-1.5 text-sm bg-white dark:bg-[#0F2538] text-[#1E3A5F] dark:text-[#E6F4FF]" required>
            <button type="submit" class="bg-[#0EA5E9] text-white text-sm font-medium px-4 py-1.5 rounded-lg hover:bg-[#0284C7] transition-colors">
                Export Excel
            </button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-[#D7EAF8] dark:border-[#1E3A4F] text-left">
                        <th class="pb-2 text-xs text-[#64748B] font-medium">Jam</th>
                        <th class="pb-2 text-xs text-[#64748B] font-medium">Nama</th>
                        <th class="pb-2 text-xs text-[#64748B] font-medium">Kelas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D7EAF8] dark:divide-[#1E3A4F]">
                    @forelse($todayVisits as $visit)
                    <tr>
                        <td class="py-2 text-[#64748B]">{{ $visit->visited_at->format('H:i') }}</td>
                        <td class="py-2 font-medium text-[#1E3A5F] dark:text-[#E6F4FF]">{{ $visit->student->name }}</td>
                        <td class="py-2 text-[#64748B]">{{ $visit->student->class_name }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="py-4 text-center text-[#64748B]">Belum ada kunjungan hari ini.</td></tr>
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
    primary: '#0284C7',
    accent: '#0EA5E9',
    grid: document.documentElement.classList.contains('dark') ? '#1E3A4F' : '#D7EAF8',
};

// 7 Days
new Chart(document.getElementById('chart7days'), {
    type: 'bar',
    data: {
        labels: @json($last7Days['labels']),
        datasets: [{ data: @json($last7Days['totals']), backgroundColor: '#0284C7', borderRadius: 6 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});

// 6 Months
new Chart(document.getElementById('chart6months'), {
    type: 'line',
    data: {
        labels: @json($last6Months['labels']),
        datasets: [{ data: @json($last6Months['totals']), borderColor: '#0EA5E9', backgroundColor: '#0EA5E922', tension: 0.3, fill: true }]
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
        datasets: [{ data: hours.map(h => hourlyData[h] ?? 0), backgroundColor: '#7DD3FC', borderRadius: 4 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});
</script>
@endpush
