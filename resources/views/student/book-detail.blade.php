@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="max-w-lg mx-auto" x-data="{ synopsisExpanded: false }">

    {{-- Sticky back header --}}
    <header class="sticky top-0 z-30 bg-[#F4F9FF]/90 dark:bg-[#071827]/90 backdrop-blur-sm px-4 py-3 flex items-center gap-3">
        <a href="{{ route('student.catalog') }}"
           class="w-10 h-10 rounded-xl bg-white dark:bg-[#0F2538] border border-[#D7EAF8] dark:border-[#1E3A4F] flex items-center justify-center shrink-0 shadow-sm">
            ←
        </a>
        <span class="text-sm font-medium text-[#1E3A5F] dark:text-[#E6F4FF] truncate">{{ $book->title }}</span>
    </header>

    {{-- Cover Carousel --}}
    @if($book->images->count())
    <div class="relative" x-data="{ current: 0 }">
        <div class="overflow-hidden">
            <div class="flex transition-transform duration-300 ease-out" :style="`transform: translateX(-${current * 100}%)`">
                @foreach($book->images as $image)
                <div class="w-full shrink-0 bg-[#D7EAF8] dark:bg-[#1E3A4F]">
                    <img src="{{ asset('storage/' . $image->path) }}"
                         alt="{{ $book->title }}"
                         class="w-full max-h-80 object-contain"
                         loading="lazy">
                </div>
                @endforeach
            </div>
        </div>

        {{-- Dots --}}
        @if($book->images->count() > 1)
        <div class="flex justify-center gap-1.5 py-3">
            @foreach($book->images as $i => $image)
            <button @click="current = {{ $i }}"
                    :class="current === {{ $i }} ? 'bg-[#0284C7] w-4' : 'bg-[#D7EAF8] dark:bg-[#1E3A4F] w-1.5'"
                    class="h-1.5 rounded-full transition-all duration-200">
            </button>
            @endforeach
        </div>

        {{-- Swipe --}}
        <div class="absolute inset-y-0 left-0 w-1/4" @click="current = Math.max(0, current - 1)"></div>
        <div class="absolute inset-y-0 right-0 w-1/4" @click="current = Math.min({{ $book->images->count() - 1 }}, current + 1)"></div>
        @endif
    </div>
    @else
    <div class="w-full h-60 bg-[#D7EAF8] dark:bg-[#1E3A4F] flex items-center justify-center text-6xl">📚</div>
    @endif

    {{-- Book Info --}}
    <div class="px-4 py-5 space-y-4">
        <div>
            <h1 class="text-xl font-bold text-[#1E3A5F] dark:text-[#E6F4FF] leading-snug" style="font-family: 'Lora', serif">
                {{ $book->title }}
            </h1>
            <p class="text-[#0284C7] dark:text-[#7DD3FC] font-medium mt-1">{{ $book->author }}</p>
        </div>

        <div class="flex flex-wrap gap-x-6 gap-y-1 text-sm text-[#64748B]">
            <span>🏢 {{ $book->publisher }}</span>
            <span>📅 {{ $book->publish_year }}</span>
        </div>

        @if($book->synopsis)
        <div>
            <h3 class="text-sm font-semibold text-[#1E3A5F] dark:text-[#E6F4FF] mb-2">Sinopsis</h3>
            <div class="relative">
                <p class="text-sm text-[#1E3A5F] dark:text-[#E6F4FF] leading-relaxed"
                   :class="!synopsisExpanded ? 'line-clamp-4' : ''">
                    {{ $book->synopsis }}
                </p>
                @if(strlen($book->synopsis) > 200)
                <button @click="synopsisExpanded = !synopsisExpanded"
                        class="text-[#0284C7] dark:text-[#7DD3FC] text-sm font-medium mt-1 hover:underline">
                    <span x-text="synopsisExpanded ? 'Sembunyikan' : 'Baca selengkapnya'"></span>
                </button>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
