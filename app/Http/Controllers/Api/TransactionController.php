<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Mutation;
use App\Models\InventoryHistory;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    // GET semua transaksi
    public function index(Request $request)
    {
        $query = Transaction::with(['item', 'user'])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc');

        // Filter by type
        if ($request->type) {
            $query->where('type', $request->type);
        }

        // Filter by item
        if ($request->item_id) {
            $query->where('item_id', $request->item_id);
        }

        // Filter by tanggal
        if ($request->date_from) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        $transactions = $query->get();

        return response()->json(['data' => $transactions]);
    }

    // GET detail transaksi
    public function show($id)
    {
        $transaction = Transaction::with(['item', 'user', 'mutation'])
            ->find($id);

        if (!$transaction) {
            return response()->json([
                'message' => 'Transaksi tidak ditemukan.'
            ], 404);
        }

        return response()->json(['data' => $transaction]);
    }

    // POST buat transaksi baru
    public function store(Request $request)
    {
        // Validasi input dasar
        $request->validate([
            'item_id'          => 'required|exists:items,id',
            'type'             => 'required|in:in,out,mutation',
            'quantity'         => 'required|integer|min:1',
            'transaction_date' => 'required|date',
            'note'             => 'nullable|string',

            // Khusus mutation — wajib ada lokasi
            'from_location'    => 'required_if:type,mutation|nullable|string',
            'to_location'      => 'required_if:type,mutation|nullable|string',
            'reason'           => 'nullable|string',
        ]);

        // Pakai DB::transaction mirip using() di .NET
        // Kalau ada error di tengah jalan, semua rollback otomatis
        return DB::transaction(function () use ($request) {

            // Ambil item dengan lock for update
            // Ini mencegah race condition kalau ada 2 request bersamaan
            $item = Item::lockForUpdate()->find($request->item_id);

            // Cek item aktif
            if (!$item->is_active) {
                return response()->json([
                    'message' => 'Barang tidak aktif.'
                ], 422);
            }

            $stockBefore = $item->current_stock;
            $newStock    = $stockBefore;

            // ── LOGIKA STOK ──────────────────────────
            if ($request->type === 'in') {

                // Barang masuk → tambah stok
                $newStock = $stockBefore + $request->quantity;

            } elseif ($request->type === 'out') {

                // Barang keluar → cek stok dulu!
                if ($stockBefore < $request->quantity) {
                    return response()->json([
                        'message' => 'Stok tidak mencukupi.',
                        'data'    => [
                            'current_stock'    => $stockBefore,
                            'requested_quantity' => $request->quantity,
                            'shortage'         => $request->quantity - $stockBefore,
                        ]
                    ], 422);
                }

                $newStock = $stockBefore - $request->quantity;

            } elseif ($request->type === 'mutation') {

                // Mutasi → stok TIDAK berubah
                // Hanya mencatat perpindahan lokasi
                $newStock = $stockBefore;
            }
            // ─────────────────────────────────────────

            // Update stok di item
            $item->update(['current_stock' => $newStock]);

            // Simpan transaksi
            $transaction = Transaction::create([
                'item_id'          => $item->id,
                'user_id'          => $request->user()->id,
                'type'             => $request->type,
                'quantity'         => $request->quantity,
                'transaction_date' => $request->transaction_date,
                'note'             => $request->note,
            ]);

            // Kalau mutasi, simpan detail mutasi
            if ($request->type === 'mutation') {
                Mutation::create([
                    'transaction_id' => $transaction->id,
                    'from_location'  => $request->from_location,
                    'to_location'    => $request->to_location,
                    'reason'         => $request->reason,
                ]);
            }

            // Simpan histori — SELALU dicatat apapun jenis transaksinya
            InventoryHistory::create([
                'item_id'         => $item->id,
                'transaction_id'  => $transaction->id,
                'user_id'         => $request->user()->id,
                'type'            => $request->type,
                'quantity_before' => $stockBefore,
                'quantity_change' => $request->type === 'out'
                                        ? -$request->quantity  // negatif untuk out
                                        : $request->quantity,  // positif untuk in & mutation
                'quantity_after'  => $newStock,
                'note'            => $request->note,
            ]);

            // Load relasi untuk response
            $transaction->load(['item', 'user', 'mutation']);

            return response()->json([
                'message' => 'Transaksi berhasil disimpan.',
                'data'    => $transaction
            ], 201);
        });
    }

    // Transaction tidak boleh diupdate/delete
    // Kalau salah input, harus buat transaksi koreksi (adjustment)
    // Ini best practice warehouse system
}