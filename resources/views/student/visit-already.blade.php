<!DOCTYPE html>
<html lang="id" x-data="themeManager()" :class="{ 'dark': isDark }" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sudah Absen — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#F4F9FF] dark:bg-[#071827] flex items-center justify-center px-4 font-sans" style="font-family: 'Plus Jakarta Sans', sans-serif">

    <div class="text-center max-w-sm w-full">
        <div class="text-6xl mb-4">😊</div>
        <h1 class="text-xl font-bold text-[#1E3A5F] dark:text-[#E6F4FF] mb-2" style="font-family: 'Lora', serif">
            Sudah tercatat hari ini
        </h1>
        <p class="text-[#64748B] text-sm mb-6">
            Kamu sudah mengisi buku tamu hari ini, <strong class="text-[#0284C7] dark:text-[#7DD3FC]">{{ $student->name }}</strong>. Sampai besok! 👋
        </p>

        <a href="{{ route('student.catalog') }}"
           class="inline-flex items-center gap-2 bg-[#0284C7] text-white font-semibold px-6 py-3 rounded-xl hover:bg-[#0369A1] transition-colors">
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
