@extends('layouts.app')

@section('title', 'Laporan Inventaris')

@section('content')
<!-- Page Header -->
<x-page-header title="Pusat Laporan & Ekspor">
    <x-slot:actions>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20">
            <i class="fas fa-file-invoice text-xs"></i>
            Ekspor PDF & Excel (CSV)
        </span>
    </x-slot:actions>
</x-page-header>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <!-- Card 1: Barang Masuk -->
    <div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl p-6 shadow-xl flex flex-col justify-between hover:border-slate-700 transition-all duration-300">
        <div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 mb-5">
                <i class="fas fa-arrow-down text-xl"></i>
            </div>
            <h2 class="text-xl font-bold text-white mb-2">Laporan Barang Masuk</h2>
            <p class="text-xs text-slate-400 leading-relaxed mb-6">
                Menampilkan rekapitulasi data barang yang masuk ke gudang dalam rentang waktu tertentu, lengkap dengan volume barang, operator, dan catatan penerimaan.
            </p>
        </div>

        <form action="{{ route('admin.reports.goods-in') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Mulai Tanggal</label>
                    <input type="date" name="date_from" required value="{{ now()->startOfMonth()->format('Y-m-d') }}"
                           class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2 px-3 text-white text-xs focus:outline-none focus:border-blue-500 transition-colors">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Sampai Tanggal</label>
                    <input type="date" name="date_to" required value="{{ now()->format('Y-m-d') }}"
                           class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2 px-3 text-white text-xs focus:outline-none focus:border-blue-500 transition-colors">
                </div>
            </div>
            <button type="submit" class="w-full bg-slate-800 hover:bg-emerald-600 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer">
                <i class="fas fa-eye text-xs"></i>
                <span>Tinjau Laporan</span>
            </button>
        </form>
    </div>

    <!-- Card 2: Barang Keluar -->
    <div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl p-6 shadow-xl flex flex-col justify-between hover:border-slate-700 transition-all duration-300">
        <div>
            <div class="w-12 h-12 rounded-2xl bg-rose-500/10 border border-rose-500/20 flex items-center justify-center text-rose-400 mb-5">
                <i class="fas fa-arrow-up text-xl"></i>
            </div>
            <h2 class="text-xl font-bold text-white mb-2">Laporan Barang Keluar</h2>
            <p class="text-xs text-slate-400 leading-relaxed mb-6">
                Menampilkan rekapitulasi data pengeluaran barang dari gudang, mendata kuantitas barang keluar, operator pengirim, dan tujuan pengiriman/catatan logistik.
            </p>
        </div>

        <form action="{{ route('admin.reports.goods-out') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Mulai Tanggal</label>
                    <input type="date" name="date_from" required value="{{ now()->startOfMonth()->format('Y-m-d') }}"
                           class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2 px-3 text-white text-xs focus:outline-none focus:border-blue-500 transition-colors">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Sampai Tanggal</label>
                    <input type="date" name="date_to" required value="{{ now()->format('Y-m-d') }}"
                           class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2 px-3 text-white text-xs focus:outline-none focus:border-blue-500 transition-colors">
                </div>
            </div>
            <button type="submit" class="w-full bg-slate-800 hover:bg-rose-600 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer">
                <i class="fas fa-eye text-xs"></i>
                <span>Tinjau Laporan</span>
            </button>
        </form>
    </div>

    <!-- Card 3: Status & Stok Barang -->
    <div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl p-6 shadow-xl flex flex-col justify-between hover:border-slate-700 transition-all duration-300">
        <div>
            <div class="w-12 h-12 rounded-2xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400 mb-5">
                <i class="fas fa-cubes text-xl"></i>
            </div>
            <h2 class="text-xl font-bold text-white mb-2">Laporan Stok Barang</h2>
            <p class="text-xs text-slate-400 leading-relaxed mb-6">
                Melihat rincian status stok aktual untuk setiap item barang aktif. Mengelompokkan status barang aman, menipis (rendah), dan habis untuk mempercepat restock.
            </p>
        </div>

        <form action="{{ route('admin.reports.stock') }}" method="GET" class="space-y-4">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Berdasarkan Kategori</label>
                <select name="category_id"
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2.5 px-3 text-slate-300 text-xs focus:outline-none focus:border-blue-500 transition-colors">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="w-full bg-slate-800 hover:bg-blue-600 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer">
                <i class="fas fa-eye text-xs"></i>
                <span>Tinjau Laporan</span>
            </button>
        </form>
    </div>

    <!-- Card 4: Ledger & Histori Logistik -->
    <div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl p-6 shadow-xl flex flex-col justify-between hover:border-slate-700 transition-all duration-300">
        <div>
            <div class="w-12 h-12 rounded-2xl bg-violet-500/10 border border-violet-500/20 flex items-center justify-center text-violet-400 mb-5">
                <i class="fas fa-history text-xl"></i>
            </div>
            <h2 class="text-xl font-bold text-white mb-2">Laporan Ledger Inventaris</h2>
            <p class="text-xs text-slate-400 leading-relaxed mb-6">
                Menyajikan histori log mutasi lengkap yang merekam status awal, nominal perubahan stok, dan status akhir stok per barang sebagai audit trail inventaris.
            </p>
        </div>

        <form action="{{ route('admin.reports.history') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Mulai Tanggal</label>
                    <input type="date" name="date_from" required value="{{ now()->startOfMonth()->format('Y-m-d') }}"
                           class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2 px-3 text-white text-xs focus:outline-none focus:border-blue-500 transition-colors">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Sampai Tanggal</label>
                    <input type="date" name="date_to" required value="{{ now()->format('Y-m-d') }}"
                           class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2 px-3 text-white text-xs focus:outline-none focus:border-blue-500 transition-colors">
                </div>
            </div>
            <button type="submit" class="w-full bg-slate-800 hover:bg-violet-600 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer">
                <i class="fas fa-eye text-xs"></i>
                <span>Tinjau Laporan</span>
            </button>
        </form>
    </div>
</div>
@endsection
