@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div class="max-w-lg mx-auto px-4 pt-5">
    <h1 class="text-lg font-bold text-[#1E3A5F] dark:text-[#E6F4FF] mb-4" style="font-family: 'Lora', serif">Profil</h1>

    <div class="bg-white dark:bg-[#0F2538] rounded-2xl border border-[#D7EAF8] dark:border-[#1E3A4F] p-5 mb-4">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-14 h-14 rounded-full bg-[#0284C7]/10 flex items-center justify-center text-2xl">👤</div>
            <div>
                <div class="font-semibold text-[#1E3A5F] dark:text-[#E6F4FF]">{{ $student->name }}</div>
                <div class="text-sm text-[#64748B]">NIS: {{ $student->nis }}</div>
                <div class="text-sm text-[#0284C7] dark:text-[#7DD3FC] font-medium">{{ $student->class_name }}</div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 pt-3 border-t border-[#D7EAF8] dark:border-[#1E3A4F]">
            <div class="text-center">
                <div class="text-xl font-bold text-[#0284C7] dark:text-[#7DD3FC]">{{ $thisMonthVisits }}</div>
                <div class="text-xs text-[#64748B]">Kunjungan Bulan Ini</div>
            </div>
            <div class="text-center">
                <div class="text-xl font-bold text-[#0284C7] dark:text-[#7DD3FC]">{{ $totalVisits }}</div>
                <div class="text-xs text-[#64748B]">Total Kunjungan</div>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
            class="w-full border border-red-200 dark:border-red-800 text-red-500 dark:text-red-400 py-3 rounded-xl text-sm font-medium hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors min-h-[48px]">
            Keluar
        </button>
    </form>
</div>
@endsection
