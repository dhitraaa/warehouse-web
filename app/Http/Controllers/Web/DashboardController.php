<?php

namespace App\Http\Controllers\Web;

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
        $stats = [
            'total_items'      => Item::where('is_active', true)->count(),
            'total_categories' => Category::where('is_active', true)->count(),
            'transactions_today' => Transaction::whereDate('transaction_date', today())->count(),
            'low_stock'        => Item::where('is_active', true)
                                    ->whereColumn('current_stock', '<=', 'minimum_stock')
                                    ->where('current_stock', '>', 0)
                                    ->count(),
            'out_of_stock'     => Item::where('is_active', true)
                                    ->where('current_stock', '<=', 0)
                                    ->count(),
        ];

        // 7 days transactions for the chart
        $chartData = $this->getChartData();

        // 10 recent activities
        $recentActivities = InventoryHistory::with(['item', 'user'])
                                ->orderBy('created_at', 'desc')
                                ->limit(10)
                                ->get();

        return view('dashboard.index', compact('stats', 'chartData', 'recentActivities'));
    }

    private function getChartData()
    {
        $chartData = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $label = now()->subDays($i)->format('d M');

            $chartData->push([
                'label' => $label,
                'in'    => Transaction::where('type', 'in')->whereDate('transaction_date', $date)->sum('quantity'),
                'out'   => Transaction::where('type', 'out')->whereDate('transaction_date', $date)->sum('quantity'),
                'mutation' => Transaction::where('type', 'mutation')->whereDate('transaction_date', $date)->sum('quantity'),
            ]);
        }
        return $chartData;
    }
}
