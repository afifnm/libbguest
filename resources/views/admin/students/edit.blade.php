@extends('layouts.admin')

@section('title', 'Edit Siswa')

@section('content')
<div class="max-w-lg space-y-5">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.students.index') }}" class="text-[#9C8F85] hover:text-[#8B5E3C] transition-colors">←</a>
        <h1 class="text-xl font-bold text-[#8B5E3C] dark:text-[#C8A27A]" style="font-family: 'Lora', serif">Edit Siswa</h1>
    </div>

    <form method="POST" action="{{ route('admin.students.update', $student) }}" class="space-y-4">
        @csrf @method('PUT')
        <div class="bg-white dark:bg-[#292524] rounded-2xl border border-[#E8DFD0] dark:border-[#3A3530] p-5 space-y-4">
            <div>
                <label class="block text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6] mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $student->name) }}" required class="input-field">
                @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6] mb-1.5">NIS *</label>
                <input type="text" name="nis" value="{{ old('nis', $student->nis) }}" required inputmode="numeric" pattern="[0-9]*" class="input-field">
                @error('nis')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6] mb-1.5">Tahun Masuk *</label>
                    <input type="number" name="entry_year" value="{{ old('entry_year', $student->entry_year) }}" min="2000" max="{{ now()->year + 1 }}" required class="input-field">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6] mb-1.5">Jurusan/Rombel</label>
                    <input type="text" name="major_code" value="{{ old('major_code', $student->major_code) }}" placeholder="cth: RC" class="input-field">
                </div>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       {{ old('is_active', $student->is_active) ? 'checked' : '' }}
                       class="w-4 h-4 accent-[#8B5E3C]">
                <label for="is_active" class="text-sm text-[#3F3A34] dark:text-[#E7E0D6]">Siswa Aktif</label>
            </div>

            <div class="pt-2 border-t border-[#E8DFD0] dark:border-[#3A3530]">
                <p class="text-xs text-[#9C8F85]">Kelas terhitung: <strong class="text-[#8B5E3C]">{{ $student->class_name }}</strong></p>
            </div>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.students.index') }}" class="btn-secondary bg-[#9C8F85] hover:bg-[#7A7068]">Batal</a>
        </div>
    </form>
</div>
@endsection
