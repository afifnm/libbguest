<!DOCTYPE html>
<html lang="id" x-data="themeManager()" :class="{ 'dark': isDark }" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kunjungan Tercatat — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#FAF6EF] dark:bg-[#1C1917] flex items-center justify-center px-4 font-sans" style="font-family: 'Plus Jakarta Sans', sans-serif">

    <div class="text-center max-w-sm w-full">
        {{-- Animated check --}}
        <div class="w-24 h-24 mx-auto mb-5 rounded-full bg-[#5B7553]/10 flex items-center justify-center"
             x-data x-init="$el.classList.add('animate-bounce'); setTimeout(() => $el.classList.remove('animate-bounce'), 1000)">
            <svg class="w-12 h-12 text-[#5B7553]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 class="text-xl font-bold text-[#3F3A34] dark:text-[#E7E0D6] mb-2" style="font-family: 'Lora', serif">
            Kunjunganmu tercatat!
        </h1>
        <p class="text-[#9C8F85] text-sm mb-1">
            Halo, <strong class="text-[#8B5E3C] dark:text-[#C8A27A]">{{ $student->name }}</strong>
        </p>
        <p class="text-[#9C8F85] text-sm mb-6">
            {{ now('Asia/Jakarta')->isoFormat('dddd, D MMMM Y · HH:mm') }} WIB
        </p>

        <a href="{{ route('student.catalog') }}"
           class="inline-flex items-center gap-2 bg-[#8B5E3C] text-white font-semibold px-6 py-3 rounded-xl hover:bg-[#7A5235] transition-colors">
            📚 Lihat Katalog Buku
        </a>
    </div>

    <script>
        function themeManager() {
            return {
                isDark: localStorage.getItem('theme') === 'dark' ||
                    (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
            }
        }
    </script>
</body>
</html>
