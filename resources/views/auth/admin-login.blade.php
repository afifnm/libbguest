<!DOCTYPE html>
<html lang="id" x-data="themeManager()" :class="{ 'dark': isDark }" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#FAF6EF] dark:bg-[#1C1917] flex items-center justify-center px-4 py-10 font-sans" style="font-family: 'Plus Jakarta Sans', sans-serif">

    <div class="w-full max-w-sm">
        <div class="text-center mb-8">
            <div class="text-5xl mb-3">📚</div>
            <h1 class="text-2xl font-bold text-[#8B5E3C] dark:text-[#C8A27A]" style="font-family: 'Lora', serif">
                Pustaka SMKN 2 KA
            </h1>
            <p class="text-[#9C8F85] dark:text-[#5C5550] text-sm mt-1">Panel Petugas Perpustakaan</p>
        </div>

        <div class="bg-white dark:bg-[#292524] rounded-2xl shadow-sm border border-[#E8DFD0] dark:border-[#3A3530] p-6">
            <h2 class="text-lg font-semibold text-center text-[#3F3A34] dark:text-[#E7E0D6] mb-5">
                Login Admin
            </h2>

            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6] mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" autofocus
                            class="w-full border rounded-xl px-4 py-3 text-base bg-white dark:bg-[#1C1917] text-[#3F3A34] dark:text-[#E7E0D6] placeholder-[#9C8F85] focus:outline-none focus:ring-2 focus:ring-[#8B5E3C] transition-all
                                   {{ $errors->has('email') ? 'border-red-400' : 'border-[#E8DFD0] dark:border-[#3A3530]' }}"
                            placeholder="email@smkn2ka.sch.id">
                        @error('email')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6] mb-1.5">Password</label>
                        <input type="password" name="password"
                            class="w-full border border-[#E8DFD0] dark:border-[#3A3530] rounded-xl px-4 py-3 text-base bg-white dark:bg-[#1C1917] text-[#3F3A34] dark:text-[#E7E0D6] focus:outline-none focus:ring-2 focus:ring-[#8B5E3C] transition-all"
                            placeholder="Password">
                        @error('password')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full bg-[#8B5E3C] hover:bg-[#7A5235] text-white font-semibold py-3 rounded-xl transition-colors duration-150 active:scale-95 min-h-[48px]">
                        Masuk
                    </button>
                </div>
            </form>
        </div>

        <p class="text-center mt-4 text-xs text-[#9C8F85] dark:text-[#5C5550]">
            <a href="{{ route('login') }}" class="text-[#8B5E3C] dark:text-[#C8A27A] hover:underline">
                ← Kembali ke Login Siswa
            </a>
        </p>
    </div>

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
