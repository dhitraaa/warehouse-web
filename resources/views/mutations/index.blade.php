@extends('layouts.app')

@section('title', 'Mutasi Barang')

@section('content')
<!-- Page Header -->
<x-page-header title="Monitoring Mutasi Barang">
    <x-slot:actions>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-violet-500/10 text-violet-400 border border-violet-500/20">
            <i class="fas fa-random text-xs"></i>
            Mutasi Internal Gudang
        </span>
    </x-slot:actions>
</x-page-header>

<!-- Filters and Search -->
<div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-2xl p-5 mb-6 shadow-md">
    <form action="{{ route('admin.mutations.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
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

        <!-- Filter Location -->
        <div>
            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Lokasi (Asal/Tujuan)</label>
            <input type="text" name="location" value="{{ request('location') }}"
                   class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-2 px-3 text-white text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500 transition-colors duration-200"
                   placeholder="Cari lokasi...">
        </div>

        <!-- Actions -->
        <div class="flex items-end gap-2">
            <button type="submit" 
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors duration-200 cursor-pointer flex items-center gap-1.5 justify-center">
                <i class="fas fa-filter"></i>
                <span>Filter</span>
            </button>

            @if(request()->anyFilled(['date_from', 'date_to', 'item_id', 'location']))
                <a href="{{ route('admin.mutations.index') }}" 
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
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Barang</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Kuantitas</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Alur Mutasi Lokasi</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Alasan</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Operator</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/60">
                @forelse($transactions as $transaction)
                    <tr class="hover:bg-slate-800/20 transition-all duration-150">
                        <td class="py-4 px-6">
                            <span class="text-xs text-slate-300 font-semibold block">
                                {{ $transaction->transaction_date->format('d M Y') }}
                            </span>
                            <span class="text-[10px] text-slate-500 block mt-0.5">
                                {{ $transaction->created_at->format('H:i') }} WIB
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded bg-slate-950 text-[10px] font-mono font-bold text-slate-400 border border-slate-800">
                                    {{ $transaction->item->code }}
                                </span>
                                <div>
                                    <span class="text-sm font-bold text-white block">{{ $transaction->item->name }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-violet-500/10 text-violet-400 text-xs font-bold border border-violet-500/15">
                                {{ $transaction->quantity }}
                                <span class="text-[10px] font-medium text-violet-500/70">{{ $transaction->item->unit->symbol ?? '' }}</span>
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 text-xs font-bold bg-slate-950 text-slate-300 rounded border border-slate-800">
                                    {{ $transaction->mutation->from_location ?? 'Asal' }}
                                </span>
                                <span class="text-slate-500"><i class="fas fa-arrow-right text-[10px]"></i></span>
                                <span class="px-2.5 py-1 text-xs font-bold bg-blue-500/10 text-blue-400 rounded border border-blue-500/20">
                                    {{ $transaction->mutation->to_location ?? 'Tujuan' }}
                                </span>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="text-xs text-slate-400">{{ $transaction->mutation->reason ?? '-' }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-slate-800 flex items-center justify-center text-[10px] font-bold text-blue-400 border border-slate-700">
                                    {{ strtoupper(substr($transaction->user->name ?? 'OP', 0, 2)) }}
                                </div>
                                <span class="text-xs font-semibold text-slate-300">{{ $transaction->user->name ?? '-' }}</span>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-exchange-alt text-slate-700 text-4xl mb-3"></i>
                                <p class="text-sm font-semibold text-slate-400">Tidak ada mutasi barang tercatat.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($transactions->hasPages())
        <div class="px-6 py-4 border-t border-slate-800 bg-slate-950/20">
            {{ $transactions->links() }}
        </div>
    @endif
</div>
@endsection
