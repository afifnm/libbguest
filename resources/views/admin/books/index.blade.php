@extends('layouts.admin')

@section('title', 'Manajemen Buku')

@section('content')
<div class="space-y-5" x-data="bookPage()" @keydown.escape.window="showForm = false; showDelete = false">

    {{-- Header Card --}}
    <div class="animate-rise bg-gradient-to-r from-sky-400 via-blue-500 to-cyan-400 rounded-3xl p-5 lg:p-6 text-white shadow-lg shadow-sky-400/25 flex items-center justify-between flex-wrap gap-4">
        <div class="flex items-center gap-4">
            <span class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center text-3xl animate-pop">📚</span>
            <div>
                <h1 class="text-xl lg:text-2xl font-bold" style="font-family: 'Lora', serif">Manajemen Buku</h1>
                <p class="text-sm text-white/85">{{ number_format($books->total()) }} buku di katalog</p>
            </div>
        </div>
        <button @click="openCreate()"
            class="text-sm font-bold bg-white text-teal-600 px-4 py-2.5 rounded-xl shadow-md transition-all hover:-translate-y-0.5 hover:shadow-lg active:scale-95 min-h-[44px] flex items-center gap-1.5">
            <span class="text-base">+</span> Tambah Buku
        </button>
    </div>

    {{-- Search --}}
    <form method="GET" class="animate-rise-1 flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Cari judul / pengarang..."
            class="flex-1 border border-[#D7EAF8] dark:border-[#1E3A4F] rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-[#0F2538] text-[#1E3A5F] dark:text-[#E6F4FF] focus:outline-none focus:ring-2 focus:ring-teal-400 transition-shadow">
        <button type="submit" class="bg-gradient-to-r from-sky-500 to-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-sky-400/30 active:scale-95">Cari</button>
    </form>

    {{-- Table --}}
    <div class="animate-rise-2 bg-white dark:bg-[#0F2538] rounded-2xl border border-[#D7EAF8] dark:border-[#1E3A4F] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gradient-to-r from-[#F4F9FF] to-sky-50/70 dark:from-[#071827] dark:to-[#071827]">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-[#64748B] uppercase">Buku</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-[#64748B] uppercase hidden md:table-cell">Pengarang</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-[#64748B] uppercase hidden lg:table-cell">Tahun</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-[#64748B] uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D7EAF8] dark:divide-[#1E3A4F]">
                    @forelse($books as $book)
                    <tr class="hover:bg-teal-50/40 dark:hover:bg-[#071827] transition-colors group">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @if($book->images->first())
                                <img src="{{ asset('storage/' . str_replace('.webp', '_thumb.webp', $book->images->first()->path)) }}"
                                     alt="{{ $book->title }}"
                                     class="w-10 h-14 object-cover rounded-lg shrink-0 bg-[#D7EAF8] shadow-sm group-hover:scale-105 group-hover:rotate-1 transition-transform">
                                @else
                                <div class="w-10 h-14 rounded-lg bg-gradient-to-br from-[#D7EAF8] to-sky-100 dark:from-[#1E3A4F] dark:to-[#1E3A4F] flex items-center justify-center shrink-0">
                                    <span class="text-lg">📚</span>
                                </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-medium text-[#1E3A5F] dark:text-[#E6F4FF] truncate max-w-[180px]">{{ $book->title }}</div>
                                    <div class="text-xs text-[#64748B] md:hidden">{{ $book->author }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-[#64748B] hidden md:table-cell">{{ $book->author }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell">
                            <span class="inline-flex px-2 py-0.5 rounded-lg text-xs font-semibold bg-sky-50 dark:bg-sky-900/20 text-sky-600 dark:text-sky-400">
                                {{ $book->publish_year }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            @php
                                $editPayload = [
                                    'id' => $book->id,
                                    'title' => $book->title,
                                    'author' => $book->author,
                                    'publisher' => $book->publisher,
                                    'publish_year' => $book->publish_year,
                                    'synopsis' => $book->synopsis,
                                    'images' => $book->images->map(fn ($image) => [
                                        'id' => $image->id,
                                        'thumb' => asset('storage/' . str_replace('.webp', '_thumb.webp', $image->path)),
                                        'sort_order' => $image->sort_order,
                                    ])->values()->all(),
                                ];
                            @endphp
                            <div class="flex items-center justify-end gap-1">
                                <button type="button" @click="openEdit(@js($editPayload))"
                                   class="text-xs font-semibold bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 px-3 py-1.5 rounded-lg hover:bg-amber-500 hover:text-white transition-all hover:-translate-y-0.5 active:scale-95">
                                    ✏️ Edit
                                </button>
                                <button @click="openDelete({{ $book->id }}, @js($book->title))"
                                    class="text-xs font-semibold bg-red-50 dark:bg-red-900/20 text-red-500 dark:text-red-400 px-3 py-1.5 rounded-lg hover:bg-red-500 hover:text-white transition-all hover:-translate-y-0.5 active:scale-95">
                                    🗑️ Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-12 text-center text-[#64748B]">
                            <div class="text-4xl mb-2">📭</div>
                            Belum ada buku.
                            <button @click="openCreate()" class="text-teal-500 font-semibold hover:underline ml-1">Tambah sekarang</button>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $books->links() }}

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
                 class="relative w-full max-w-2xl bg-white dark:bg-[#0F2538] rounded-3xl shadow-2xl overflow-hidden my-8">

                {{-- Modal header --}}
                <div class="bg-gradient-to-r from-sky-400 to-blue-500 px-6 py-4 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-white flex items-center gap-2" style="font-family: 'Lora', serif">
                        <span x-text="mode === 'create' ? '✨' : '✏️'"></span>
                        <span x-text="mode === 'create' ? 'Tambah Buku' : 'Edit Buku'"></span>
                    </h2>
                    <button @click="showForm = false" class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/35 text-white flex items-center justify-center transition-all hover:rotate-90 duration-300">✕</button>
                </div>

                <form method="POST" :action="formAction" enctype="multipart/form-data" class="p-6 space-y-4 max-h-[75vh] overflow-y-auto">
                    @csrf
                    <input type="hidden" name="_method" value="PUT" :disabled="mode !== 'edit'">
                    <input type="hidden" name="_modal" value="book">
                    <input type="hidden" name="_mode" :value="mode">
                    <input type="hidden" name="_id" :value="form.id">

                    <div>
                        <label class="block text-sm font-semibold text-[#1E3A5F] dark:text-[#E6F4FF] mb-1.5">Judul Buku *</label>
                        <input type="text" name="title" x-model="form.title" required class="input-field @error('title') border-red-400 ring-2 ring-red-200 @enderror">
                        @error('title')<p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-[#1E3A5F] dark:text-[#E6F4FF] mb-1.5">Pengarang *</label>
                            <input type="text" name="author" x-model="form.author" required class="input-field">
                            @error('author')<p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-[#1E3A5F] dark:text-[#E6F4FF] mb-1.5">Penerbit *</label>
                            <input type="text" name="publisher" x-model="form.publisher" required class="input-field">
                            @error('publisher')<p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#1E3A5F] dark:text-[#E6F4FF] mb-1.5">Tahun Terbit *</label>
                        <input type="number" name="publish_year" x-model="form.publish_year" min="1900" max="{{ now()->year + 1 }}" required class="input-field w-32">
                        @error('publish_year')<p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#1E3A5F] dark:text-[#E6F4FF] mb-1.5">Sinopsis</label>
                        <textarea name="synopsis" rows="3" x-model="form.synopsis" class="input-field resize-none" placeholder="Deskripsi singkat isi buku..."></textarea>
                    </div>

                    {{-- Existing covers (edit only) --}}
                    <div x-show="mode === 'edit' && form.images.length > 0" class="border-t border-[#D7EAF8] dark:border-[#1E3A4F] pt-4">
                        <label class="block text-sm font-semibold text-[#1E3A5F] dark:text-[#E6F4FF] mb-3">Cover Saat Ini</label>
                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                            <template x-for="img in form.images" :key="img.id">
                                <div class="relative group/img animate-pop">
                                    <img :src="img.thumb" class="w-full aspect-[2/3] object-cover rounded-xl bg-[#D7EAF8] shadow-sm">
                                    <span x-show="img.sort_order === 0"
                                          class="absolute bottom-0 left-0 right-0 bg-gradient-to-r from-sky-500/90 to-blue-500/90 text-white text-xs text-center py-0.5 rounded-b-xl font-semibold">
                                        Cover Utama
                                    </span>
                                    <button type="button" @click="deleteImage(img.id)"
                                        class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 text-xs opacity-0 group-hover/img:opacity-100 transition-all hover:scale-110 flex items-center justify-center shadow">
                                        ✕
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Cover upload --}}
                    <div class="border-t border-[#D7EAF8] dark:border-[#1E3A4F] pt-4">
                        <label class="block text-sm font-semibold text-[#1E3A5F] dark:text-[#E6F4FF] mb-2">
                            <span x-text="mode === 'create' ? 'Cover Buku *' : 'Tambah Cover Baru (opsional)'"></span>
                            <span class="block text-xs font-normal text-[#64748B] mt-0.5">min. 1, maks. 5 gambar · jpg/png/webp · max 2MB</span>
                        </label>

                        <div class="border-2 border-dashed border-teal-300 dark:border-teal-800 bg-teal-50/40 dark:bg-teal-900/10 rounded-2xl p-6 text-center cursor-pointer hover:border-teal-500 hover:bg-teal-50 dark:hover:bg-teal-900/20 transition-all"
                             @click="$refs.fileInput.click()"
                             @dragover.prevent @drop.prevent="onDrop($event)">
                            <div class="text-3xl mb-1 animate-bounce" style="animation-duration: 2s">📷</div>
                            <p class="text-sm text-teal-600 dark:text-teal-400 font-medium">Klik atau drag & drop gambar cover</p>
                        </div>

                        <input type="file" name="covers[]" multiple accept="image/jpeg,image/png,image/webp"
                               x-ref="fileInput" class="hidden" @change="onFiles($event.target.files)">

                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-3 mt-3" x-show="previews.length > 0">
                            <template x-for="(src, i) in previews" :key="i">
                                <div class="relative aspect-[2/3] rounded-xl overflow-hidden bg-[#D7EAF8] dark:bg-[#1E3A4F] animate-pop shadow-sm">
                                    <img :src="src" class="w-full h-full object-cover">
                                    <button type="button" @click="removePreview(i)"
                                        class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-5 h-5 text-xs flex items-center justify-center hover:scale-110 transition-transform shadow">
                                        ✕
                                    </button>
                                    <span x-show="mode === 'create' && i === 0" class="absolute bottom-0 left-0 right-0 bg-gradient-to-r from-sky-500/90 to-blue-500/90 text-white text-xs text-center py-0.5 font-semibold">
                                        Cover Utama
                                    </span>
                                </div>
                            </template>
                        </div>

                        @error('covers')<p class="mt-2 text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                        @error('covers.*')<p class="mt-2 text-xs text-red-500 font-medium">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="submit"
                            class="flex-1 bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold px-5 py-3 rounded-xl transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-sky-400/40 active:scale-95">
                            <span x-text="mode === 'create' ? '✨ Simpan Buku' : '💾 Simpan Perubahan'"></span>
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
                <h2 class="text-lg font-bold text-[#1E3A5F] dark:text-[#E6F4FF] mb-1" style="font-family: 'Lora', serif">Hapus Buku?</h2>
                <p class="text-sm text-[#64748B] mb-5">
                    Buku <strong class="text-red-500" x-text="deleteName"></strong> beserta semua covernya akan dihapus.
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
function bookPage() {
    return {
        showForm: false,
        showDelete: false,
        mode: 'create',
        base: @js(url('admin/books')),
        form: { id: null, title: '', author: '', publisher: '', publish_year: {{ now()->year }}, synopsis: '', images: [] },
        deleteUrl: '',
        deleteName: '',
        previews: [],
        files: new DataTransfer(),

        get formAction() {
            return this.mode === 'create' ? this.base : `${this.base}/${this.form.id}`;
        },
        resetUpload() {
            this.previews = [];
            this.files = new DataTransfer();
            if (this.$refs.fileInput) this.$refs.fileInput.value = '';
        },
        openCreate() {
            this.mode = 'create';
            this.form = { id: null, title: '', author: '', publisher: '', publish_year: {{ now()->year }}, synopsis: '', images: [] };
            this.resetUpload();
            this.showForm = true;
        },
        openEdit(b) {
            this.mode = 'edit';
            this.form = {
                id: b.id, title: b.title, author: b.author, publisher: b.publisher,
                publish_year: b.publish_year, synopsis: b.synopsis ?? '', images: b.images ?? [],
            };
            this.resetUpload();
            this.showForm = true;
        },
        openDelete(id, title) {
            this.deleteUrl = `${this.base}/${id}`;
            this.deleteName = title;
            this.showDelete = true;
        },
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
        removePreview(i) {
            this.previews.splice(i, 1);
            const dt = new DataTransfer();
            [...this.files.files].forEach((f, idx) => { if (idx !== i) dt.items.add(f); });
            this.files = dt;
            this.$refs.fileInput.files = this.files.files;
        },
        async deleteImage(imageId) {
            if (!confirm('Hapus gambar ini?')) return;
            const token = document.querySelector('meta[name="csrf-token"]').content;
            const res = await fetch(`${this.base}/${this.form.id}/images/${imageId}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
            });
            if (res.ok) {
                this.form.images = this.form.images.filter(img => img.id !== imageId);
            }
        },
        init() {
            @if($errors->any() && old('_modal') === 'book')
            this.mode = @js(old('_mode', 'create'));
            this.form = {
                id: @js(old('_id')),
                title: @js(old('title', '')),
                author: @js(old('author', '')),
                publisher: @js(old('publisher', '')),
                publish_year: @js(old('publish_year', now()->year)),
                synopsis: @js(old('synopsis', '')),
                images: [],
            };
            this.showForm = true;
            @endif
        },
    }
}
</script>
@endpush
