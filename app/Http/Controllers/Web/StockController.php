<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['category', 'unit'])->where('is_active', true);

        if ($request->filled('status')) {
            match($request->status) {
                'low'   => $query->whereColumn('current_stock', '<=', 'minimum_stock')->where('current_stock', '>', 0),
                'empty' => $query->where('current_stock', '<=', 0),
                'normal' => $query->whereColumn('current_stock', '>', 'minimum_stock'),
                default => null,
            };
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }

        $items = $query->orderBy('name', 'asc')->paginate(15);
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('stocks.index', compact('items', 'categories'));
    }
}
