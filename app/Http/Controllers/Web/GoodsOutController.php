<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;

class GoodsOutController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['item.unit', 'user'])
            ->where('type', 'out');

        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        if ($request->filled('item_id')) {
            $query->where('item_id', $request->item_id);
        }

        if ($request->filled('operator_id')) {
            $query->where('user_id', $request->operator_id);
        }

        // Calculate total qty in filtered period
        $totalQty = $query->sum('quantity');

        $transactions = $query->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $items = Item::orderBy('name')->get();
        $operators = User::where('is_active', true)->orderBy('name')->get();

        return view('goods-outs.index', compact('transactions', 'totalQty', 'items', 'operators'));
    }
}
