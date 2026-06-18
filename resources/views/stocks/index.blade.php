@extends('layouts.app')

@section('title', 'Monitoring Stok')

@section('content')
<!-- Page Header -->
<x-page-header title="Monitoring Stok Real-Time">
    <x-slot:actions>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20">
            <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
            Auto Update Aktif
        </span>
    </x-slot:actions>
</x-page-header>

<!-- Filters and Search -->
<div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-2xl p-5 mb-6 shadow-md">
    <form action="{{ route('admin.stocks.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Search bar -->
        <div class="relative md:col-span-2">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                <i class="fas fa-search text-xs"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2.5 pl-9 pr-4 text-white text-sm placeholder-slate-500 focus:outline-none focus:border-blue-500 transition-colors duration-200"
                   placeholder="Cari barang berdasarkan nama atau kode...">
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
                <option value="">Semua Status Stok</option>
                <option value="normal" {{ request('status') === 'normal' ? 'selected' : '' }}>Normal</option>
                <option value="low" {{ request('status') === 'low' ? 'selected' : '' }}>Stok Rendah</option>
                <option value="empty" {{ request('status') === 'empty' ? 'selected' : '' }}>Stok Habis</option>
            </select>

            @if(request()->anyFilled(['search', 'category_id', 'status']))
                <a href="{{ route('admin.stocks.index') }}" 
                   class="px-3.5 py-2.5 border border-slate-800 hover:bg-slate-800 text-slate-400 hover:text-white rounded-xl text-sm font-semibold transition-colors duration-200 cursor-pointer flex items-center justify-center"
                   title="Reset Filter">
                    <i class="fas fa-undo"></i>
                </a>
            @endif
            
            <button type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-xl text-sm transition-colors duration-200 cursor-pointer flex items-center gap-1.5 justify-center">
                Cari
            </button>
        </div>
    </form>
</div>

<!-- Stock Grid Summary -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-slate-900/40 backdrop-blur-md border border-slate-800 p-5 rounded-2xl flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
            <i class="fas fa-check-circle text-xl"></i>
        </div>
        <div>
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-widest">Normal</h3>
            <p class="text-2xl font-bold text-white mt-1">Stok Aman</p>
        </div>
    </div>
    <div class="bg-slate-900/40 backdrop-blur-md border border-slate-800 p-5 rounded-2xl flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
            <i class="fas fa-exclamation-triangle text-xl"></i>
        </div>
        <div>
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-widest">Stok Rendah</h3>
            <p class="text-2xl font-bold text-white mt-1">Perlu Restock</p>
        </div>
    </div>
    <div class="bg-slate-900/40 backdrop-blur-md border border-slate-800 p-5 rounded-2xl flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-rose-500/10 border border-rose-500/20 flex items-center justify-center text-rose-400">
            <i class="fas fa-times-circle text-xl"></i>
        </div>
        <div>
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-widest">Stok Habis</h3>
            <p class="text-2xl font-bold text-white mt-1">Kritis</p>
        </div>
    </div>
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
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Aksi Cepat</th>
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
                            <span class="text-[10px] text-slate-500 block mt-0.5">{{ $item->description ?? 'Tidak ada deskripsi.' }}</span>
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
                        <td class="py-4 px-6 text-right">
                            <a href="{{ route('admin.items.edit', $item->id) }}" 
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition-all cursor-pointer">
                                <i class="fas fa-edit"></i>
                                <span>Sesuaikan</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-cubes text-slate-700 text-4xl mb-3"></i>
                                <p class="text-sm font-semibold text-slate-400">Tidak ada barang dengan kriteria pencarian ini.</p>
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
