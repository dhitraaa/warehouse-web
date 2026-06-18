<!-- resources/views/auth/register.blade.php -->
{{-- Register Blade View --}}
@extends('layouts.auth')

@section('title', 'Registrasi')

@section('content')
<div class="bg-slate-900/65 backdrop-blur-xl border border-slate-800/80 rounded-3xl p-8 shadow-2xl relative overflow-hidden">
    {{-- Accent line --}}
    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-blue-500 via-indigo-500 to-violet-500"></div>

    <div class="text-center mb-8 relative">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 border border-blue-400/30 shadow-lg shadow-blue-500/25 mb-4 transform hover:rotate-6 transition-all duration-300">
            <i class="fas fa-user-plus text-white text-2xl"></i>
        </div>
        <h2 class="text-2xl font-extrabold text-white tracking-tight">Buat Akun</h2>
        <p class="text-slate-400 text-sm mt-1.5 font-medium">Daftar untuk mengakses sistem warehouse</p>
    </div>

    {{-- Alert Messages (Laravel flash) --}}
    @if(session('success'))
        <div class="mb-4 p-3-green-700/30 border border-green-600 text-green-200 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 bg-red-700/30 border border-red-600 text-red-200 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('register.submit') }}" method="POST" class="space-y-6">
        @csrf
        {{-- Name --}}
        <div>
            <label for="name" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Nama</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fas fa-user text-sm"></i>
                </div>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                       class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 pl-11 pr-4 text-white text-sm placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-200"
                       placeholder="Nama Lengkap">
            </div>
            @error('name')
                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>
        {{-- Email --}}
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Alamat Email</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fas fa-envelope text-sm"></i>
                </div>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                       class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 pl-11 pr-4 text-white text-sm placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-200"
                       placeholder="email@contoh.com">
            </div>
            @error('email')
                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>
        {{-- Password --}}
        <div>
            <label for="password" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Kata Sandi</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fas fa-lock text-sm"></i>
                </div>
                <input type="password" name="password" id="password" required
                       class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 pl-11 pr-12 text-white text-sm placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-200"
                       placeholder="••••••••">
                <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-blue-500 transition-colors duration-200">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            @error('password')
                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>
        {{-- Password Confirmation --}}
        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Konfirmasi Kata Sandi</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fas fa-lock text-sm"></i>
                </div>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                       class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 pl-11 pr-4 text-white text-sm placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-200"
                       placeholder="••••••••">
            </div>
        </div>
        {{-- Role Dropdown --}}
        <div>
            <label for="role" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 pl-1">Peran</label>
            <select name="role" id="role" required
                    class="w-full bg-slate-950/70 border border-slate-800 rounded-xl py-3 pl-4 pr-4 text-white text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-200">
                <option value="" disabled {{ old('role') ? '' : 'selected' }}>Pilih Peran</option>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="operator" {{ old('role') === 'operator' ? 'selected' : '' }}>Operator</option>
            </select>
            @error('role')
                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>
        {{-- Submit Button --}}
        <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-blue-500/10 hover:shadow-blue-500/20 transition-all duration-300 transform active:scale-[0.98] cursor-pointer flex items-center justify-center gap-2">
            <span>Daftar</span>
            <i class="fas fa-user-plus text-sm"></i>
        </button>
    </form>
    <div class="text-center mt-4">
        <a href="{{ route('login') }}" class="text-blue-400 hover:underline">Sudah punya akun? Masuk di sini</a>
    </div>
</div>

{{-- Password visibility toggle script --}}
@push('scripts')
<script>
    const toggle = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    toggle.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.firstElementChild.classList.toggle('fa-eye');
        this.firstElementChild.classList.toggle('fa-eye-slash');
    });
</script>
@endpush

@endsection
