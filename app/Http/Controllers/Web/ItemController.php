<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Category;
use App\Models\Unit;
use App\Http\Requests\Web\StoreItemRequest;
use App\Http\Requests\Web\UpdateItemRequest;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['category', 'unit']);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active' ? 1 : 0);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }

        $items = $query->orderBy('name', 'asc')->paginate(10);
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('items.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $units = Unit::where('is_active', true)->orderBy('name')->get();
        return view('items.create', compact('categories', 'units'));
    }

    public function store(StoreItemRequest $request)
    {
        $data = $request->validated();
        $data['current_stock'] = 0; // Default initial stock
        $data['is_active'] = true;

        Item::create($data);
        return redirect()->route('admin.items.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Item $item)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $units = Unit::where('is_active', true)->orderBy('name')->get();
        return view('items.edit', compact('item', 'categories', 'units'));
    }

    public function update(UpdateItemRequest $request, Item $item)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active') ? (bool) $request->is_active : false;

        $item->update($data);
        return redirect()->route('admin.items.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        if ($item->inventoryHistories()->exists() || $item->transactions()->exists()) {
            // Safe fallback: deactivate instead of delete to maintain database referential integrity
            $item->update(['is_active' => false]);
            return redirect()->route('admin.items.index')->with('success', 'Barang memiliki histori transaksi. Status diubah menjadi Tidak Aktif.');
        }

        $item->delete();
        return redirect()->route('admin.items.index')->with('success', 'Barang berhasil dihapus.');
    }
}
