<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\InventoryHistory;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('reports.index', compact('categories'));
    }

    public function goodsIn(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to'   => 'required|date|after_or_equal:date_from',
        ], [
            'date_from.required' => 'Tanggal awal wajib diisi.',
            'date_to.required'   => 'Tanggal akhir wajib diisi.',
            'date_to.after_or_equal' => 'Tanggal akhir tidak boleh mendahului tanggal awal.',
        ]);

        $data = $this->getReportData('goods-in', $request->date_from, $request->date_to);
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('reports.goods-in', array_merge($data, [
            'date_from' => $request->date_from,
            'date_to'   => $request->date_to,
            'categories' => $categories
        ]));
    }

    public function goodsOut(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to'   => 'required|date|after_or_equal:date_from',
        ], [
            'date_from.required' => 'Tanggal awal wajib diisi.',
            'date_to.required'   => 'Tanggal akhir wajib diisi.',
            'date_to.after_or_equal' => 'Tanggal akhir tidak boleh mendahului tanggal awal.',
        ]);

        $data = $this->getReportData('goods-out', $request->date_from, $request->date_to);
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('reports.goods-out', array_merge($data, [
            'date_from' => $request->date_from,
            'date_to'   => $request->date_to,
            'categories' => $categories
        ]));
    }

    public function stock(Request $request)
    {
        $data = $this->getReportData('stock', null, null, $request->category_id);
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('reports.stock', array_merge($data, [
            'category_id' => $request->category_id,
            'categories' => $categories
        ]));
    }

    public function history(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to'   => 'required|date|after_or_equal:date_from',
        ], [
            'date_from.required' => 'Tanggal awal wajib diisi.',
            'date_to.required'   => 'Tanggal akhir wajib diisi.',
            'date_to.after_or_equal' => 'Tanggal akhir tidak boleh mendahului tanggal awal.',
        ]);

        $data = $this->getReportData('history', $request->date_from, $request->date_to);
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('reports.history', array_merge($data, [
            'date_from' => $request->date_from,
            'date_to'   => $request->date_to,
            'categories' => $categories
        ]));
    }

    public function export(Request $request, string $type)
    {
        $report = $request->report;
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;
        $categoryId = $request->category_id;

        $data = $this->getReportData($report, $dateFrom, $dateTo, $categoryId);
        $data['report'] = $report;
        $data['date_from'] = $dateFrom;
        $data['date_to'] = $dateTo;

        if ($type === 'pdf') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.' . $report, $data)
                ->setPaper('a4', 'landscape');
            return $pdf->download('laporan_' . $report . '_' . now()->format('YmdHis') . '.pdf');
        } elseif ($type === 'excel') {
            // Excel-compatible UTF-8 CSV download
            $filename = 'laporan_' . $report . '_' . now()->format('YmdHis') . '.csv';
            
            $headers = [
                "Content-type"        => "text/csv; charset=UTF-8",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];

            $callback = function() use ($report, $data) {
                $file = fopen('php://output', 'w');
                
                // Add UTF-8 BOM for Microsoft Excel encoding support
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

                if ($report === 'goods-in' || $report === 'goods-out') {
                    fputcsv($file, ['Tanggal', 'Kode Barang', 'Nama Barang', 'Kategori', 'Satuan', 'Kuantitas', 'Operator', 'Catatan']);
                    foreach ($data['transactions'] as $t) {
                        fputcsv($file, [
                            $t->transaction_date->format('d M Y'),
                            $t->item->code,
                            $t->item->name,
                            $t->item->category->name ?? '-',
                            $t->item->unit->symbol ?? '-',
                            $t->quantity,
                            $t->user->name ?? '-',
                            $t->note ?? '-'
                        ]);
                    }
                } elseif ($report === 'stock') {
                    fputcsv($file, ['Kode Barang', 'Nama Barang', 'Kategori', 'Satuan', 'Stok Saat Ini', 'Minimum Stok', 'Status Stok']);
                    foreach ($data['items'] as $item) {
                        fputcsv($file, [
                            $item->code,
                            $item->name,
                            $item->category->name ?? '-',
                            $item->unit->symbol ?? '-',
                            $item->current_stock,
                            $item->minimum_stock,
                            $item->current_stock <= 0 ? 'Habis' : ($item->isLowStock() ? 'Rendah' : 'Normal')
                        ]);
                    }
                } elseif ($report === 'history') {
                    fputcsv($file, ['Waktu', 'Kode Barang', 'Nama Barang', 'Jenis Transaksi', 'Stok Sebelum', 'Perubahan', 'Stok Sesudah', 'Operator', 'Catatan']);
                    foreach ($data['histories'] as $h) {
                        fputcsv($file, [
                            $h->created_at->format('d M Y H:i'),
                            $h->item->code ?? '-',
                            $h->item->name ?? '-',
                            match($h->type) {
                                'in'       => 'Barang Masuk',
                                'out'      => 'Barang Keluar',
                                'mutation' => 'Mutasi',
                                default    => 'Penyesuaian'
                            },
                            $h->quantity_before,
                            $h->quantity_change,
                            $h->quantity_after,
                            $h->user->name ?? '-',
                            $h->note ?? '-'
                        ]);
                    }
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        abort(400, 'Invalid export format');
    }

    private function getReportData($reportType, $dateFrom = null, $dateTo = null, $categoryId = null)
    {
        $data = [];

        if ($reportType === 'goods-in' || $reportType === 'goods-out') {
            $type = $reportType === 'goods-in' ? 'in' : 'out';
            $query = Transaction::with(['item.category', 'item.unit', 'user'])
                ->where('type', $type);

            if ($dateFrom) {
                $query->whereDate('transaction_date', '>=', $dateFrom);
            }
            if ($dateTo) {
                $query->whereDate('transaction_date', '<=', $dateTo);
            }

            $transactions = $query->orderBy('transaction_date', 'desc')->get();
            
            $data = [
                'transactions'       => $transactions,
                'total_transactions' => $transactions->count(),
                'total_quantity'     => $transactions->sum('quantity'),
            ];
        } elseif ($reportType === 'stock') {
            $query = Item::with(['category', 'unit'])->where('is_active', true);

            if ($categoryId) {
                $query->where('category_id', $categoryId);
            }

            $items = $query->orderBy('name')->get();

            $data = [
                'items'              => $items,
                'total_items'        => $items->count(),
                'normal_count'       => $items->filter(fn($item) => !$item->isLowStock() && !$item->isOutOfStock())->count(),
                'low_stock_count'    => $items->filter(fn($item) => $item->isLowStock() && !$item->isOutOfStock())->count(),
                'out_of_stock_count' => $items->filter(fn($item) => $item->isOutOfStock())->count(),
            ];
        } elseif ($reportType === 'history') {
            $query = InventoryHistory::with(['item', 'user']);

            if ($dateFrom) {
                $query->whereDate('created_at', '>=', $dateFrom);
            }
            if ($dateTo) {
                $query->whereDate('created_at', '<=', $dateTo);
            }

            $histories = $query->orderBy('created_at', 'desc')->get();

            $data = [
                'histories' => $histories,
                'total'     => $histories->count(),
            ];
        }

        return $data;
    }
}
