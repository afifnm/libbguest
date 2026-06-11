@extends('layouts.admin')

@section('title', 'Preview Import Siswa')

@section('content')
<div class="max-w-2xl space-y-5">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.students.index') }}" class="text-[#9C8F85] hover:text-[#8B5E3C] transition-colors">←</a>
        <h1 class="text-xl font-bold text-[#8B5E3C] dark:text-[#C8A27A]" style="font-family: 'Lora', serif">Preview Import</h1>
    </div>

    <div class="bg-white dark:bg-[#292524] rounded-2xl border border-[#E8DFD0] dark:border-[#3A3530] p-5">
        <div class="flex flex-wrap gap-4 mb-4 text-sm">
            <span class="text-[#9C8F85]">Total baris: <strong class="text-[#3F3A34] dark:text-[#E7E0D6]">{{ $totalRows }}</strong></span>
            <span class="text-[#9C8F85]">Mode: <strong class="text-[#8B5E3C]">{{ $mode === 'skip' ? 'Lewati Duplikat' : 'Perbarui Duplikat' }}</strong></span>
            <span class="text-[#9C8F85]">Preview 10 baris pertama:</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#FAF6EF] dark:bg-[#1C1917]">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#9C8F85] uppercase">Nama</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#9C8F85] uppercase">NIS</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#9C8F85] uppercase">Thn Masuk</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#9C8F85] uppercase">Jurusan</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#9C8F85] uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8DFD0] dark:divide-[#3A3530]">
                    @foreach($preview as $row)
                    <tr class="{{ count($row['rowErrors']) ? 'bg-red-50 dark:bg-red-900/10' : '' }}">
                        <td class="px-3 py-2 text-[#3F3A34] dark:text-[#E7E0D6]">{{ $row['name'] ?: '—' }}</td>
                        <td class="px-3 py-2 text-[#9C8F85]">{{ $row['nis'] }}</td>
                        <td class="px-3 py-2 text-[#9C8F85]">{{ $row['entryYear'] }}</td>
                        <td class="px-3 py-2 text-[#9C8F85]">{{ $row['major'] }}</td>
                        <td class="px-3 py-2">
                            @if(count($row['rowErrors']))
                            <span class="text-red-500 text-xs">{{ implode(', ', $row['rowErrors']) }}</span>
                            @else
                            <span class="text-[#5B7553] text-xs">✓ OK</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex gap-3">
        <form method="POST" action="{{ route('admin.students.import.confirm') }}">
            @csrf
            <input type="hidden" name="path" value="{{ $path }}">
            <input type="hidden" name="mode" value="{{ $mode }}">
            <button type="submit" class="btn-primary">
                ✓ Konfirmasi & Import {{ $totalRows }} Baris
            </button>
        </form>
        <a href="{{ route('admin.students.index') }}" class="btn-secondary bg-[#9C8F85] hover:bg-[#7A7068]">Batal</a>
    </div>
</div>
@endsection
