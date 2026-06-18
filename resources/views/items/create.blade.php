@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<!-- Page Header -->
<x-page-header title="Tambah Barang Baru" :breadcrumbs="[
    'Barang' => route('admin.items.index'),
    'Tambah' => null,
]" />

<div class="max-w-3xl bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl p-8 shadow-xl relative overflow-hidden">
    <!-- Top accent color strip -->
    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-blue-500 to-indigo-600"></div>

    <form action="{{ route('admin.items.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="code" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Kode Barang</label>
                <input type="text" name="code" id="code" value="{{ old('code') }}" required autofocus
                       class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 px-4 text-white text-sm focus:outline-none focus:border-blue-500 transition-all duration-200"
                       placeholder="Contoh: BRG-001">
            </div>

            <div>
                <label for="name" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Nama Barang</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                       class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 px-4 text-white text-sm focus:outline-none focus:border-blue-500 transition-all duration-200"
                       placeholder="Contoh: Laptop Asus ROG">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label for="category_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Kategori</label>
                <select name="category_id" id="category_id" required
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 px-3 text-slate-300 text-sm focus:outline-none focus:border-blue-500 transition-colors duration-200">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="unit_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Satuan</label>
                <select name="unit_id" id="unit_id" required
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 px-3 text-slate-300 text-sm focus:outline-none focus:border-blue-500 transition-colors duration-200">
                    <option value="">Pilih Satuan</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                            {{ $unit->name }} ({{ $unit->symbol }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="minimum_stock" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Minimum Stok</label>
                <input type="number" name="minimum_stock" id="minimum_stock" value="{{ old('minimum_stock', 5) }}" required min="0"
                       class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 px-4 text-white text-sm focus:outline-none focus:border-blue-500 transition-all duration-200"
                       placeholder="Contoh: 5">
            </div>
        </div>

        <div>
            <label for="description" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Deskripsi Barang</label>
            <textarea name="description" id="description" rows="4"
                      class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 px-4 text-white text-sm focus:outline-none focus:border-blue-500 transition-all duration-200 resize-none"
                      placeholder="Masukkan detail spesifikasi barang, nomor rak, dll...">{{ old('description') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('admin.items.index') }}"
               class="px-5 py-3 border border-slate-800 hover:bg-slate-800/50 text-slate-400 hover:text-white rounded-xl text-sm font-semibold transition-colors duration-200 cursor-pointer">
                Batal
            </a>
            <button type="submit"
                    class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-blue-500/10 transition-all duration-300 transform active:scale-[0.98] cursor-pointer">
                Simpan Barang
            </button>
        </div>
    </form>
</div>
@endsection
