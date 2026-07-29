<!DOCTYPE html>
<html lang="id" x-data="themeManager()" :class="{ 'dark': isDark }" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-full bg-[#F4F9FF] dark:bg-[#071827] text-[#1E3A5F] dark:text-[#E6F4FF] transition-colors duration-200 font-sans" style="font-family: 'Plus Jakarta Sans', sans-serif">

    <div class="min-h-full pb-20">
        @yield('content')
    </div>

    {{-- Bottom Navigation (Siswa) --}}
    @auth('student')
    <nav class="fixed bottom-0 left-0 right-0 z-50 bg-white dark:bg-[#0F2538] border-t border-[#D7EAF8] dark:border-[#1E3A4F] safe-area-pb">
        <div class="flex items-center justify-around max-w-lg mx-auto">
            <a href="{{ route('student.catalog') }}" class="flex flex-col items-center gap-0.5 px-3 py-2 min-w-[44px] min-h-[44px] justify-center
                {{ request()->routeIs('student.catalog') ? 'text-[#0284C7]' : 'text-[#64748B] dark:text-[#7C9AAF]' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span class="text-xs font-medium">Katalog</span>
            </a>
            <a href="{{ route('student.catalog') }}?search=1" class="flex flex-col items-center gap-0.5 px-3 py-2 min-w-[44px] min-h-[44px] justify-center text-[#64748B] dark:text-[#7C9AAF]">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                </svg>
                <span class="text-xs font-medium">Cari</span>
            </a>

            {{-- Scan button (center, prominent) --}}
            <a href="{{ route('student.scan') }}" class="flex flex-col items-center gap-0.5 -mt-5 px-2">
                <span class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-lg
                    {{ request()->routeIs('student.scan') ? 'bg-[#0369A1]' : 'bg-[#0284C7]' }}">
                    <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h6v6H3zM15 3h6v6h-6zM3 15h6v6H3z"/>
                        <rect x="15" y="15" width="2" height="2" fill="currentColor" stroke="none"/>
                        <rect x="19" y="15" width="2" height="2" fill="currentColor" stroke="none"/>
                        <rect x="15" y="19" width="2" height="2" fill="currentColor" stroke="none"/>
                        <rect x="19" y="19" width="2" height="2" fill="currentColor" stroke="none"/>
                    </svg>
                </span>
                <span class="text-xs font-semibold mt-1 {{ request()->routeIs('student.scan') ? 'text-[#0284C7]' : 'text-[#64748B] dark:text-[#7C9AAF]' }}">Scan</span>
            </a>

            <a href="{{ route('student.history') }}" class="flex flex-col items-center gap-0.5 px-3 py-2 min-w-[44px] min-h-[44px] justify-center
                {{ request()->routeIs('student.history') ? 'text-[#0284C7]' : 'text-[#64748B] dark:text-[#7C9AAF]' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-xs font-medium">Riwayat</span>
            </a>
            <a href="{{ route('student.profile') }}" class="flex flex-col items-center gap-0.5 px-3 py-2 min-w-[44px] min-h-[44px] justify-center
                {{ request()->routeIs('student.profile') ? 'text-[#0284C7]' : 'text-[#64748B] dark:text-[#7C9AAF]' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span class="text-xs font-medium">Profil</span>
            </a>
        </div>
    </nav>
    @endauth

    @stack('scripts')

    <script>
        function themeManager() {
            return {
                isDark: localStorage.getItem('theme') === 'dark' ||
                    (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
                toggle() {
                    this.isDark = !this.isDark;
                    localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
                }
            }
        }
    </script>
</body>
</html>
