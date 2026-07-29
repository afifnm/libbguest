@extends('layouts.admin')

@section('title', 'Tambah Buku')

@section('content')
<div class="max-w-2xl space-y-5">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.books.index') }}" class="text-[#64748B] hover:text-[#0284C7] transition-colors">←</a>
        <h1 class="text-xl font-bold text-[#0284C7] dark:text-[#7DD3FC]" style="font-family: 'Lora', serif">Tambah Buku</h1>
    </div>

    <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div class="bg-white dark:bg-[#0F2538] rounded-2xl border border-[#D7EAF8] dark:border-[#1E3A4F] p-5 space-y-4">
            <div>
                <label class="block text-sm font-medium text-[#1E3A5F] dark:text-[#E6F4FF] mb-1.5">Judul Buku *</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                    class="input-field @error('title') border-red-400 @enderror">
                @error('title')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-[#1E3A5F] dark:text-[#E6F4FF] mb-1.5">Pengarang *</label>
                    <input type="text" name="author" value="{{ old('author') }}" required class="input-field">
                    @error('author')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#1E3A5F] dark:text-[#E6F4FF] mb-1.5">Penerbit *</label>
                    <input type="text" name="publisher" value="{{ old('publisher') }}" required class="input-field">
                    @error('publisher')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-[#1E3A5F] dark:text-[#E6F4FF] mb-1.5">Tahun Terbit *</label>
                <input type="number" name="publish_year" value="{{ old('publish_year', now()->year) }}" min="1900" max="{{ now()->year + 1 }}" required
                    class="input-field w-32">
                @error('publish_year')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#1E3A5F] dark:text-[#E6F4FF] mb-1.5">Sinopsis</label>
                <textarea name="synopsis" rows="4" class="input-field resize-none" placeholder="Deskripsi singkat isi buku...">{{ old('synopsis') }}</textarea>
            </div>
        </div>

        {{-- Cover Upload --}}
        <div class="bg-white dark:bg-[#0F2538] rounded-2xl border border-[#D7EAF8] dark:border-[#1E3A4F] p-5"
             x-data="coverUploader()">
            <label class="block text-sm font-medium text-[#1E3A5F] dark:text-[#E6F4FF] mb-3">
                Cover Buku * (min. 1, maks. 5 gambar, format jpg/png/webp, max 2MB)
            </label>

            {{-- Drop Zone --}}
            <div class="border-2 border-dashed border-[#D7EAF8] dark:border-[#1E3A4F] rounded-xl p-6 text-center cursor-pointer hover:border-[#0284C7] transition-colors"
                 @click="$refs.fileInput.click()"
                 @dragover.prevent @drop.prevent="onDrop($event)">
                <div class="text-3xl mb-2">📷</div>
                <p class="text-sm text-[#64748B]">Klik atau drag & drop gambar cover</p>
            </div>

            <input type="file" name="covers[]" multiple accept="image/jpeg,image/png,image/webp"
                   x-ref="fileInput" class="hidden" @change="onFiles($event.target.files)">

            {{-- Preview Grid --}}
            <div class="grid grid-cols-3 gap-3 mt-4" x-show="previews.length > 0">
                <template x-for="(src, i) in previews" :key="i">
                    <div class="relative aspect-[2/3] rounded-xl overflow-hidden bg-[#D7EAF8] dark:bg-[#1E3A4F]">
                        <img :src="src" class="w-full h-full object-cover">
                        <button type="button" @click="remove(i)"
                            class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-5 h-5 text-xs flex items-center justify-center hover:bg-red-600">
                            ×
                        </button>
                        <span x-show="i === 0" class="absolute bottom-0 left-0 right-0 bg-[#0284C7]/80 text-white text-xs text-center py-0.5">
                            Cover Utama
                        </span>
                    </div>
                </template>
            </div>

            @error('covers')<p class="mt-2 text-xs text-red-500">{{ $message }}</p>@enderror
            @error('covers.*')<p class="mt-2 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Simpan Buku</button>
            <a href="{{ route('admin.books.index') }}" class="btn-secondary bg-[#64748B] hover:bg-[#7A7068]">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function coverUploader() {
    return {
        previews: [],
        files: new DataTransfer(),
        onFiles(fileList) {
            for (const f of fileList) {
                if (this.previews.length >= 5) break;
                const reader = new FileReader();
                reader.onload = e => this.previews.push(e.target.result);
                reader.readAsDataURL(f);
                this.files.items.add(f);
            }
            this.$refs.fileInput.files = this.files.files;
        },
        onDrop(e) { this.onFiles(e.dataTransfer.files); },
        remove(i) {
            this.previews.splice(i, 1);
            const dt = new DataTransfer();
            [...this.files.files].forEach((f, idx) => { if (idx !== i) dt.items.add(f); });
            this.files = dt;
            this.$refs.fileInput.files = this.files.files;
        }
    }
}
</script>
@endpush
