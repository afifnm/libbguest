<!DOCTYPE html>
<html lang="id" x-data="themeManager()" :class="{ 'dark': isDark }" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Tidak Valid — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#FAF6EF] dark:bg-[#1C1917] flex items-center justify-center px-4 font-sans" style="font-family: 'Plus Jakarta Sans', sans-serif">

    <div class="text-center max-w-sm w-full">
        <div class="text-6xl mb-4">❌</div>
        <h1 class="text-xl font-bold text-[#3F3A34] dark:text-[#E7E0D6] mb-2">QR Code Tidak Valid</h1>
        <p class="text-[#9C8F85] text-sm mb-6">
            QR Code yang kamu scan sudah kadaluarsa atau tidak valid. Minta petugas perpustakaan untuk menampilkan QR Code hari ini.
        </p>
        <a href="{{ route('student.catalog') }}"
           class="inline-flex items-center gap-2 bg-[#8B5E3C] text-white font-semibold px-6 py-3 rounded-xl hover:bg-[#7A5235] transition-colors">
            Kembali ke Katalog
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
