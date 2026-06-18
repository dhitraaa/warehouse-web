<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Warehouse Management System</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js (Loaded via CDN for reliable rendering without NPM compilation conflicts) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        /* Custom scrollbar for webkit */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #0f172a;
        }
        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }
    </style>
</head>
<body class="h-full flex overflow-hidden bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-slate-900 via-slate-950 to-black">
    <!-- Ambient glow spots -->
    <div class="absolute top-0 right-0 w-[40%] h-[40%] rounded-full bg-blue-500/5 blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[40%] h-[40%] rounded-full bg-violet-500/5 blur-[120px] pointer-events-none"></div>

    <!-- Sidebar wrapper (sticky/fixed layout) -->
    <aside id="sidebar" class="hidden lg:flex lg:flex-col lg:w-64 bg-slate-900/60 backdrop-blur-xl border-r border-slate-800 shrink-0 relative z-30">
        <div class="h-16 flex items-center gap-3 px-6 border-b border-slate-800/80">
            <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 border border-blue-400/20 shadow-md shadow-blue-500/20">
                <i class="fas fa-warehouse text-white text-sm"></i>
            </div>
            <span class="font-extrabold text-lg text-white tracking-tight bg-gradient-to-r from-white to-slate-300 bg-clip-text text-transparent">Gudang Admin</span>
        </div>
        
        <!-- Navigation Menu -->
        <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-6">
            <div class="space-y-1">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/15' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                    <i class="fas fa-chart-pie w-5"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <!-- Master Data Section -->
            <div class="space-y-1">
                <span class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-2">Master Data</span>
                
                <a href="{{ route('admin.items.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.items.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/15' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                    <i class="fas fa-box w-5"></i>
                    <span>Barang</span>
                </a>
                
                <a href="{{ route('admin.categories.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.categories.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/15' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                    <i class="fas fa-tags w-5"></i>
                    <span>Kategori</span>
                </a>
                
                <a href="{{ route('admin.units.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.units.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/15' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                    <i class="fas fa-ruler-combined w-5"></i>
                    <span>Satuan</span>
                </a>
            </div>

            <!-- Monitoring Section -->
            <div class="space-y-1">
                <span class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-2">Monitoring</span>
                
                <a href="{{ route('admin.stocks.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.stocks.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/15' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                    <i class="fas fa-chart-line w-5"></i>
                    <span>Stok</span>
                </a>
                
                <a href="{{ route('admin.goods-ins.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.goods-ins.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/15' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                    <i class="fas fa-arrow-down w-5"></i>
                    <span>Barang Masuk</span>
                </a>
                
                <a href="{{ route('admin.goods-outs.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.goods-outs.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/15' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                    <i class="fas fa-arrow-up w-5"></i>
                    <span>Barang Keluar</span>
                </a>
                
                <a href="{{ route('admin.mutations.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.mutations.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/15' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                    <i class="fas fa-exchange-alt w-5"></i>
                    <span>Mutasi</span>
                </a>
                
                <a href="{{ route('admin.histories.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.histories.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/15' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                    <i class="fas fa-history w-5"></i>
                    <span>Histori</span>
                </a>
            </div>

            <!-- Reports Section -->
            <div class="space-y-1">
                <span class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-2">Laporan</span>
                
                <a href="{{ route('admin.reports.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.reports.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/15' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                    <i class="fas fa-file-invoice w-5"></i>
                    <span>Laporan</span>
                </a>
            </div>
        </nav>

        <!-- User Logout Section in Sidebar -->
        <div class="p-4 border-t border-slate-800/80 bg-slate-950/40">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-sm text-blue-400">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name ?? 'Administrator' }}</p>
                        <p class="text-[10px] text-slate-500 truncate">Admin Gudang</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="p-2 text-slate-500 hover:text-rose-400 rounded-lg hover:bg-rose-500/10 transition-colors cursor-pointer" title="Keluar">
                        <i class="fas fa-sign-out-alt text-sm"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Container -->
    <div class="flex-1 flex flex-col overflow-hidden relative z-10">
        <!-- Top bar (Header) -->
        <header class="h-16 flex items-center justify-between px-6 border-b border-slate-800/80 bg-slate-900/40 backdrop-blur-md">
            <!-- Mobile Sidebar Toggle -->
            <button id="sidebar-toggle" class="lg:hidden text-slate-400 hover:text-white p-2 rounded-xl hover:bg-slate-800/50 cursor-pointer">
                <i class="fas fa-bars text-lg"></i>
            </button>

            <!-- Brand label for mobile -->
            <div class="lg:hidden flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center">
                    <i class="fas fa-warehouse text-white text-xs"></i>
                </div>
                <span class="font-extrabold text-sm text-white tracking-tight">Gudang Admin</span>
            </div>

            <!-- Page context metadata -->
            <div class="hidden md:flex items-center gap-2 text-xs font-medium text-slate-400">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span>Server API Terhubung</span>
            </div>

            <!-- Profile Info Dropdown -->
            <div class="flex items-center gap-4">
                <div class="hidden md:block text-right">
                    <p class="text-xs font-bold text-white">{{ Auth::user()->name ?? 'Admin Gudang' }}</p>
                    <p class="text-[10px] text-slate-500 uppercase tracking-widest font-semibold">{{ Auth::user()->role }}</p>
                </div>
                <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-sm shadow-md shadow-blue-500/20">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto p-6 md:p-8">
            <x-alert />
            @yield('content')
        </main>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-sidebar" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 hidden lg:hidden">
        <div id="mobile-sidebar-panel" class="w-64 bg-slate-900 h-full border-r border-slate-800 flex flex-col transform -translate-x-full transition-transform duration-300">
            <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center">
                        <i class="fas fa-warehouse text-white text-xs"></i>
                    </div>
                    <span class="font-extrabold text-base text-white">Gudang Admin</span>
                </div>
                <button id="sidebar-close" class="text-slate-400 hover:text-white p-2 rounded-xl hover:bg-slate-800/50 cursor-pointer">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-6">
                <!-- Mobile Navigation links (mirrors sidebar) -->
                <div class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                        <i class="fas fa-chart-pie w-5"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                <div class="space-y-1">
                    <span class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-2">Master Data</span>
                    <a href="{{ route('admin.items.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.items.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                        <i class="fas fa-box w-5"></i>
                        <span>Barang</span>
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.categories.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                        <i class="fas fa-tags w-5"></i>
                        <span>Kategori</span>
                    </a>
                    <a href="{{ route('admin.units.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.units.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                        <i class="fas fa-ruler-combined w-5"></i>
                        <span>Satuan</span>
                    </a>
                </div>
                <div class="space-y-1">
                    <span class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-2">Monitoring</span>
                    <a href="{{ route('admin.stocks.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.stocks.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                        <i class="fas fa-chart-line w-5"></i>
                        <span>Stok</span>
                    </a>
                    <a href="{{ route('admin.goods-ins.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.goods-ins.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                        <i class="fas fa-arrow-down w-5"></i>
                        <span>Barang Masuk</span>
                    </a>
                    <a href="{{ route('admin.goods-outs.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.goods-outs.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                        <i class="fas fa-arrow-up w-5"></i>
                        <span>Barang Keluar</span>
                    </a>
                    <a href="{{ route('admin.mutations.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.mutations.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                        <i class="fas fa-exchange-alt w-5"></i>
                        <span>Mutasi</span>
                    </a>
                    <a href="{{ route('admin.histories.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.histories.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                        <i class="fas fa-history w-5"></i>
                        <span>Histori</span>
                    </a>
                </div>
                <div class="space-y-1">
                    <span class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-2">Laporan</span>
                    <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.reports.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' }}">
                        <i class="fas fa-file-invoice w-5"></i>
                        <span>Laporan</span>
                    </a>
                </div>
            </nav>
            
            <div class="p-4 border-t border-slate-800 bg-slate-950/40 mt-auto">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center font-bold text-xs text-blue-400 border border-slate-700">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white">{{ Auth::user()->name ?? 'Admin' }}</p>
                            <p class="text-[10px] text-slate-500">Admin Gudang</p>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="p-2 text-slate-500 hover:text-rose-400 rounded-lg hover:bg-rose-500/10 transition-colors cursor-pointer">
                            <i class="fas fa-sign-out-alt text-sm"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Drawer Controller Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleBtn = document.getElementById('sidebar-toggle');
            const closeBtn = document.getElementById('sidebar-close');
            const mobileSidebar = document.getElementById('mobile-sidebar');
            const mobilePanel = document.getElementById('mobile-sidebar-panel');

            const openSidebar = () => {
                mobileSidebar.classList.remove('hidden');
                setTimeout(() => {
                    mobilePanel.classList.remove('-translate-x-full');
                }, 20);
            };

            const closeSidebar = () => {
                mobilePanel.classList.add('-translate-x-full');
                setTimeout(() => {
                    mobileSidebar.classList.add('hidden');
                }, 300);
            };

            if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            
            // Close if overlay is clicked
            if (mobileSidebar) {
                mobileSidebar.addEventListener('click', (e) => {
                    if (e.target === mobileSidebar) closeSidebar();
                });
            }
        });
    </script>
</body>
</html>
