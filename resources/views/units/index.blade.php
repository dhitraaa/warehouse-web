@extends('layouts.app')

@section('title', 'Satuan')

@section('content')
<!-- Page Header -->
<x-page-header title="Kelola Satuan">
    <x-slot:actions>
        <a href="{{ route('admin.units.create') }}" 
           class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-blue-500/10 hover:shadow-blue-500/20 transition-all duration-300 flex items-center gap-2 text-sm cursor-pointer">
            <i class="fas fa-plus"></i>
            <span>Tambah Satuan</span>
        </a>
    </x-slot:actions>
</x-page-header>

<!-- Filters and Search -->
<div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-2xl p-5 mb-6 shadow-md">
    <form action="{{ route('admin.units.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="relative w-full md:max-w-md">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                <i class="fas fa-search text-xs"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2 pl-9 pr-4 text-white text-sm placeholder-slate-500 focus:outline-none focus:border-blue-500 transition-colors duration-200"
                   placeholder="Cari satuan (nama atau simbol)...">
        </div>
        <div class="flex gap-2 w-full md:w-auto shrink-0 justify-end">
            @if(request()->filled('search'))
                <a href="{{ route('admin.units.index') }}" 
                   class="px-4 py-2 border border-slate-800 hover:bg-slate-800 text-slate-400 hover:text-white rounded-xl text-sm font-semibold transition-colors duration-200 cursor-pointer flex items-center gap-1.5">
                    Reset
                </a>
            @endif
            <button type="submit" 
                    class="bg-slate-800 hover:bg-slate-700 text-white font-semibold py-2 px-5 rounded-xl text-sm transition-colors duration-200 cursor-pointer flex items-center gap-1.5">
                Cari
            </button>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-800 bg-slate-950/30">
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Nama Satuan</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Simbol</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Jumlah Barang Aktif</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Status</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/60">
                @forelse($units as $unit)
                    <tr class="hover:bg-slate-800/20 transition-all duration-150">
                        <td class="py-4 px-6">
                            <span class="text-sm font-bold text-white block">{{ $unit->name }}</span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-500/10 border border-blue-500/20 text-xs font-bold text-blue-400 tracking-wide">
                                {{ $unit->symbol }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg bg-slate-800 text-xs font-bold text-slate-300 min-w-8">
                                {{ $unit->items_count }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            @if($unit->is_active)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-500/10 text-slate-400 border border-slate-500/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.units.edit', $unit->id) }}" 
                                   class="p-2 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition-all"
                                   title="Edit">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form action="{{ route('admin.units.destroy', $unit->id) }}" 
                                      method="POST" 
                                      class="inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus satuan ini? Tindakan ini tidak bisa dibatalkan jika disetujui.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="p-2 text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition-all cursor-pointer"
                                            title="Hapus">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-ruler-combined text-slate-700 text-4xl mb-3"></i>
                                <p class="text-sm font-semibold text-slate-400">Tidak ada satuan ditemukan</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($units->hasPages())
        <div class="px-6 py-4 border-t border-slate-800 bg-slate-950/20">
            {{ $units->links() }}
        </div>
    @endif
</div>
@endsection
