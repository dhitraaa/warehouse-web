@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<!-- Page Header -->
<x-page-header title="Edit Barang" :breadcrumbs="[
    'Barang' => route('admin.items.index'),
    'Edit' => null,
]" />

<div class="max-w-3xl bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl p-8 shadow-xl relative overflow-hidden">
    <!-- Top accent color strip -->
    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-blue-500 to-indigo-600"></div>

    <form action="{{ route('admin.items.update', $item->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="code" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Kode Barang</label>
                <input type="text" name="code" id="code" value="{{ old('code', $item->code) }}" required
                       class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 px-4 text-white text-sm focus:outline-none focus:border-blue-500 transition-all duration-200"
                       placeholder="Contoh: BRG-001">
            </div>

            <div>
                <label for="name" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Nama Barang</label>
                <input type="text" name="name" id="name" value="{{ old('name', $item->name) }}" required
                       class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 px-4 text-white text-sm focus:outline-none focus:border-blue-500 transition-all duration-200"
                       placeholder="Contoh: Laptop Asus ROG">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label for="category_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Kategori</label>
                <select name="category_id" id="category_id" required
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 px-3 text-slate-300 text-sm focus:outline-none focus:border-blue-500 transition-colors duration-200">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="unit_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Satuan</label>
                <select name="unit_id" id="unit_id" required
                        class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 px-3 text-slate-300 text-sm focus:outline-none focus:border-blue-500 transition-colors duration-200">
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}" {{ old('unit_id', $item->unit_id) == $unit->id ? 'selected' : '' }}>
                            {{ $unit->name }} ({{ $unit->symbol }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="minimum_stock" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Minimum Stok</label>
                <input type="number" name="minimum_stock" id="minimum_stock" value="{{ old('minimum_stock', $item->minimum_stock) }}" required min="0"
                       class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 px-4 text-white text-sm focus:outline-none focus:border-blue-500 transition-all duration-200"
                       placeholder="Contoh: 5">
            </div>
        </div>

        <div>
            <label for="description" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Deskripsi Barang</label>
            <textarea name="description" id="description" rows="4"
                      class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 px-4 text-white text-sm focus:outline-none focus:border-blue-500 transition-all duration-200 resize-none"
                      placeholder="Masukkan detail spesifikasi barang...">{{ old('description', $item->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Status Barang</label>
            <div class="flex items-center gap-6 mt-3">
                <label class="inline-flex items-center cursor-pointer select-none">
                    <input type="radio" name="is_active" value="1" {{ $item->is_active ? 'checked' : '' }} class="sr-only peer">
                    <span class="px-4 py-2 text-xs font-bold border border-slate-800 rounded-xl peer-checked:bg-emerald-500/10 peer-checked:text-emerald-400 peer-checked:border-emerald-500/30 text-slate-400 transition-all">
                        <i class="fas fa-check mr-1.5 text-[10px]"></i>Aktif
                    </span>
                </label>
                <label class="inline-flex items-center cursor-pointer select-none">
                    <input type="radio" name="is_active" value="0" {{ !$item->is_active ? 'checked' : '' }} class="sr-only peer">
                    <span class="px-4 py-2 text-xs font-bold border border-slate-800 rounded-xl peer-checked:bg-slate-500/10 peer-checked:text-slate-300 peer-checked:border-slate-500/30 text-slate-400 transition-all">
                        <i class="fas fa-ban mr-1.5 text-[10px]"></i>Tidak Aktif
                    </span>
                </label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('admin.items.index') }}"
               class="px-5 py-3 border border-slate-800 hover:bg-slate-800/50 text-slate-400 hover:text-white rounded-xl text-sm font-semibold transition-colors duration-200 cursor-pointer">
                Batal
            </a>
            <button type="submit"
                    class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-blue-500/10 transition-all duration-300 transform active:scale-[0.98] cursor-pointer">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
