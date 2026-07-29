<!DOCTYPE html>
<html lang="id" x-data="themeManager()" :class="{ 'dark': isDark }" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#F4F9FF] dark:bg-[#071827] flex items-center justify-center px-4 py-10 font-sans" style="font-family: 'Plus Jakarta Sans', sans-serif">

    <div class="w-full max-w-sm">
        {{-- Logo & Title --}}
        <div class="text-center mb-8">
            <div class="text-5xl mb-3">📚</div>
            <h1 class="text-2xl font-bold text-[#0284C7] dark:text-[#7DD3FC]" style="font-family: 'Lora', serif">
                Pustaka SMKN 2 KA
            </h1>
            <p class="text-[#64748B] dark:text-[#7C9AAF] text-sm mt-1">Perpustakaan Digital</p>
        </div>

        {{-- Card --}}
        <div class="bg-white dark:bg-[#0F2538] rounded-2xl shadow-sm border border-[#D7EAF8] dark:border-[#1E3A4F] p-6">
            <h2 class="text-lg font-semibold text-center text-[#1E3A5F] dark:text-[#E6F4FF] mb-5">
                Masuk dengan NIS
            </h2>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="nis" class="block text-sm font-medium text-[#1E3A5F] dark:text-[#E6F4FF] mb-1.5">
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
                            class="w-full border rounded-xl px-4 py-3 text-base bg-white dark:bg-[#071827] text-[#1E3A5F] dark:text-[#E6F4FF] placeholder-[#64748B] focus:outline-none focus:ring-2 focus:ring-[#0284C7] transition-all
                                   {{ $errors->has('nis') ? 'border-red-400' : 'border-[#D7EAF8] dark:border-[#1E3A4F]' }}"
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
                        class="w-full bg-[#0284C7] hover:bg-[#0369A1] text-white font-semibold py-3 rounded-xl transition-colors duration-150 active:scale-95 min-h-[48px] text-base">
                        Masuk
                    </button>

                    <div class="flex items-start gap-2 rounded-xl border border-[#BAE6FD] bg-[#F0F9FF] px-3 py-2.5 text-xs leading-relaxed text-[#075985] dark:border-[#164E63] dark:bg-[#082F49]/50 dark:text-[#BAE6FD]">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M9 12l2 2 4-4"/><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                        <p>Kamu akan tetap masuk di perangkat ini sampai memilih Logout. Selalu logout jika memakai perangkat bersama.</p>
                    </div>
                </div>
            </form>
        </div>

        {{-- Admin link --}}
        <p class="text-center mt-4 text-xs text-[#64748B] dark:text-[#7C9AAF]">
            Petugas perpustakaan?
            <a href="{{ route('admin.login') }}" class="text-[#0284C7] dark:text-[#7DD3FC] hover:underline font-medium">
                Login Admin
            </a>
        </p>

        {{-- Theme toggle --}}
        <div class="flex justify-center mt-4">
            <button @click="toggle()" class="text-xs text-[#64748B] dark:text-[#7C9AAF] hover:text-[#0284C7] dark:hover:text-[#7DD3FC] flex items-center gap-1 p-2">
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
