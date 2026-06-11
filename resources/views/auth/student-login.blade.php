<!DOCTYPE html>
<html lang="id" x-data="themeManager()" :class="{ 'dark': isDark }" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#FAF6EF] dark:bg-[#1C1917] flex items-center justify-center px-4 py-10 font-sans" style="font-family: 'Plus Jakarta Sans', sans-serif">

    <div class="w-full max-w-sm">
        {{-- Logo & Title --}}
        <div class="text-center mb-8">
            <div class="text-5xl mb-3">📚</div>
            <h1 class="text-2xl font-bold text-[#8B5E3C] dark:text-[#C8A27A]" style="font-family: 'Lora', serif">
                Pustaka SMKN 2 KA
            </h1>
            <p class="text-[#9C8F85] dark:text-[#5C5550] text-sm mt-1">Perpustakaan Digital</p>
        </div>

        {{-- Card --}}
        <div class="bg-white dark:bg-[#292524] rounded-2xl shadow-sm border border-[#E8DFD0] dark:border-[#3A3530] p-6">
            <h2 class="text-lg font-semibold text-center text-[#3F3A34] dark:text-[#E7E0D6] mb-5">
                Masuk dengan NIS
            </h2>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="nis" class="block text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6] mb-1.5">
                            Nomor Induk Siswa (NIS)
                        </label>
                        <input
                            type="text"
                            id="nis"
                            name="nis"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            value="{{ old('nis') }}"
                            placeholder="Masukkan NIS kamu"
                            autofocus
                            class="w-full border rounded-xl px-4 py-3 text-base bg-white dark:bg-[#1C1917] text-[#3F3A34] dark:text-[#E7E0D6] placeholder-[#9C8F85] focus:outline-none focus:ring-2 focus:ring-[#8B5E3C] transition-all
                                   {{ $errors->has('nis') ? 'border-red-400' : 'border-[#E8DFD0] dark:border-[#3A3530]' }}"
                        >
                        @error('nis')
                        <p class="mt-1.5 text-sm text-red-500 flex items-center gap-1">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/>
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full bg-[#8B5E3C] hover:bg-[#7A5235] text-white font-semibold py-3 rounded-xl transition-colors duration-150 active:scale-95 min-h-[48px] text-base">
                        Masuk
                    </button>
                </div>
            </form>
        </div>

        {{-- Admin link --}}
        <p class="text-center mt-4 text-xs text-[#9C8F85] dark:text-[#5C5550]">
            Petugas perpustakaan?
            <a href="{{ route('admin.login') }}" class="text-[#8B5E3C] dark:text-[#C8A27A] hover:underline font-medium">
                Login Admin
            </a>
        </p>

        {{-- Theme toggle --}}
        <div class="flex justify-center mt-4">
            <button @click="toggle()" class="text-xs text-[#9C8F85] dark:text-[#5C5550] hover:text-[#8B5E3C] dark:hover:text-[#C8A27A] flex items-center gap-1 p-2">
                <svg x-show="!isDark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                </svg>
                <svg x-show="isDark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
                </svg>
                <span x-text="isDark ? 'Mode Terang' : 'Mode Gelap'"></span>
            </button>
        </div>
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
