@extends('layouts.app')

@section('title', 'Laporan Barang Masuk')

@section('content')
<!-- Page Header -->
<x-page-header title="Laporan Barang Masuk">
    <x-slot:breadcrumbs>
        <li class="inline-flex items-center">
            <i class="fas fa-chevron-right text-[10px] mx-1 text-slate-600"></i>
            <a href="{{ route('admin.reports.index') }}" class="hover:text-white transition-colors duration-200">Laporan</a>
        </li>
        <li class="inline-flex items-center">
            <i class="fas fa-chevron-right text-[10px] mx-1 text-slate-600"></i>
            <span class="text-slate-500">Tinjau Barang Masuk</span>
        </li>
    </x-slot:breadcrumbs>
    <x-slot:actions>
        <a href="{{ route('admin.reports.export', ['type' => 'pdf', 'report' => 'goods-in', 'date_from' => $date_from, 'date_to' => $date_to]) }}"
           class="bg-rose-600 hover:bg-rose-700 text-white font-bold py-2 px-4 rounded-xl text-xs shadow-lg shadow-rose-600/10 hover:shadow-rose-600/20 transition-all flex items-center gap-2 cursor-pointer">
            <i class="fas fa-file-pdf"></i>
            <span>Unduh PDF</span>
        </a>
        <a href="{{ route('admin.reports.export', ['type' => 'excel', 'report' => 'goods-in', 'date_from' => $date_from, 'date_to' => $date_to]) }}"
           class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-xl text-xs shadow-lg shadow-emerald-600/10 hover:shadow-emerald-600/20 transition-all flex items-center gap-2 cursor-pointer">
            <i class="fas fa-file-excel"></i>
            <span>Unduh CSV</span>
        </a>
    </x-slot:actions>
</x-page-header>

<!-- Filter Panel & Stats Summary -->
<div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
    <!-- Filter Adjuster -->
    <div class="lg:col-span-2 bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl p-5 shadow-md flex items-center">
        <form action="{{ route('admin.reports.goods-in') }}" method="GET" class="w-full grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Tanggal Awal</label>
                <input type="date" name="date_from" value="{{ $date_from }}"
                       class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2 px-3 text-white text-xs focus:outline-none focus:border-blue-500 transition-colors">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Tanggal Akhir</label>
                <input type="date" name="date_to" value="{{ $date_to }}"
                       class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2 px-3 text-white text-xs focus:outline-none focus:border-blue-500 transition-colors">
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
        <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400">
            <i class="fas fa-list-check"></i>
        </div>
        <div>
            <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Penerimaan</h3>
            <p class="text-xl font-bold text-white mt-0.5">{{ number_format($total_transactions) }} Transaksi</p>
        </div>
    </div>
    <div class="bg-slate-900/40 backdrop-blur-md border border-slate-800 p-5 rounded-3xl flex items-center gap-4 shadow-md">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
            <i class="fas fa-box-open"></i>
        </div>
        <div>
            <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Total Qty</h3>
            <p class="text-xl font-bold text-white mt-0.5">{{ number_format($total_quantity) }} unit</p>
        </div>
    </div>
</div>

<!-- Preview Table Card -->
<div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
    <div class="p-6 border-b border-slate-800 bg-slate-950/20 flex items-center justify-between">
        <h3 class="text-sm font-bold text-white">Tinjauan Data ({{ \Carbon\Carbon::parse($date_from)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($date_to)->format('d M Y') }})</h3>
        <span class="text-xs text-slate-400">Tampilan Cetak Laporan</span>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-800 bg-slate-950/30">
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Kode Barang</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Nama Barang</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Kategori</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Satuan</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Jumlah</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Operator</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Catatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/60 text-xs">
                @forelse($transactions as $t)
                    <tr class="hover:bg-slate-800/10 transition-colors">
                        <td class="py-3 px-6 text-slate-300">{{ $t->transaction_date->format('d M Y') }}</td>
                        <td class="py-3 px-6 font-mono font-bold text-slate-400">{{ $t->item->code }}</td>
                        <td class="py-3 px-6 text-white font-semibold">{{ $t->item->name }}</td>
                        <td class="py-3 px-6 text-slate-400">{{ $t->item->category->name ?? '-' }}</td>
                        <td class="py-3 px-6 text-slate-400 text-center">{{ $t->item->unit->symbol ?? '-' }}</td>
                        <td class="py-3 px-6 text-emerald-400 font-bold text-center">+{{ $t->quantity }}</td>
                        <td class="py-3 px-6 text-slate-300 font-medium">{{ $t->user->name ?? '-' }}</td>
                        <td class="py-3 px-6 text-slate-400 italic">{{ $t->note ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-file-excel text-slate-700 text-3xl mb-3"></i>
                                <p class="text-sm font-semibold text-slate-400">Tidak ada transaksi barang masuk di periode ini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
