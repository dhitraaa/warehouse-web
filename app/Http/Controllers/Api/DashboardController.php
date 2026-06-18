<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\InventoryHistory;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ── 1. Total Barang ──────────────────────────────
        $totalItems      = Item::count();
        $totalActiveItems = Item::where('is_active', true)->count();

        // ── 2. Total Kategori ────────────────────────────
        $totalCategories = Category::where('is_active', true)->count();

        // ── 3. Total Transaksi ───────────────────────────
        $totalTransactions     = Transaction::count();
        $totalGoodsIn          = Transaction::where('type', 'in')->count();
        $totalGoodsOut         = Transaction::where('type', 'out')->count();
        $totalMutations        = Transaction::where('type', 'mutation')->count();

        // ── 4. Transaksi Hari Ini ────────────────────────
        $todayTransactions = Transaction::whereDate('transaction_date', today())->count();

        // ── 5. Stok Rendah ───────────────────────────────
        $lowStockItems = Item::with(['category', 'unit'])
            ->where('is_active', true)
            ->whereColumn('current_stock', '<=', 'minimum_stock')
            ->where('current_stock', '>', 0) // stok ada tapi rendah
            ->orderBy('current_stock', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'id'            => $item->id,
                    'code'          => $item->code,
                    'name'          => $item->name,
                    'current_stock' => $item->current_stock,
                    'minimum_stock' => $item->minimum_stock,
                    'category'      => $item->category->name ?? '-',
                    'unit'          => $item->unit->symbol ?? '-',
                ];
            });

        // ── 6. Stok Habis ────────────────────────────────
        $outOfStockItems = Item::with(['category', 'unit'])
            ->where('is_active', true)
            ->where('current_stock', '<=', 0)
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'id'       => $item->id,
                    'code'     => $item->code,
                    'name'     => $item->name,
                    'category' => $item->category->name ?? '-',
                    'unit'     => $item->unit->symbol ?? '-',
                ];
            });

        // ── 7. Aktivitas Terbaru (10 terakhir) ───────────
        $recentActivities = InventoryHistory::with(['item', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($h) {
                return [
                    'date'            => $h->created_at->format('d M Y H:i'),
                    'type'            => $h->type,
                    'type_label'      => $this->typeLabel($h->type),
                    'item_code'       => $h->item->code ?? '-',
                    'item_name'       => $h->item->name ?? '-',
                    'quantity_change' => $h->quantity_change,
                    'quantity_after'  => $h->quantity_after,
                    'operator'        => $h->user->name ?? '-',
                ];
            });

        // ── 8. Grafik Transaksi 7 Hari Terakhir ──────────
        $last7Days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $label = now()->subDays($i)->format('d M');

            $last7Days->push([
                'date'  => $label,
                'in'    => Transaction::where('type', 'in')
                            ->whereDate('transaction_date', $date)
                            ->count(),
                'out'   => Transaction::where('type', 'out')
                            ->whereDate('transaction_date', $date)
                            ->count(),
                'mutation' => Transaction::where('type', 'mutation')
                            ->whereDate('transaction_date', $date)
                            ->count(),
            ]);
        }

        // ── Return Semua Data ────────────────────────────
        return response()->json([
            'summary' => [
                'total_items'         => $totalItems,
                'total_active_items'  => $totalActiveItems,
                'total_categories'    => $totalCategories,
                'total_transactions'  => $totalTransactions,
                'today_transactions'  => $todayTransactions,
                'goods_in_count'      => $totalGoodsIn,
                'goods_out_count'     => $totalGoodsOut,
                'mutation_count'      => $totalMutations,
                'low_stock_count'     => $lowStockItems->count(),
                'out_of_stock_count'  => $outOfStockItems->count(),
            ],
            'low_stock_items'    => $lowStockItems,
            'out_of_stock_items' => $outOfStockItems,
            'recent_activities'  => $recentActivities,
            'chart_last_7_days'  => $last7Days,
        ]);
    }

    // ── Helper ───────────────────────────────────────────
    private function typeLabel(string $type): string
    {
        return match($type) {
            'in'         => 'Barang Masuk',
            'out'        => 'Barang Keluar',
            'mutation'   => 'Mutasi',
            'adjustment' => 'Penyesuaian',
            default      => $type,
        };
    }
}