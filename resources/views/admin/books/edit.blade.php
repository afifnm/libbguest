@extends('layouts.admin')

@section('title', 'Edit Buku')

@section('content')
<div class="max-w-2xl space-y-5">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.books.index') }}" class="text-[#9C8F85] hover:text-[#8B5E3C] transition-colors">←</a>
        <h1 class="text-xl font-bold text-[#8B5E3C] dark:text-[#C8A27A]" style="font-family: 'Lora', serif">Edit Buku</h1>
    </div>

    <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf @method('PUT')

        <div class="bg-white dark:bg-[#292524] rounded-2xl border border-[#E8DFD0] dark:border-[#3A3530] p-5 space-y-4">
            <div>
                <label class="block text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6] mb-1.5">Judul Buku *</label>
                <input type="text" name="title" value="{{ old('title', $book->title) }}" required class="input-field">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6] mb-1.5">Pengarang *</label>
                    <input type="text" name="author" value="{{ old('author', $book->author) }}" required class="input-field">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6] mb-1.5">Penerbit *</label>
                    <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}" required class="input-field">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6] mb-1.5">Tahun Terbit *</label>
                <input type="number" name="publish_year" value="{{ old('publish_year', $book->publish_year) }}" min="1900" max="{{ now()->year + 1 }}" required class="input-field w-32">
            </div>

            <div>
                <label class="block text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6] mb-1.5">Sinopsis</label>
                <textarea name="synopsis" rows="4" class="input-field resize-none">{{ old('synopsis', $book->synopsis) }}</textarea>
            </div>
        </div>

        {{-- Existing Covers --}}
        @if($book->images->count())
        <div class="bg-white dark:bg-[#292524] rounded-2xl border border-[#E8DFD0] dark:border-[#3A3530] p-5">
            <h3 class="text-sm font-semibold text-[#3F3A34] dark:text-[#E7E0D6] mb-3">Cover Saat Ini</h3>
            <div class="grid grid-cols-3 gap-3">
                @foreach($book->images as $img)
                <div class="relative group" id="img-{{ $img->id }}">
                    <img src="{{ asset('storage/' . str_replace('.webp', '_thumb.webp', $img->path)) }}"
                         class="w-full aspect-[2/3] object-cover rounded-xl bg-[#E8DFD0]">
                    @if($img->sort_order === 0)
                    <span class="absolute bottom-0 left-0 right-0 bg-[#8B5E3C]/80 text-white text-xs text-center py-0.5 rounded-b-xl">
                        Cover Utama
                    </span>
                    @endif
                    <button type="button"
                        class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 text-xs opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center"
                        hx-delete="{{ route('admin.books.images.delete', [$book, $img]) }}"
                        onclick="deleteImage({{ $book->id }}, {{ $img->id }}, this)">
                        ×
                    </button>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- New Covers --}}
        <div class="bg-white dark:bg-[#292524] rounded-2xl border border-[#E8DFD0] dark:border-[#3A3530] p-5"
             x-data="coverUploader()">
            <label class="block text-sm font-medium text-[#3F3A34] dark:text-[#E7E0D6] mb-3">
                Tambah Cover Baru (opsional)
            </label>
            <div class="border-2 border-dashed border-[#E8DFD0] dark:border-[#3A3530] rounded-xl p-4 text-center cursor-pointer hover:border-[#8B5E3C] transition-colors"
                 @click="$refs.fileInput.click()" @dragover.prevent @drop.prevent="onDrop($event)">
                <p class="text-sm text-[#9C8F85]">📷 Klik atau drag gambar cover baru</p>
            </div>
            <input type="file" name="covers[]" multiple accept="image/jpeg,image/png,image/webp"
                   x-ref="fileInput" class="hidden" @change="onFiles($event.target.files)">
            <div class="grid grid-cols-3 gap-3 mt-3" x-show="previews.length > 0">
                <template x-for="(src, i) in previews" :key="i">
                    <div class="relative aspect-[2/3] rounded-xl overflow-hidden bg-[#E8DFD0]">
                        <img :src="src" class="w-full h-full object-cover">
                        <button type="button" @click="remove(i)" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-5 h-5 text-xs flex items-center justify-center">×</button>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.books.index') }}" class="btn-secondary bg-[#9C8F85] hover:bg-[#7A7068]">Batal</a>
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

async function deleteImage(bookId, imageId, btn) {
    if (!confirm('Hapus gambar ini?')) return;
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const res = await fetch(`/admin/books/${bookId}/images/${imageId}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }
    });
    if (res.ok) {
        document.getElementById('img-' + imageId)?.remove();
    }
}
</script>
@endpush
