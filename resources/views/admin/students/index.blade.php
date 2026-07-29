@extends('layouts.admin')

@section('title', 'Manajemen Siswa')

@section('content')
<div class="space-y-5" x-data="studentPage()" @keydown.escape.window="showForm = false; showDelete = false">

    {{-- Header Card --}}
    <div class="animate-rise bg-gradient-to-r from-sky-400 via-blue-500 to-cyan-400 rounded-3xl p-5 lg:p-6 text-white shadow-lg shadow-sky-400/25 flex items-center justify-between flex-wrap gap-4">
        <div class="flex items-center gap-4">
            <span class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center text-3xl animate-pop">🎓</span>
            <div>
                <h1 class="text-xl lg:text-2xl font-bold" style="font-family: 'Lora', serif">Manajemen Siswa</h1>
                <p class="text-sm text-white/85">{{ number_format($students->total()) }} siswa terdaftar</p>
            </div>
        </div>
        <div class="flex gap-2 flex-wrap">
            <a href="{{ route('admin.students.template') }}"
               class="text-sm font-semibold bg-white/20 hover:bg-white/30 backdrop-blur px-4 py-2.5 rounded-xl transition-all hover:-translate-y-0.5 min-h-[44px] flex items-center gap-1.5">
                📥 Template
            </a>
            <button @click="openCreate()"
                class="text-sm font-bold bg-white text-rose-500 px-4 py-2.5 rounded-xl shadow-md transition-all hover:-translate-y-0.5 hover:shadow-lg active:scale-95 min-h-[44px] flex items-center gap-1.5">
                <span class="text-base">+</span> Tambah Siswa
            </button>
        </div>
    </div>

    {{-- Import Form --}}
    <div class="animate-rise-1 bg-white dark:bg-[#0F2538] rounded-2xl border border-[#D7EAF8] dark:border-[#1E3A4F] p-4"
         x-data="{ open: false }">
        <button @click="open = !open" class="text-sm font-semibold text-teal-600 dark:text-teal-400 flex items-center gap-2">
            <span class="w-7 h-7 rounded-lg bg-teal-100 dark:bg-teal-900/30 flex items-center justify-center">📤</span>
            Import Excel
            <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M19 9l-7 7-7-7"/>
            </svg>
        </button>
        <div x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="mt-4">
            <form method="POST" action="{{ route('admin.students.import') }}" enctype="multipart/form-data" class="flex flex-wrap gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#64748B] mb-1">File Excel (.xlsx)</label>
                    <input type="file" name="file" accept=".xlsx" required
                        class="text-sm text-[#1E3A5F] dark:text-[#E6F4FF] file:mr-3 file:border-0 file:bg-teal-50 dark:file:bg-teal-900/30 file:text-teal-600 dark:file:text-teal-400 file:px-3 file:py-1.5 file:rounded-lg file:text-xs file:cursor-pointer file:font-semibold">
                    <p class="mt-1 text-[11px] text-[#64748B]">Urutan: nis, nama, tahun_masuk, jurusan_kode</p>
                    @error('file')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#64748B] mb-1">Mode Duplikat</label>
                    <select name="mode" class="border border-[#D7EAF8] dark:border-[#1E3A4F] rounded-lg px-3 py-1.5 text-sm bg-white dark:bg-[#0F2538] text-[#1E3A5F] dark:text-[#E6F4FF]">
                        <option value="skip">Lewati (Skip)</option>
                        <option value="update">Perbarui (Update)</option>
                    </select>
                </div>
                <button type="submit" class="bg-gradient-to-r from-sky-500 to-cyan-500 text-white text-sm font-semibold px-4 py-2 rounded-xl transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-sky-500/30 active:scale-95 min-h-[44px]">
                    Preview Import
                </button>
            </form>
        </div>
    </div>

    {{-- Bulk Deactivate --}}
    <details class="animate-rise-2 bg-white dark:bg-[#0F2538] rounded-2xl border border-[#D7EAF8] dark:border-[#1E3A4F] p-4">
        <summary class="text-sm font-medium text-[#64748B] cursor-pointer hover:text-rose-500 transition-colors">⚠️ Nonaktifkan Satu Angkatan</summary>
        <form method="POST" action="{{ route('admin.students.bulk.deactivate') }}" class="mt-3 flex gap-3 items-end"
              onsubmit="return confirm('Nonaktifkan semua siswa angkatan ini?')">
            @csrf @method('PATCH')
            <div>
                <label class="block text-xs font-medium text-[#64748B] mb-1">Tahun Masuk</label>
                <input type="number" name="entry_year" min="2000" max="{{ now()->year }}" placeholder="{{ now()->year - 3 }}"
                    class="border border-[#D7EAF8] dark:border-[#1E3A4F] rounded-lg px-3 py-1.5 text-sm bg-white dark:bg-[#0F2538] text-[#1E3A5F] dark:text-[#E6F4FF] w-28">
            </div>
            <button type="submit" class="bg-gradient-to-r from-rose-500 to-red-500 text-white text-sm font-semibold px-4 py-2 rounded-xl transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-rose-500/30 active:scale-95 min-h-[44px]">
                Nonaktifkan
            </button>
        </form>
    </details>

    {{-- Search & Filter --}}
    <form method="GET" class="animate-rise-2 flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Cari nama / NIS..."
            class="flex-1 min-w-[160px] border border-[#D7EAF8] dark:border-[#1E3A4F] rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-[#0F2538] text-[#1E3A5F] dark:text-[#E6F4FF] focus:outline-none focus:ring-2 focus:ring-rose-400 transition-shadow">
        <select name="status" class="border border-[#D7EAF8] dark:border-[#1E3A4F] rounded-xl px-3 py-2.5 text-sm bg-white dark:bg-[#0F2538] text-[#1E3A5F] dark:text-[#E6F4FF]">
            <option value="">Semua Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Non-aktif</option>
        </select>
        <button type="submit" class="bg-gradient-to-r from-sky-500 to-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-sky-400/30 active:scale-95">Cari</button>
    </form>

    {{-- Table --}}
    <div class="animate-rise-3 bg-white dark:bg-[#0F2538] rounded-2xl border border-[#D7EAF8] dark:border-[#1E3A4F] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gradient-to-r from-[#F4F9FF] to-sky-50/70 dark:from-[#071827] dark:to-[#071827]">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-[#64748B] uppercase">Siswa</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-[#64748B] uppercase hidden sm:table-cell">NIS</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-[#64748B] uppercase hidden md:table-cell">Kelas</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-[#64748B] uppercase">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-[#64748B] uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D7EAF8] dark:divide-[#1E3A4F]">
                    @forelse($students as $student)
                    @php
                        $avatarColors = ['from-sky-400 to-blue-500', 'from-cyan-400 to-sky-500', 'from-blue-400 to-indigo-500', 'from-sky-300 to-cyan-500'];
                        $avatar = $avatarColors[crc32($student->name) % count($avatarColors)];
                    @endphp
                    <tr class="hover:bg-rose-50/40 dark:hover:bg-[#071827] transition-colors group">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-gradient-to-br {{ $avatar }} text-white text-sm font-bold flex items-center justify-center shrink-0 shadow-sm group-hover:scale-110 transition-transform">
                                    {{ mb_strtoupper(mb_substr($student->name, 0, 1)) }}
                                </span>
                                <div>
                                    <div class="font-medium text-[#1E3A5F] dark:text-[#E6F4FF]">{{ $student->name }}</div>
                                    <div class="text-xs text-[#64748B] sm:hidden">{{ $student->nis }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-[#64748B] hidden sm:table-cell">{{ $student->nis }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">
                            <span class="inline-flex px-2 py-0.5 rounded-lg text-xs font-semibold bg-violet-50 dark:bg-violet-900/20 text-violet-600 dark:text-violet-400">
                                {{ $student->class_name }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold
                                {{ $student->is_active ? 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400' : 'bg-red-50 dark:bg-red-900/20 text-red-500 dark:text-red-400' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $student->is_active ? 'bg-emerald-500 animate-pulse' : 'bg-red-400' }}"></span>
                                {{ $student->is_active ? 'Aktif' : 'Non-aktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            @php
                                $studentEditPayload = [
                                    'id' => $student->id,
                                    'name' => $student->name,
                                    'nis' => $student->nis,
                                    'entry_year' => $student->entry_year,
                                    'major_code' => $student->major_code,
                                    'is_active' => $student->is_active,
                                ];
                            @endphp
                            <div class="flex items-center justify-end gap-1">
                                <button type="button" @click="openEdit(@js($studentEditPayload))"
                                   class="text-xs font-semibold bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 px-3 py-1.5 rounded-lg hover:bg-amber-500 hover:text-white transition-all hover:-translate-y-0.5 active:scale-95">
                                    ✏️ Edit
                                </button>
                                <button @click="openDelete({{ $student->id }}, @js($student->name))"
                                    class="text-xs font-semibold bg-red-50 dark:bg-red-900/20 text-red-500 dark:text-red-400 px-3 py-1.5 rounded-lg hover:bg-red-500 hover:text-white transition-all hover:-translate-y-0.5 active:scale-95">
                                    🗑️ Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center text-[#64748B]">
                            <div class="text-4xl mb-2">🪹</div>
                            Belum ada siswa terdaftar.
                            <button @click="openCreate()" class="text-rose-500 font-semibold hover:underline ml-1">Tambah sekarang</button>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $students->links() }}

    {{-- ============ Modal Form (Create / Edit) ============ --}}
    <div x-show="showForm" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
        <div x-show="showForm" x-transition.opacity.duration.200ms
             class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showForm = false"></div>

        <div class="relative min-h-full flex items-center justify-center p-4">
            <div x-show="showForm"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                 class="relative w-full max-w-lg bg-white dark:bg-[#0F2538] rounded-3xl shadow-2xl overflow-hidden">

                {{-- Modal header --}}
                <div class="bg-gradient-to-r from-sky-400 to-blue-500 px-6 py-4 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-white flex items-center gap-2" style="font-family: 'Lora', serif">
                        <span x-text="mode === 'create' ? '✨' : '✏️'"></span>
                        <span x-text="mode === 'create' ? 'Tambah Siswa' : 'Edit Siswa'"></span>
                    </h2>
                    <button @click="showForm = false" class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/35 text-white flex items-center justify-center transition-all hover:rotate-90 duration-300">✕</button>
                </div>

                <form method="POST" :action="formAction" class="p-6 space-y-4">
                    @csrf
                    <input type="hidden" name="_method" value="PUT" :disabled="mode !== 'edit'">
                    <input type="hidden" name="_modal" value="student">
                    <input type="hidden" name="_mode" :value="mode">
                    <input type="hidden" name="_id" :value="form.id">

                    <div>
                        <label class="block text-sm font-semibold text-[#1E3A5F] dark:text-[#E6F4FF] mb-1.5">Nama Lengkap *</label>
                        <input type="text" name="name" x-model="form.name" required class="input-field @error('name') border-red-400 ring-2 ring-red-200 @enderror">
                        @error('name')<p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#1E3A5F] dark:text-[#E6F4FF] mb-1.5">NIS *</label>
                        <input type="text" name="nis" x-model="form.nis" required inputmode="numeric" pattern="[0-9]*" class="input-field @error('nis') border-red-400 ring-2 ring-red-200 @enderror">
                        @error('nis')<p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-[#1E3A5F] dark:text-[#E6F4FF] mb-1.5">Tahun Masuk *</label>
                            <input type="number" name="entry_year" x-model="form.entry_year" min="2000" max="{{ now()->year + 1 }}" required class="input-field">
                            @error('entry_year')<p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-[#1E3A5F] dark:text-[#E6F4FF] mb-1.5">Jurusan/Rombel</label>
                            <input type="text" name="major_code" x-model="form.major_code" placeholder="cth: RC, TKJ 1" class="input-field">
                        </div>
                    </div>
                    <label class="flex items-center gap-3 p-3 rounded-xl bg-[#F4F9FF] dark:bg-[#071827] cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-900/10 transition-colors">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" x-model="form.is_active" class="w-4 h-4 accent-emerald-500">
                        <span class="text-sm font-medium text-[#1E3A5F] dark:text-[#E6F4FF]">Siswa Aktif</span>
                        <span x-show="form.is_active" class="ml-auto text-xs font-bold text-emerald-500 animate-pop">✓ Aktif</span>
                    </label>

                    <div class="flex gap-3 pt-2">
                        <button type="submit"
                            class="flex-1 bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold px-5 py-3 rounded-xl transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-sky-400/40 active:scale-95">
                            <span x-text="mode === 'create' ? '✨ Simpan Siswa' : '💾 Simpan Perubahan'"></span>
                        </button>
                        <button type="button" @click="showForm = false"
                            class="px-5 py-3 rounded-xl font-semibold text-[#64748B] bg-[#F4F9FF] dark:bg-[#071827] hover:bg-[#D7EAF8] dark:hover:bg-[#1E3A4F] transition-colors">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ============ Modal Delete ============ --}}
    <div x-show="showDelete" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
        <div x-show="showDelete" x-transition.opacity.duration.200ms
             class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showDelete = false"></div>

        <div class="relative min-h-full flex items-center justify-center p-4">
            <div x-show="showDelete"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                 class="relative w-full max-w-sm bg-white dark:bg-[#0F2538] rounded-3xl shadow-2xl p-6 text-center">

                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-red-50 dark:bg-red-900/20 flex items-center justify-center text-3xl animate-pop">🗑️</div>
                <h2 class="text-lg font-bold text-[#1E3A5F] dark:text-[#E6F4FF] mb-1" style="font-family: 'Lora', serif">Hapus Siswa?</h2>
                <p class="text-sm text-[#64748B] mb-5">
                    Data <strong class="text-red-500" x-text="deleteName"></strong> beserta riwayat kunjungannya akan dihapus permanen.
                </p>

                <form method="POST" :action="deleteUrl" class="flex gap-3">
                    @csrf @method('DELETE')
                    <button type="submit"
                        class="flex-1 bg-gradient-to-r from-rose-500 to-red-500 text-white font-bold px-4 py-3 rounded-xl transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-red-500/40 active:scale-95">
                        Ya, Hapus
                    </button>
                    <button type="button" @click="showDelete = false"
                        class="flex-1 px-4 py-3 rounded-xl font-semibold text-[#64748B] bg-[#F4F9FF] dark:bg-[#071827] hover:bg-[#D7EAF8] dark:hover:bg-[#1E3A4F] transition-colors">
                        Batal
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function studentPage() {
    return {
        showForm: false,
        showDelete: false,
        mode: 'create',
        base: @js(url('admin/students')),
        form: { id: null, name: '', nis: '', entry_year: {{ now()->year }}, major_code: '', is_active: true },
        deleteUrl: '',
        deleteName: '',

        get formAction() {
            return this.mode === 'create' ? this.base : `${this.base}/${this.form.id}`;
        },
        openCreate() {
            this.mode = 'create';
            this.form = { id: null, name: '', nis: '', entry_year: {{ now()->year }}, major_code: '', is_active: true };
            this.showForm = true;
        },
        openEdit(s) {
            this.mode = 'edit';
            this.form = { id: s.id, name: s.name, nis: s.nis, entry_year: s.entry_year, major_code: s.major_code ?? '', is_active: !!s.is_active };
            this.showForm = true;
        },
        openDelete(id, name) {
            this.deleteUrl = `${this.base}/${id}`;
            this.deleteName = name;
            this.showDelete = true;
        },
        init() {
            @if($errors->any() && old('_modal') === 'student')
            this.mode = @js(old('_mode', 'create'));
            this.form = {
                id: @js(old('_id')),
                name: @js(old('name', '')),
                nis: @js(old('nis', '')),
                entry_year: @js(old('entry_year', now()->year)),
                major_code: @js(old('major_code', '')),
                is_active: {{ old('is_active') ? 'true' : 'false' }},
            };
            this.showForm = true;
            @endif
        },
    }
}
</script>
@endpush
