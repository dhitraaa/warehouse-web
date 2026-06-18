<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth
Route::get('/login', [Web\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [Web\AuthController::class, 'login']);
Route::post('/logout', [Web\AuthController::class, 'logout'])->name('logout');

// Registration routes (public)
Route::get('/register', [Web\RegisterController::class, 'showForm'])->name('register.form');
Route::post('/register', [Web\RegisterController::class, 'submit'])->name('register.submit');

// Protected routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [Web\DashboardController::class, 'index'])->name('dashboard');

    // Master Data
    Route::resource('items', Web\ItemController::class);
    Route::resource('categories', Web\CategoryController::class);
    Route::resource('units', Web\UnitController::class);

    // Monitoring
    Route::get('stocks', [Web\StockController::class, 'index'])->name('stocks.index');
    Route::get('goods-ins', [Web\GoodsInController::class, 'index'])->name('goods-ins.index');
    Route::get('goods-outs', [Web\GoodsOutController::class, 'index'])->name('goods-outs.index');
    Route::get('mutations', [Web\MutationController::class, 'index'])->name('mutations.index');
    Route::get('histories', [Web\HistoryController::class, 'index'])->name('histories.index');

    // Reports
    Route::get('reports', [Web\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/goods-in', [Web\ReportController::class, 'goodsIn'])->name('reports.goods-in');
    Route::get('reports/goods-out', [Web\ReportController::class, 'goodsOut'])->name('reports.goods-out');
    Route::get('reports/stock', [Web\ReportController::class, 'stock'])->name('reports.stock');
    Route::get('reports/history', [Web\ReportController::class, 'history'])->name('reports.history');
    Route::get('reports/export/{type}', [Web\ReportController::class, 'export'])->name('reports.export');
});
