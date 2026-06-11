@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div class="max-w-lg mx-auto px-4 pt-5">
    <h1 class="text-lg font-bold text-[#3F3A34] dark:text-[#E7E0D6] mb-4" style="font-family: 'Lora', serif">Profil</h1>

    <div class="bg-white dark:bg-[#292524] rounded-2xl border border-[#E8DFD0] dark:border-[#3A3530] p-5 mb-4">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-14 h-14 rounded-full bg-[#8B5E3C]/10 flex items-center justify-center text-2xl">👤</div>
            <div>
                <div class="font-semibold text-[#3F3A34] dark:text-[#E7E0D6]">{{ $student->name }}</div>
                <div class="text-sm text-[#9C8F85]">NIS: {{ $student->nis }}</div>
                <div class="text-sm text-[#8B5E3C] dark:text-[#C8A27A] font-medium">{{ $student->class_name }}</div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 pt-3 border-t border-[#E8DFD0] dark:border-[#3A3530]">
            <div class="text-center">
                <div class="text-xl font-bold text-[#8B5E3C] dark:text-[#C8A27A]">{{ $thisMonthVisits }}</div>
                <div class="text-xs text-[#9C8F85]">Kunjungan Bulan Ini</div>
            </div>
            <div class="text-center">
                <div class="text-xl font-bold text-[#8B5E3C] dark:text-[#C8A27A]">{{ $totalVisits }}</div>
                <div class="text-xs text-[#9C8F85]">Total Kunjungan</div>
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
