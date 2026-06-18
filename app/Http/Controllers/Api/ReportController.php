<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Transaction;
use App\Models\InventoryHistory;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Laporan Barang Masuk
    public function goodsIn(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to'   => 'required|date|after_or_equal:date_from',
        ]);

        $transactions = Transaction::with(['item.category', 'item.unit', 'user'])
            ->where('type', 'in')
            ->whereBetween('transaction_date', [
                $request->date_from,
                $request->date_to
            ])
            ->orderBy('transaction_date', 'desc')
            ->get()
            ->map(function ($t) {
                return [
                    'date'      => $t->transaction_date->format('d M Y'),
                    'item_code' => $t->item->code,
                    'item_name' => $t->item->name,
                    'category'  => $t->item->category->name ?? '-',
                    'unit'      => $t->item->unit->symbol ?? '-',
                    'quantity'  => $t->quantity,
                    'operator'  => $t->user->name ?? '-',
                    'note'      => $t->note ?? '-',
                ];
            });

        return response()->json([
            'period' => [
                'from' => $request->date_from,
                'to'   => $request->date_to,
            ],
            'total_transactions' => $transactions->count(),
            'total_quantity'     => $transactions->sum('quantity'),
            'data'               => $transactions,
        ]);
    }

    // Laporan Barang Keluar
    public function goodsOut(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to'   => 'required|date|after_or_equal:date_from',
        ]);

        $transactions = Transaction::with(['item.category', 'item.unit', 'user'])
            ->where('type', 'out')
            ->whereBetween('transaction_date', [
                $request->date_from,
                $request->date_to
            ])
            ->orderBy('transaction_date', 'desc')
            ->get()
            ->map(function ($t) {
                return [
                    'date'      => $t->transaction_date->format('d M Y'),
                    'item_code' => $t->item->code,
                    'item_name' => $t->item->name,
                    'category'  => $t->item->category->name ?? '-',
                    'unit'      => $t->item->unit->symbol ?? '-',
                    'quantity'  => $t->quantity,
                    'operator'  => $t->user->name ?? '-',
                    'note'      => $t->note ?? '-',
                ];
            });

        return response()->json([
            'period' => [
                'from' => $request->date_from,
                'to'   => $request->date_to,
            ],
            'total_transactions' => $transactions->count(),
            'total_quantity'     => $transactions->sum('quantity'),
            'data'               => $transactions,
        ]);
    }

    // Laporan Stok Saat Ini
    public function stock(Request $request)
    {
        $query = Item::with(['category', 'unit'])
            ->where('is_active', true);

        // Filter by kategori
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $items = $query->orderBy('name')->get()->map(function ($item) {
            return [
                'code'          => $item->code,
                'name'          => $item->name,
                'category'      => $item->category->name ?? '-',
                'unit'          => $item->unit->symbol ?? '-',
                'current_stock' => $item->current_stock,
                'minimum_stock' => $item->minimum_stock,
                'status'        => $item->current_stock <= 0
                                    ? 'Habis'
                                    : ($item->isLowStock() ? 'Rendah' : 'Normal'),
            ];
        });

        return response()->json([
            'total_items'        => $items->count(),
            'normal_count'       => $items->where('status', 'Normal')->count(),
            'low_stock_count'    => $items->where('status', 'Rendah')->count(),
            'out_of_stock_count' => $items->where('status', 'Habis')->count(),
            'data'               => $items,
        ]);
    }

    // Laporan Histori Transaksi
    public function history(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to'   => 'required|date|after_or_equal:date_from',
        ]);

        $histories = InventoryHistory::with(['item', 'user'])
            ->whereBetween('created_at', [
                $request->date_from . ' 00:00:00',
                $request->date_to   . ' 23:59:59',
            ])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($h) {
                return [
                    'date'            => $h->created_at->format('d M Y H:i'),
                    'item_code'       => $h->item->code ?? '-',
                    'item_name'       => $h->item->name ?? '-',
                    'type'            => match($h->type) {
                                            'in'       => 'Barang Masuk',
                                            'out'      => 'Barang Keluar',
                                            'mutation' => 'Mutasi',
                                            default    => 'Penyesuaian',
                                        },
                    'quantity_before' => $h->quantity_before,
                    'quantity_change' => $h->quantity_change,
                    'quantity_after'  => $h->quantity_after,
                    'operator'        => $h->user->name ?? '-',
                    'note'            => $h->note ?? '-',
                ];
            });

        return response()->json([
            'period' => [
                'from' => $request->date_from,
                'to'   => $request->date_to,
            ],
            'total' => $histories->count(),
            'data'  => $histories,
        ]);
    }
}