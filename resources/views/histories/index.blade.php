@extends('layouts.app')

@section('title', 'Histori Inventaris')

@section('content')
<!-- Page Header -->
<x-page-header title="Kartu Stok & Histori Inventaris">
    <x-slot:actions>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20">
            <i class="fas fa-history text-xs"></i>
            Ledger Stok Gudang
        </span>
    </x-slot:actions>
</x-page-header>

<!-- Filters and Search -->
<div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-2xl p-5 mb-6 shadow-md">
    <form action="{{ route('admin.histories.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <!-- Date From -->
        <div>
            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Tanggal Mulai</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2 px-3 text-white text-sm focus:outline-none focus:border-blue-500 transition-colors duration-200">
        </div>

        <!-- Date To -->
        <div>
            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Tanggal Akhir</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2 px-3 text-white text-sm focus:outline-none focus:border-blue-500 transition-colors duration-200">
        </div>

        <!-- Filter Item -->
        <div>
            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Pilih Barang</label>
            <select name="item_id" 
                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2 px-3 text-slate-300 text-sm focus:outline-none focus:border-blue-500 transition-colors duration-200">
                <option value="">Semua Barang</option>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" {{ request('item_id') == $item->id ? 'selected' : '' }}>
                        [{{ $item->code }}] {{ $item->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Filter Type -->
        <div>
            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Tipe Log</label>
            <select name="type" 
                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2 px-3 text-slate-300 text-sm focus:outline-none focus:border-blue-500 transition-colors duration-200">
                <option value="">Semua Tipe</option>
                <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Barang Masuk</option>
                <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Barang Keluar</option>
                <option value="mutation" {{ request('type') === 'mutation' ? 'selected' : '' }}>Mutasi</option>
                <option value="adjust" {{ request('type') === 'adjust' ? 'selected' : '' }}>Penyesuaian</option>
            </select>
        </div>

        <!-- Actions -->
        <div class="flex items-end gap-2">
            <button type="submit" 
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors duration-200 cursor-pointer flex items-center gap-1.5 justify-center">
                <i class="fas fa-filter"></i>
                <span>Filter</span>
            </button>

            @if(request()->anyFilled(['date_from', 'date_to', 'item_id', 'type']))
                <a href="{{ route('admin.histories.index') }}" 
                   class="px-3.5 py-2.5 border border-slate-800 hover:bg-slate-800 text-slate-400 hover:text-white rounded-xl text-sm font-semibold transition-colors duration-200 cursor-pointer flex items-center justify-center"
                   title="Reset Filter">
                    <i class="fas fa-undo"></i>
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-800 bg-slate-950/30">
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Waktu</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Barang</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Jenis</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Stok Awal</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Perubahan</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Stok Akhir</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Operator</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Catatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/60">
                @forelse($histories as $history)
                    <tr class="hover:bg-slate-800/20 transition-all duration-150">
                        <td class="py-4 px-6">
                            <span class="text-xs text-slate-300 font-semibold block">
                                {{ $history->created_at->format('d M Y') }}
                            </span>
                            <span class="text-[10px] text-slate-500 block mt-0.5">
                                {{ $history->created_at->format('H:i') }} WIB
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded bg-slate-950 text-[10px] font-mono font-bold text-slate-400 border border-slate-800">
                                    {{ $history->item->code ?? '-' }}
                                </span>
                                <div>
                                    <span class="text-sm font-bold text-white block">{{ $history->item->name ?? '-' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            @php
                                $badgeColor = match($history->type) {
                                    'in'       => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                    'out'      => 'bg-rose-500/10 text-rose-400 border border-rose-500/20',
                                    'mutation' => 'bg-violet-500/10 text-violet-400 border border-violet-500/20',
                                    default    => 'bg-slate-500/10 text-slate-400 border border-slate-500/20'
                                };
                                $labelText = match($history->type) {
                                    'in'       => 'Masuk',
                                    'out'      => 'Keluar',
                                    'mutation' => 'Mutasi',
                                    default    => 'Penyesuaian'
                                };
                            @endphp
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $badgeColor }}">
                                {{ $labelText }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <span class="text-xs font-bold text-slate-400">{{ $history->quantity_before }}</span>
                            <span class="text-[10px] text-slate-500 ml-0.5">{{ $history->item->unit->symbol ?? '' }}</span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            @if($history->quantity_change > 0)
                                <span class="text-xs font-extrabold text-emerald-400">+{{ $history->quantity_change }}</span>
                            @elseif($history->quantity_change < 0)
                                <span class="text-xs font-extrabold text-rose-400">{{ $history->quantity_change }}</span>
                            @else
                                <span class="text-xs font-bold text-slate-400">0</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-center font-bold">
                            <span class="text-xs text-white">{{ $history->quantity_after }}</span>
                            <span class="text-[10px] text-slate-400 ml-0.5 font-medium">{{ $history->item->unit->symbol ?? '' }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-2">
                                <div class="w-5 h-5 rounded-full bg-slate-800 flex items-center justify-center text-[9px] font-bold text-blue-400 border border-slate-700">
                                    {{ strtoupper(substr($history->user->name ?? 'OP', 0, 2)) }}
                                </div>
                                <span class="text-xs font-semibold text-slate-300">{{ $history->user->name ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="text-xs text-slate-400 italic">{{ $history->note ?? '-' }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-history text-slate-700 text-4xl mb-3"></i>
                                <p class="text-sm font-semibold text-slate-400">Belum ada riwayat aktivitas inventaris.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($histories->hasPages())
        <div class="px-6 py-4 border-t border-slate-800 bg-slate-950/20">
            {{ $histories->links() }}
        </div>
    @endif
</div>
@endsection
