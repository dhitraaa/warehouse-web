@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Page Header -->
<x-page-header title="Dashboard Monitoring" />

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
    <x-stat-card title="Total Barang Aktif" :value="$stats['total_items']" icon="box" color="blue" />
    <x-stat-card title="Total Kategori" :value="$stats['total_categories']" icon="tags" color="purple" />
    <x-stat-card title="Transaksi Hari Ini" :value="$stats['transactions_today']" icon="exchange-alt" color="green" />
    <x-stat-card title="Stok Rendah" :value="$stats['low_stock']" icon="exclamation-triangle" color="yellow" />
    <x-stat-card title="Stok Habis" :value="$stats['out_of_stock']" icon="times-circle" color="red" />
</div>

<!-- Chart & Recent Activity Grid -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
    <!-- Chart.js Graph Card -->
    <div class="xl:col-span-2 bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl p-6 shadow-xl flex flex-col justify-between">
        <div>
            <h3 class="text-lg font-bold text-white mb-1">Aktivitas Stok 7 Hari Terakhir</h3>
            <p class="text-xs text-slate-400 font-medium mb-6">Volume perpindahan barang masuk, keluar, dan mutasi</p>
        </div>
        
        <div class="relative h-[340px] w-full">
            <canvas id="weekly-transactions-chart"></canvas>
        </div>
    </div>

    <!-- Recent Activities list -->
    <div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl p-6 shadow-xl flex flex-col">
        <div>
            <h3 class="text-lg font-bold text-white mb-1">10 Aktivitas Terbaru</h3>
            <p class="text-xs text-slate-400 font-medium mb-6">Mutasi dan transaksi terkini di gudang</p>
        </div>

        <div class="flex-1 overflow-y-auto pr-1 space-y-4 max-h-[340px]">
            @forelse($recentActivities as $activity)
                @php
                    $typeBadge = match($activity->type) {
                        'in' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                        'out' => 'bg-rose-500/10 text-rose-400 border-rose-500/20',
                        'mutation' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                        default => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                    };
                    $typeLabel = match($activity->type) {
                        'in' => 'Barang Masuk',
                        'out' => 'Barang Keluar',
                        'mutation' => 'Mutasi',
                        default => 'Adjustment',
                    };
                @endphp
                <div class="flex gap-3 items-start pb-3 border-b border-slate-800 last:border-0">
                    <span class="inline-flex shrink-0 px-2 py-0.5 rounded text-[10px] font-bold tracking-wide uppercase border {{ $typeBadge }}">
                        {{ $typeLabel }}
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-white truncate">
                            {{ $activity->item->name ?? 'Barang Terhapus' }}
                        </p>
                        <p class="text-[10px] text-slate-400 mt-0.5">
                            Qty: <span class="font-semibold text-slate-200">{{ $activity->quantity_change }}</span> | 
                            Stok Akhir: <span class="font-semibold text-slate-200">{{ $activity->quantity_after }}</span>
                        </p>
                        <p class="text-[9px] text-slate-500 mt-1 flex items-center gap-1.5">
                            <span><i class="far fa-clock"></i> {{ $activity->created_at->diffForHumans() }}</span>
                            <span>•</span>
                            <span><i class="far fa-user"></i> {{ $activity->user->name ?? 'Operator' }}</span>
                        </p>
                    </div>
                </div>
            @empty
                <div class="h-full flex flex-col items-center justify-center text-center py-12">
                    <i class="fas fa-history text-slate-600 text-3xl mb-3"></i>
                    <p class="text-sm font-semibold text-slate-400">Belum ada aktivitas</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Chart initialization script -->
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const ctx = document.getElementById('weekly-transactions-chart').getContext('2d');
        
        const labels = {!! json_encode($chartData->pluck('label')) !!};
        const dataIn = {!! json_encode($chartData->pluck('in')) !!};
        const dataOut = {!! json_encode($chartData->pluck('out')) !!};
        const dataMutation = {!! json_encode($chartData->pluck('mutation')) !!};

        // Custom linear gradients for the chart lines
        const gradientIn = ctx.createLinearGradient(0, 0, 0, 300);
        gradientIn.addColorStop(0, 'rgba(16, 185, 129, 0.2)');
        gradientIn.addColorStop(1, 'rgba(16, 185, 129, 0)');

        const gradientOut = ctx.createLinearGradient(0, 0, 0, 300);
        gradientOut.addColorStop(0, 'rgba(244, 63, 94, 0.2)');
        gradientOut.addColorStop(1, 'rgba(244, 63, 94, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Barang Masuk',
                        data: dataIn,
                        borderColor: '#10b981',
                        borderWidth: 3,
                        backgroundColor: gradientIn,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: 'rgba(255,255,255,0.1)',
                        pointHoverRadius: 6,
                    },
                    {
                        label: 'Barang Keluar',
                        data: dataOut,
                        borderColor: '#f43f5e',
                        borderWidth: 3,
                        backgroundColor: gradientOut,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#f43f5e',
                        pointBorderColor: 'rgba(255,255,255,0.1)',
                        pointHoverRadius: 6,
                    },
                    {
                        label: 'Mutasi',
                        data: dataMutation,
                        borderColor: '#3b82f6',
                        borderWidth: 2,
                        borderDash: [5, 5],
                        fill: false,
                        tension: 0.4,
                        pointBackgroundColor: '#3b82f6',
                        pointHoverRadius: 5,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            color: '#94a3b8',
                            font: {
                                family: 'Plus Jakarta Sans',
                                weight: '600',
                                size: 11
                            },
                            boxWidth: 12,
                            padding: 15
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        titleColor: '#fff',
                        bodyColor: '#cbd5e1',
                        borderColor: '#334155',
                        borderWidth: 1,
                        padding: 12,
                        titleFont: {
                            family: 'Plus Jakarta Sans',
                            weight: '700'
                        },
                        bodyFont: {
                            family: 'Plus Jakarta Sans'
                        },
                        cornerRadius: 8
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(51, 65, 85, 0.2)'
                        },
                        ticks: {
                            color: '#94a3b8',
                            font: {
                                family: 'Plus Jakarta Sans',
                                weight: '500'
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(51, 65, 85, 0.2)'
                        },
                        ticks: {
                            color: '#94a3b8',
                            font: {
                                family: 'Plus Jakarta Sans',
                                weight: '500'
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
