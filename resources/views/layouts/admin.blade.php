<!DOCTYPE html>
<html lang="id" x-data="themeManager()" :class="{ 'dark': isDark }" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }

        @keyframes rise {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-rise { animation: rise .4s ease both; }
        .animate-rise-1 { animation: rise .4s ease .05s both; }
        .animate-rise-2 { animation: rise .4s ease .12s both; }
        .animate-rise-3 { animation: rise .4s ease .2s both; }

        @keyframes pop {
            0% { transform: scale(.6); opacity: 0; }
            70% { transform: scale(1.08); }
            100% { transform: scale(1); opacity: 1; }
        }
        .animate-pop { animation: pop .35s ease both; }
    </style>
    @stack('head')
</head>
<body class="min-h-full bg-[#FAF6EF] dark:bg-[#1C1917] text-[#3F3A34] dark:text-[#E7E0D6] transition-colors duration-200 font-sans" style="font-family: 'Plus Jakarta Sans', sans-serif">

    {{-- Admin Top Bar --}}
    <header class="sticky top-0 z-40 bg-white dark:bg-[#292524] border-b border-[#E8DFD0] dark:border-[#3A3530] shadow-sm">
        <div class="h-1 bg-gradient-to-r from-amber-400 via-rose-400 to-teal-400"></div>
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-14">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg hover:bg-[#FAF6EF] dark:hover:bg-[#3A3530] lg:hidden">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <span class="font-serif font-bold text-[#8B5E3C] dark:text-[#C8A27A] text-lg" style="font-family: 'Lora', serif">
                    📚 Pustaka SMKN 2 KA
                </span>
                <span class="text-xs bg-gradient-to-r from-amber-500 to-rose-500 text-white px-2.5 py-0.5 rounded-full font-semibold shadow-sm">Admin</span>
            </div>
            <div class="flex items-center gap-2">
                <button @click="toggle()" class="p-2 rounded-lg hover:bg-[#FAF6EF] dark:hover:bg-[#3A3530] min-w-[44px] min-h-[44px] flex items-center justify-center">
                    <svg x-show="!isDark" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                    </svg>
                    <svg x-show="isDark" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
                    </svg>
                </button>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-[#9C8F85] hover:text-[#8B5E3C] dark:text-[#5C5550] dark:hover:text-[#C8A27A] px-3 py-2 rounded-lg hover:bg-[#FAF6EF] dark:hover:bg-[#3A3530] transition-colors min-h-[44px]">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto flex" x-data="{ sidebarOpen: false }">
        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'block' : 'hidden'" class="lg:block w-64 shrink-0 min-h-screen bg-white dark:bg-[#292524] border-r border-[#E8DFD0] dark:border-[#3A3530] p-4">
            <nav class="space-y-1.5">
                @php $nav = [
                    ['route' => 'admin.dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'label' => 'Dashboard',
                     'grad' => 'from-amber-400 to-orange-500', 'chip' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400'],
                    ['route' => 'admin.books.index', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'label' => 'Buku',
                     'grad' => 'from-teal-400 to-emerald-500', 'chip' => 'bg-teal-100 text-teal-600 dark:bg-teal-900/30 dark:text-teal-400'],
                    ['route' => 'admin.students.index', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'label' => 'Siswa',
                     'grad' => 'from-rose-400 to-pink-500', 'chip' => 'bg-rose-100 text-rose-600 dark:bg-rose-900/30 dark:text-rose-400'],
                    ['route' => 'admin.qr', 'icon' => 'M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z', 'label' => 'QR Code',
                     'grad' => 'from-violet-400 to-purple-500', 'chip' => 'bg-violet-100 text-violet-600 dark:bg-violet-900/30 dark:text-violet-400'],
                ]; @endphp

                @foreach($nav as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 min-h-[44px] hover:-translate-y-0.5
                          {{ $active ? 'bg-gradient-to-r ' . $item['grad'] . ' text-white shadow-md' : 'text-[#3F3A34] dark:text-[#E7E0D6] hover:bg-[#FAF6EF] dark:hover:bg-[#3A3530]' }}">
                    <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition-colors {{ $active ? 'bg-white/25' : $item['chip'] }}">
                        <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="{{ $item['icon'] }}"/>
                        </svg>
                    </span>
                    {{ $item['label'] }}
                </a>
                @endforeach
            </nav>
        </aside>

        {{-- Main content --}}
        <main class="flex-1 p-4 lg:p-6 min-w-0">
            @if(session('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-y-6 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-6"
                 class="fixed top-20 right-4 z-[70] max-w-sm bg-gradient-to-r from-emerald-500 to-teal-500 text-white px-4 py-3 rounded-2xl text-sm font-semibold flex items-center gap-2.5 shadow-xl shadow-emerald-500/25">
                <span class="w-6 h-6 rounded-full bg-white/25 flex items-center justify-center shrink-0 animate-pop">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path d="M5 13l4 4L19 7"/>
                    </svg>
                </span>
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-y-6 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0 -translate-y-6"
                 class="fixed top-20 right-4 z-[70] max-w-sm bg-gradient-to-r from-rose-500 to-red-500 text-white px-4 py-3 rounded-2xl text-sm font-semibold flex items-center gap-2.5 shadow-xl shadow-rose-500/25">
                <span class="w-6 h-6 rounded-full bg-white/25 flex items-center justify-center shrink-0 animate-pop">✕</span>
                {{ session('error') }}
            </div>
            @endif

            @yield('content')
        </main>
    </div>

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
