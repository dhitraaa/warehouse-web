@extends('layouts.app')

@section('title', 'Barang')

@section('content')
<!-- Page Header -->
<x-page-header title="Kelola Barang">
    <x-slot:actions>
        <a href="{{ route('admin.items.create') }}" 
           class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-blue-500/10 hover:shadow-blue-500/20 transition-all duration-300 flex items-center gap-2 text-sm cursor-pointer">
            <i class="fas fa-plus"></i>
            <span>Tambah Barang</span>
        </a>
    </x-slot:actions>
</x-page-header>

<!-- Filters and Search -->
<div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-2xl p-5 mb-6 shadow-md">
    <form action="{{ route('admin.items.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Search bar -->
        <div class="relative md:col-span-2">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                <i class="fas fa-search text-xs"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2.5 pl-9 pr-4 text-white text-sm placeholder-slate-500 focus:outline-none focus:border-blue-500 transition-colors duration-200"
                   placeholder="Cari barang (nama atau kode)...">
        </div>

        <!-- Filter Category -->
        <div>
            <select name="category_id" 
                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2.5 px-3 text-slate-300 text-sm focus:outline-none focus:border-blue-500 transition-colors duration-200">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Filter Status & Action Buttons -->
        <div class="flex gap-2">
            <select name="status" 
                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2.5 px-3 text-slate-300 text-sm focus:outline-none focus:border-blue-500 transition-colors duration-200">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>

            @if(request()->anyFilled(['search', 'category_id', 'status']))
                <a href="{{ route('admin.items.index') }}" 
                   class="px-3.5 py-2.5 border border-slate-800 hover:bg-slate-800 text-slate-400 hover:text-white rounded-xl text-sm font-semibold transition-colors duration-200 cursor-pointer flex items-center justify-center"
                   title="Reset Filter">
                    <i class="fas fa-undo"></i>
                </a>
            @endif
            
            <button type="submit" 
                    class="bg-slate-800 hover:bg-slate-700 text-white font-semibold py-2.5 px-5 rounded-xl text-sm transition-colors duration-200 cursor-pointer flex items-center gap-1.5 justify-center">
                Filter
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
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Kode</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Nama Barang</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Kategori</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Stok Saat Ini</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Minimum Stok</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Status Stok</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Status</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/60">
                @forelse($items as $item)
                    <tr class="hover:bg-slate-800/20 transition-all duration-150">
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center justify-center px-2.5 py-1 rounded bg-slate-950 text-xs font-mono font-bold text-slate-300 border border-slate-800">
                                {{ $item->code }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="text-sm font-bold text-white block">{{ $item->name }}</span>
                            <span class="text-[10px] text-slate-500 block mt-0.5 truncate max-w-xs">{{ $item->description ?? 'Tidak ada deskripsi.' }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="text-xs text-slate-300 font-semibold block">{{ $item->category->name ?? '-' }}</span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <span class="text-sm font-extrabold text-white">{{ $item->current_stock }}</span>
                            <span class="text-[10px] text-slate-400 font-semibold ml-0.5">{{ $item->unit->symbol ?? '' }}</span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <span class="text-xs font-bold text-slate-400">{{ $item->minimum_stock }}</span>
                            <span class="text-[10px] text-slate-500 ml-0.5">{{ $item->unit->symbol ?? '' }}</span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <x-badge-stock :quantity="$item->current_stock" :minimum="$item->minimum_stock" />
                        </td>
                        <td class="py-4 px-6 text-center">
                            @if($item->is_active)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-500/10 text-slate-400 border border-slate-500/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>Tidak Aktif
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.items.edit', $item->id) }}" 
                                   class="p-2 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition-all"
                                   title="Edit">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form action="{{ route('admin.items.destroy', $item->id) }}" 
                                      method="POST" 
                                      class="inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini? Jika barang memiliki histori transaksi, barang akan dinonaktifkan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="p-2 text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition-all cursor-pointer"
                                            title="Hapus / Nonaktifkan">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-box text-slate-700 text-4xl mb-3"></i>
                                <p class="text-sm font-semibold text-slate-400">Tidak ada barang ditemukan</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($items->hasPages())
        <div class="px-6 py-4 border-t border-slate-800 bg-slate-950/20">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection
