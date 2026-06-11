@extends('layouts.app')

@section('title', 'Riwayat Kunjungan')

@section('content')
<div class="max-w-lg mx-auto px-4 pt-5">
    <h1 class="text-lg font-bold text-[#3F3A34] dark:text-[#E7E0D6] mb-1" style="font-family: 'Lora', serif">Riwayat Kunjungan</h1>
    <p class="text-sm text-[#9C8F85] mb-4">{{ $student->name }} · {{ $student->class_name }}</p>

    <div class="bg-white dark:bg-[#292524] rounded-2xl border border-[#E8DFD0] dark:border-[#3A3530] p-4 mb-4">
        <div class="text-2xl font-bold text-[#8B5E3C] dark:text-[#C8A27A]">{{ $thisMonthCount }}x</div>
        <div class="text-sm text-[#9C8F85]">Kunjungan bulan ini</div>
    </div>

    <div class="space-y-2">
        @forelse($visits as $visit)
        <div class="bg-white dark:bg-[#292524] rounded-xl border border-[#E8DFD0] dark:border-[#3A3530] px-4 py-3 flex items-center justify-between">
            <div>
                <div class="text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6]">
                    {{ $visit->visit_date->isoFormat('dddd, D MMMM Y') }}
                </div>
                <div class="text-xs text-[#9C8F85]">{{ $visit->visited_at->format('H:i') }} WIB</div>
            </div>
            <div class="text-[#5B7553] text-lg">✓</div>
        </div>
        @empty
        <div class="text-center py-10 text-[#9C8F85]">
            <div class="text-4xl mb-2">📅</div>
            <p class="text-sm">Belum ada riwayat kunjungan.</p>
        </div>
        @endforelse
    </div>

    {{ $visits->links() }}
</div>
@endsection
