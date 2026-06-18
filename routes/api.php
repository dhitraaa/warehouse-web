<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\UnitController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\InventoryHistoryController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ReportController;
// // ── Handle CORS Preflight ────────────────────────────────
// Route::options('/{any}', function() {
//     return response()->json([], 200);
// })->where('any', '.*');

// ── Public ──────────────────────────────────────────────
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);


// ── Protected ────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::get('/profile',  [AuthController::class, 'profile']);
    Route::post('/logout',  [AuthController::class, 'logout']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Master Data
    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('units',      UnitController::class);
    Route::apiResource('items',      ItemController::class);

    // Item Tracking
    Route::get('/items/{id}/track',   [InventoryHistoryController::class, 'trackItem']);
    Route::get('/items/{id}/summary', [InventoryHistoryController::class, 'summaryItem']);

    // Transactions
    Route::apiResource('transactions', TransactionController::class)
        ->only(['index', 'show', 'store']); // tidak ada update & delete

    // Inventory History & Tracking
    Route::get('/inventory-histories/timeline',  [InventoryHistoryController::class, 'timeline']);
    Route::get('/inventory-histories/mutations', [InventoryHistoryController::class, 'trackMutations']);
    Route::get('/inventory-histories',           [InventoryHistoryController::class, 'index']);
    Route::get('/inventory-histories/{id}',      [InventoryHistoryController::class, 'show']);

    // Reports
    Route::prefix('reports')->group(function () {
        Route::get('/goods-in',  [ReportController::class, 'goodsIn']);
        Route::get('/goods-out', [ReportController::class, 'goodsOut']);
        Route::get('/stock',     [ReportController::class, 'stock']);
        Route::get('/history',   [ReportController::class, 'history']);
    });
});