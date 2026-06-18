@extends('layouts.app')

@section('title', 'Laporan Stok Barang')

@section('content')
<!-- Page Header -->
<x-page-header title="Laporan Stok Barang Aktif">
    <x-slot:breadcrumbs>
        <li class="inline-flex items-center">
            <i class="fas fa-chevron-right text-[10px] mx-1 text-slate-600"></i>
            <a href="{{ route('admin.reports.index') }}" class="hover:text-white transition-colors duration-200">Laporan</a>
        </li>
        <li class="inline-flex items-center">
            <i class="fas fa-chevron-right text-[10px] mx-1 text-slate-600"></i>
            <span class="text-slate-500">Tinjau Stok Barang</span>
        </li>
    </x-slot:breadcrumbs>
    <x-slot:actions>
        <a href="{{ route('admin.reports.export', array_filter(['type' => 'pdf', 'report' => 'stock', 'category_id' => $category_id])) }}"
           class="bg-rose-600 hover:bg-rose-700 text-white font-bold py-2 px-4 rounded-xl text-xs shadow-lg shadow-rose-600/10 hover:shadow-rose-600/20 transition-all flex items-center gap-2 cursor-pointer">
            <i class="fas fa-file-pdf"></i>
            <span>Unduh PDF</span>
        </a>
        <a href="{{ route('admin.reports.export', array_filter(['type' => 'excel', 'report' => 'stock', 'category_id' => $category_id])) }}"
           class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-xl text-xs shadow-lg shadow-emerald-600/10 hover:shadow-emerald-600/20 transition-all flex items-center gap-2 cursor-pointer">
            <i class="fas fa-file-excel"></i>
            <span>Unduh CSV</span>
        </a>
    </x-slot:actions>
</x-page-header>

<!-- Filter Panel & Stats Summary -->
<div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mb-8">
    <!-- Filter Adjuster -->
    <div class="lg:col-span-2 bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl p-5 shadow-md flex items-center">
        <form action="{{ route('admin.reports.stock') }}" method="GET" class="w-full grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Filter Kategori</label>
                <select name="category_id"
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2.5 px-3 text-slate-300 text-xs focus:outline-none focus:border-blue-500 transition-colors">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl text-xs transition-colors cursor-pointer flex items-center justify-center gap-1.5">
                    <i class="fas fa-sync"></i>
                    <span>Perbarui</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Quick Stats -->
    <div class="bg-slate-900/40 backdrop-blur-md border border-slate-800 p-5 rounded-3xl flex items-center gap-4 shadow-md">
        <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400 shrink-0">
            <i class="fas fa-boxes"></i>
        </div>
        <div>
            <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Total Barang</h3>
            <p class="text-xl font-bold text-white mt-0.5">{{ number_format($total_items) }}</p>
        </div>
    </div>
    <div class="bg-slate-900/40 backdrop-blur-md border border-slate-800 p-5 rounded-3xl flex items-center gap-4 shadow-md">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 shrink-0">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div>
            <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Stok Rendah</h3>
            <p class="text-xl font-bold text-white mt-0.5">{{ number_format($low_stock_count) }}</p>
        </div>
    </div>
    <div class="bg-slate-900/40 backdrop-blur-md border border-slate-800 p-5 rounded-3xl flex items-center gap-4 shadow-md">
        <div class="w-10 h-10 rounded-xl bg-rose-500/10 border border-rose-500/20 flex items-center justify-center text-rose-400 shrink-0">
            <i class="fas fa-times-circle"></i>
        </div>
        <div>
            <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Stok Habis</h3>
            <p class="text-xl font-bold text-white mt-0.5">{{ number_format($out_of_stock_count) }}</p>
        </div>
    </div>
</div>

<!-- Preview Table Card -->
<div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
    <div class="p-6 border-b border-slate-800 bg-slate-950/20 flex items-center justify-between">
        <h3 class="text-sm font-bold text-white">Data Stok Aktual Barang</h3>
        <span class="text-xs text-slate-400">Per {{ now()->format('d M Y, H:i') }} WIB</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-800 bg-slate-950/30">
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Kode</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Nama Barang</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Kategori</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Satuan</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Stok Saat Ini</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Minimum Stok</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/60 text-xs">
                @forelse($items as $item)
                    <tr class="hover:bg-slate-800/10 transition-colors">
                        <td class="py-3 px-6 font-mono font-bold text-slate-400">{{ $item->code }}</td>
                        <td class="py-3 px-6 text-white font-semibold">{{ $item->name }}</td>
                        <td class="py-3 px-6 text-slate-400">{{ $item->category->name ?? '-' }}</td>
                        <td class="py-3 px-6 text-slate-400 text-center">{{ $item->unit->symbol ?? '-' }}</td>
                        <td class="py-3 px-6 text-white font-bold text-center">{{ $item->current_stock }}</td>
                        <td class="py-3 px-6 text-slate-400 text-center">{{ $item->minimum_stock }}</td>
                        <td class="py-3 px-6 text-center">
                            <x-badge-stock :quantity="$item->current_stock" :minimum="$item->minimum_stock" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-boxes text-slate-700 text-3xl mb-3"></i>
                                <p class="text-sm font-semibold text-slate-400">Tidak ada data barang aktif ditemukan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
