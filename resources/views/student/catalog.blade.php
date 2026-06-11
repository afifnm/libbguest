@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('content')
<div x-data="catalog()" class="max-w-lg mx-auto px-3">

    {{-- Sticky Header --}}
    <header class="sticky top-0 z-30 bg-[#FAF6EF] dark:bg-[#1C1917] pt-4 pb-2">
        {{-- Greeting --}}
        <div class="flex items-center justify-between mb-3">
            <div>
                <h1 class="text-base font-bold text-[#3F3A34] dark:text-[#E7E0D6]">
                    Halo, {{ Auth::guard('student')->user()->name }}! 👋
                </h1>
                <p class="text-xs text-[#9C8F85]">{{ Auth::guard('student')->user()->class_name }}</p>
            </div>
            <button @click="toggle()" class="p-2 rounded-xl hover:bg-white dark:hover:bg-[#292524] transition-colors">
                <svg x-show="!isDark" class="w-5 h-5 text-[#9C8F85]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                </svg>
                <svg x-show="isDark" class="w-5 h-5 text-[#9C8F85]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
                </svg>
            </button>
        </div>

        {{-- Search Bar --}}
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-[#9C8F85]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
            </svg>
            <input type="text" x-model="query"
                   @input.debounce.300ms="search()"
                   placeholder="Cari judul atau pengarang..."
                   class="w-full pl-10 pr-4 py-2.5 bg-white dark:bg-[#292524] border border-[#E8DFD0] dark:border-[#3A3530] rounded-xl text-sm text-[#3F3A34] dark:text-[#E7E0D6] placeholder-[#9C8F85] focus:outline-none focus:ring-2 focus:ring-[#8B5E3C] transition-all">
            <button x-show="query" @click="query=''; search()" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#9C8F85] hover:text-[#8B5E3C]">×</button>
        </div>
    </header>

    {{-- Latest Books (horizontal scroll) --}}
    <div x-show="!query" class="mt-4">
        <h2 class="text-sm font-semibold text-[#3F3A34] dark:text-[#E7E0D6] mb-3">📚 Buku Terbaru</h2>
        <div class="flex gap-3 overflow-x-auto pb-2 snap-x snap-mandatory">
            @forelse($latestBooks as $book)
            <a href="{{ route('student.book.show', $book->slug) }}"
               class="shrink-0 w-28 snap-start group">
                <div class="aspect-[2/3] rounded-xl overflow-hidden bg-[#E8DFD0] dark:bg-[#3A3530] mb-1.5">
                    @if($book->images->first())
                    <img src="{{ asset('storage/' . str_replace('.webp', '_thumb.webp', $book->images->first()->path)) }}"
                         alt="{{ $book->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200"
                         loading="lazy">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-2xl">📚</div>
                    @endif
                </div>
                <p class="text-xs font-medium text-[#3F3A34] dark:text-[#E7E0D6] line-clamp-2 leading-tight">{{ $book->title }}</p>
            </a>
            @empty
            <p class="text-sm text-[#9C8F85] py-4">Belum ada buku.</p>
            @endforelse
        </div>
    </div>

    {{-- Grid Title --}}
    <div class="flex items-center justify-between mt-5 mb-3">
        <h2 class="text-sm font-semibold text-[#3F3A34] dark:text-[#E7E0D6]" x-text="query ? 'Hasil Pencarian' : 'Semua Buku'"></h2>
        <span class="text-xs text-[#9C8F85]" x-text="books.length + ' buku'"></span>
    </div>

    {{-- Book Grid --}}
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
        <template x-for="book in books" :key="book.id">
            <a :href="'/buku/' + book.slug" class="group">
                <div class="aspect-[2/3] rounded-2xl overflow-hidden bg-[#E8DFD0] dark:bg-[#3A3530] mb-2 shadow-sm">
                    <template x-if="book.images && book.images[0]">
                        <img :src="'/storage/' + book.images[0].path.replace('.webp', '_thumb.webp')"
                             :alt="book.title"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200"
                             loading="lazy">
                    </template>
                    <template x-if="!book.images || !book.images[0]">
                        <div class="w-full h-full flex items-center justify-center text-4xl">📚</div>
                    </template>
                </div>
                <p class="text-xs font-semibold text-[#3F3A34] dark:text-[#E7E0D6] line-clamp-2 leading-snug" x-text="book.title"></p>
                <p class="text-xs text-[#9C8F85] truncate mt-0.5" x-text="book.author"></p>
            </a>
        </template>

        {{-- Skeletons --}}
        <template x-if="loading">
            <template x-for="i in 4" :key="i">
                <div>
                    <div class="aspect-[2/3] rounded-2xl skeleton mb-2"></div>
                    <div class="skeleton h-3 rounded w-3/4 mb-1"></div>
                    <div class="skeleton h-2.5 rounded w-1/2"></div>
                </div>
            </template>
        </template>
    </div>

    {{-- Infinite scroll trigger --}}
    <div x-intersect="loadMore()" class="h-20 flex items-center justify-center">
        <template x-if="loading && books.length > 0">
            <div class="w-6 h-6 border-2 border-[#8B5E3C] border-t-transparent rounded-full animate-spin"></div>
        </template>
        <template x-if="!hasMore && books.length > 0">
            <p class="text-xs text-[#9C8F85]">Semua buku sudah ditampilkan</p>
        </template>
    </div>

</div>
@endsection

@push('scripts')
<script>
function catalog() {
    return {
        isDark: localStorage.getItem('theme') === 'dark' ||
            (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
        toggle() {
            this.isDark = !this.isDark;
            localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
            document.documentElement.classList.toggle('dark', this.isDark);
        },
        books: [],
        query: '',
        cursor: null,
        hasMore: true,
        loading: false,
        async init() {
            await this.loadMore();
        },
        async search() {
            this.books = [];
            this.cursor = null;
            this.hasMore = true;
            await this.loadMore();
        },
        async loadMore() {
            if (this.loading || !this.hasMore) return;
            this.loading = true;
            try {
                const url = this.query
                    ? `/catalog/search?q=${encodeURIComponent(this.query)}&cursor=${this.cursor ?? ''}`
                    : `/catalog/paginate?cursor=${this.cursor ?? ''}`;
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                this.books.push(...data.books);
                this.cursor = data.next_cursor;
                this.hasMore = !!data.next_cursor;
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endpush
