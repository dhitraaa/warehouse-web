<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // GET semua barang + filter
    public function index(Request $request)
    {
        $query = Item::with(['category', 'unit']);

        // Filter by kategori
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Filter stok rendah
        if ($request->low_stock === 'true') {
            $query->whereColumn('current_stock', '<=', 'minimum_stock');
        }

        // Filter stok habis
        if ($request->out_of_stock === 'true') {
            $query->where('current_stock', '<=', 0);
        }

        // Filter aktif saja (default untuk mobile)
        if ($request->active_only === 'true') {
            $query->where('is_active', true);
        }

        // Search by nama atau kode
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }

        $items = $query->orderBy('name')->get();

        return response()->json(['data' => $items]);
    }

    // POST tambah barang baru
    public function store(Request $request)
    {
        $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'unit_id'       => 'required|exists:units,id',
            'code'          => 'required|string|max:100|unique:items,code',
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'minimum_stock' => 'required|integer|min:0',
            'current_stock' => 'required|integer|min:0',
        ]);

        $item = Item::create([
            'category_id'   => $request->category_id,
            'unit_id'       => $request->unit_id,
            'code'          => $request->code,
            'name'          => $request->name,
            'description'   => $request->description,
            'minimum_stock' => $request->minimum_stock,
            'current_stock' => $request->current_stock,
            'is_active'     => true,
        ]);

        return response()->json([
            'message' => 'Barang berhasil ditambahkan.',
            'data'    => $item->load(['category', 'unit'])
        ], 201);
    }

    // GET detail barang
    public function show($id)
    {
        $item = Item::with(['category', 'unit'])->find($id);

        if (!$item) {
            return response()->json(['message' => 'Barang tidak ditemukan.'], 404);
        }

        return response()->json(['data' => $item]);
    }

    // PUT update barang
    public function update(Request $request, $id)
    {
        $item = Item::find($id);

        if (!$item) {
            return response()->json(['message' => 'Barang tidak ditemukan.'], 404);
        }

        $request->validate([
            'category_id'   => 'sometimes|exists:categories,id',
            'unit_id'       => 'sometimes|exists:units,id',
            'code'          => 'sometimes|string|max:100|unique:items,code,' . $id,
            'name'          => 'sometimes|string|max:255',
            'description'   => 'nullable|string',
            'minimum_stock' => 'sometimes|integer|min:0',
            'is_active'     => 'sometimes|boolean',
        ]);

        $item->update($request->only([
            'category_id', 'unit_id', 'code', 'name',
            'description', 'minimum_stock', 'is_active'
        ]));

        return response()->json([
            'message' => 'Barang berhasil diupdate.',
            'data'    => $item->load(['category', 'unit'])
        ]);
    }

    // DELETE nonaktifkan barang
    public function destroy($id)
    {
        $item = Item::find($id);

        if (!$item) {
            return response()->json(['message' => 'Barang tidak ditemukan.'], 404);
        }

        $item->update(['is_active' => false]);

        return response()->json([
            'message' => 'Barang berhasil dinonaktifkan.'
        ]);
    }
}