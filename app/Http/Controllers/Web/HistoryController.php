<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\InventoryHistory;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryHistory::with(['item.unit', 'user']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('item_id')) {
            $query->where('item_id', $request->item_id);
        }

        if ($request->filled('operator_id')) {
            $query->where('user_id', $request->operator_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $histories = $query->latest()->paginate(15);
        $items = Item::orderBy('name')->get();
        $operators = User::where('is_active', true)->orderBy('name')->get();

        return view('histories.index', compact('histories', 'items', 'operators'));
    }
}
