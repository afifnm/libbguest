@extends('layouts.app')

@section('title', 'Riwayat Kunjungan')

@section('content')
<div class="max-w-lg mx-auto px-4 pt-5">
    <h1 class="text-lg font-bold text-[#1E3A5F] dark:text-[#E6F4FF] mb-1" style="font-family: 'Lora', serif">Riwayat Kunjungan</h1>
    <p class="text-sm text-[#64748B] mb-4">{{ $student->name }} · {{ $student->class_name }}</p>

    <div class="bg-white dark:bg-[#0F2538] rounded-2xl border border-[#D7EAF8] dark:border-[#1E3A4F] p-4 mb-4">
        <div class="text-2xl font-bold text-[#0284C7] dark:text-[#7DD3FC]">{{ $thisMonthCount }}x</div>
        <div class="text-sm text-[#64748B]">Kunjungan bulan ini</div>
    </div>

    <div class="space-y-2">
        @forelse($visits as $visit)
        <div class="bg-white dark:bg-[#0F2538] rounded-xl border border-[#D7EAF8] dark:border-[#1E3A4F] px-4 py-3 flex items-center justify-between">
            <div>
                <div class="text-sm font-medium text-[#1E3A5F] dark:text-[#E6F4FF]">
                    {{ $visit->visit_date->isoFormat('dddd, D MMMM Y') }}
                </div>
                <div class="text-xs text-[#64748B]">{{ $visit->visited_at->format('H:i') }} WIB</div>
            </div>
            <div class="text-[#0EA5E9] text-lg">✓</div>
        </div>
        @empty
        <div class="text-center py-10 text-[#64748B]">
            <div class="text-4xl mb-2">📅</div>
            <p class="text-sm">Belum ada riwayat kunjungan.</p>
        </div>
        @endforelse
    </div>

    {{ $visits->links() }}
</div>
@endsection
