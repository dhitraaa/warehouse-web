@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="bg-slate-900/65 backdrop-blur-xl border border-slate-800/80 rounded-3xl p-8 shadow-2xl relative overflow-hidden">
    <!-- Accent line -->
    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-blue-500 via-indigo-500 to-violet-500"></div>

    <div class="text-center mb-8 relative">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 border border-blue-400/30 shadow-lg shadow-blue-500/25 mb-4 transform hover:rotate-6 transition-all duration-300">
            <i class="fas fa-warehouse text-white text-2xl"></i>
        </div>
        <h2 class="text-2xl font-extrabold text-white tracking-tight">Warehouse System</h2>
        <p class="text-slate-400 text-sm mt-1.5 font-medium">Masuk untuk mengakses Dashboard Admin</p>
    </div>

    <!-- Alert Messages -->
    <x-alert />

    <form action="{{ route('login') }}" method="POST" class="space-y-6">
        @csrf
        
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Alamat Email</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fas fa-envelope text-sm"></i>
                </div>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                       class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 pl-11 pr-4 text-white text-sm placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-200"
                       placeholder="admin@gudang.com">
            </div>
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Kata Sandi</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fas fa-lock text-sm"></i>
                </div>
                <input type="password" name="password" id="password" required
                       class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 pl-11 pr-4 text-white text-sm placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-200"
                       placeholder="••••••••">
            </div>
        </div>

        <button type="submit" 
                class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-blue-500/10 hover:shadow-blue-500/20 transition-all duration-300 transform active:scale-[0.98] cursor-pointer flex items-center justify-center gap-2">
            <span>Masuk</span>
            <i class="fas fa-sign-in-alt text-sm"></i>
        </button>
    </form>
    <div class="text-center mt-4">
        <p class="text-slate-400">Belum punya akun?<a href="{{ route('register.form') }}" class="text-blue-400 hover:underline"> Daftar di sini</a></p>
    </div>
</div>
@endsection
