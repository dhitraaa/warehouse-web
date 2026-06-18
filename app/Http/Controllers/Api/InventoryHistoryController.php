<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InventoryHistory;
use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;

class InventoryHistoryController extends Controller
{
    // GET semua histori (sudah ada sebelumnya)
    public function index(Request $request)
    {
        $query = InventoryHistory::with(['item', 'user', 'transaction'])
            ->orderBy('created_at', 'desc');

        if ($request->item_id) {
            $query->where('item_id', $request->item_id);
        }
        if ($request->type) {
            $query->where('type', $request->type);
        }
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        return response()->json(['data' => $query->get()]);
    }

    // GET detail histori
    public function show($id)
    {
        $history = InventoryHistory::with(['item', 'user', 'transaction'])
            ->find($id);

        if (!$history) {
            return response()->json(['message' => 'Histori tidak ditemukan.'], 404);
        }

        return response()->json(['data' => $history]);
    }

    // ── TRACKING 1: Pergerakan per Item ──────────────────
    // Jawab pertanyaan: "Barang X dari stok 0 sampai sekarang, jejaknya apa saja?"
    public function trackItem($itemId)
    {
        $item = Item::find($itemId);

        if (!$item) {
            return response()->json(['message' => 'Barang tidak ditemukan.'], 404);
        }

        $histories = InventoryHistory::with(['user', 'transaction.mutation'])
            ->where('item_id', $itemId)
            ->orderBy('created_at', 'asc') // urut dari awal supaya kelihatan alurnya
            ->get()
            ->map(function ($h) {
                return [
                    'id'              => $h->id,
                    'date'            => $h->created_at->format('d M Y H:i'),
                    'type'            => $h->type,
                    'type_label'      => $this->typeLabel($h->type),
                    'quantity_before' => $h->quantity_before,
                    'quantity_change' => $h->quantity_change, // + atau -
                    'quantity_after'  => $h->quantity_after,
                    'note'            => $h->note,
                    'operator'        => $h->user->name ?? '-',
                    // Kalau mutasi, tampilkan lokasi
                    'mutation_detail' => $h->transaction?->mutation ? [
                        'from' => $h->transaction->mutation->from_location,
                        'to'   => $h->transaction->mutation->to_location,
                        'reason' => $h->transaction->mutation->reason,
                    ] : null,
                ];
            });

        return response()->json([
            'item' => [
                'id'            => $item->id,
                'code'          => $item->code,
                'name'          => $item->name,
                'current_stock' => $item->current_stock,
            ],
            'total_movements' => $histories->count(),
            'movements'       => $histories,
        ]);
    }

    // ── TRACKING 2: Ringkasan Pergerakan per Item ─────────
    // Jawab pertanyaan: "Total masuk & keluar barang X berapa?"
    public function summaryItem($itemId)
    {
        $item = Item::find($itemId);

        if (!$item) {
            return response()->json(['message' => 'Barang tidak ditemukan.'], 404);
        }

        $histories = InventoryHistory::where('item_id', $itemId)->get();

        $totalIn       = $histories->where('type', 'in')->sum('quantity_change');
        $totalOut      = $histories->where('type', 'out')->sum('quantity_change'); // negatif
        $totalMutation = $histories->where('type', 'mutation')->count();

        return response()->json([
            'item' => [
                'id'            => $item->id,
                'code'          => $item->code,
                'name'          => $item->name,
                'current_stock' => $item->current_stock,
                'minimum_stock' => $item->minimum_stock,
                'is_low_stock'  => $item->isLowStock(),
            ],
            'summary' => [
                'total_in'            => $totalIn,
                'total_out'           => abs($totalOut), // tampilkan positif
                'total_mutations'     => $totalMutation,
                'total_transactions'  => $histories->count(),
            ]
        ]);
    }

    // ── TRACKING 3: Pergerakan Mutasi Saja ───────────────
    // Jawab pertanyaan: "Barang X pindah dari gudang mana ke mana saja?"
    public function trackMutations(Request $request)
    {
        $query = Transaction::with(['item', 'user', 'mutation'])
            ->where('type', 'mutation');

        if ($request->item_id) {
            $query->where('item_id', $request->item_id);
        }

        if ($request->date_from) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        $mutations = $query->orderBy('transaction_date', 'desc')
            ->get()
            ->map(function ($t) {
                return [
                    'id'               => $t->id,
                    'date'             => $t->transaction_date->format('d M Y'),
                    'item_code'        => $t->item->code,
                    'item_name'        => $t->item->name,
                    'quantity'         => $t->quantity,
                    'from_location'    => $t->mutation->from_location ?? '-',
                    'to_location'      => $t->mutation->to_location ?? '-',
                    'reason'           => $t->mutation->reason ?? '-',
                    'operator'         => $t->user->name ?? '-',
                ];
            });

        return response()->json([
            'total' => $mutations->count(),
            'data'  => $mutations,
        ]);
    }

    // ── TRACKING 4: Timeline per Periode ─────────────────
    // Jawab pertanyaan: "Hari ini / minggu ini ada transaksi apa saja?"
    public function timeline(Request $request)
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
                    'item_code'       => $h->item->code,
                    'item_name'       => $h->item->name,
                    'type'            => $h->type,
                    'type_label'      => $this->typeLabel($h->type),
                    'quantity_change' => $h->quantity_change,
                    'stock_before'    => $h->quantity_before,
                    'stock_after'     => $h->quantity_after,
                    'operator'        => $h->user->name ?? '-',
                    'note'            => $h->note,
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

    // ── Helper: label type ────────────────────────────────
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