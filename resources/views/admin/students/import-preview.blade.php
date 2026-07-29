@extends('layouts.admin')

@section('title', 'Preview Import Siswa')

@section('content')
<div class="max-w-2xl space-y-5">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.students.index') }}" class="text-[#64748B] hover:text-[#0284C7] transition-colors">←</a>
        <h1 class="text-xl font-bold text-[#0284C7] dark:text-[#7DD3FC]" style="font-family: 'Lora', serif">Preview Import</h1>
    </div>

    <div class="bg-white dark:bg-[#0F2538] rounded-2xl border border-[#D7EAF8] dark:border-[#1E3A4F] p-5">
        <div class="flex flex-wrap gap-4 mb-4 text-sm">
            <span class="text-[#64748B]">Total baris: <strong class="text-[#1E3A5F] dark:text-[#E6F4FF]">{{ $totalRows }}</strong></span>
            <span class="text-[#64748B]">Mode: <strong class="text-[#0284C7]">{{ $mode === 'skip' ? 'Lewati Duplikat' : 'Perbarui Duplikat' }}</strong></span>
            <span class="text-[#64748B]">Preview 10 baris pertama:</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#F4F9FF] dark:bg-[#071827]">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#64748B] uppercase">NIS</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#64748B] uppercase">Nama</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#64748B] uppercase">Thn Masuk</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#64748B] uppercase">Jurusan</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#64748B] uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D7EAF8] dark:divide-[#1E3A4F]">
                    @foreach($preview as $row)
                    <tr class="{{ count($row['rowErrors']) ? 'bg-red-50 dark:bg-red-900/10' : '' }}">
                        <td class="px-3 py-2 text-[#64748B]">{{ $row['nis'] }}</td>
                        <td class="px-3 py-2 text-[#1E3A5F] dark:text-[#E6F4FF]">{{ $row['name'] ?: '—' }}</td>
                        <td class="px-3 py-2 text-[#64748B]">{{ $row['entryYear'] }}</td>
                        <td class="px-3 py-2 text-[#64748B]">{{ $row['major'] }}</td>
                        <td class="px-3 py-2">
                            @if(count($row['rowErrors']))
                            <span class="text-red-500 text-xs">{{ implode(', ', $row['rowErrors']) }}</span>
                            @else
                            <span class="text-[#0EA5E9] text-xs">✓ OK</span>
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
        <a href="{{ route('admin.students.index') }}" class="btn-secondary bg-[#64748B] hover:bg-[#7A7068]">Batal</a>
    </div>
</div>
@endsection
