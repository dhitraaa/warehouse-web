<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Item;
use Illuminate\Http\Request;

class MutationController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['item.unit', 'user', 'mutation'])
            ->where('type', 'mutation');

        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        if ($request->filled('item_id')) {
            $query->where('item_id', $request->item_id);
        }

        if ($request->filled('location')) {
            $loc = $request->location;
            $query->whereHas('mutation', function ($q) use ($loc) {
                $q->where('from_location', 'like', '%' . $loc . '%')
                  ->orWhere('to_location', 'like', '%' . $loc . '%');
            });
        }

        $transactions = $query->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $items = Item::orderBy('name')->get();

        return view('mutations.index', compact('transactions', 'items'));
    }
}
