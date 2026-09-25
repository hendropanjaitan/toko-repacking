<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BarcodeLabelController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\RepackingController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ReportController;

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('stock-status', [DashboardController::class, 'stockStatus'])->name('stock-status');
    Route::get('dashboard-data/{month}', [DashboardController::class, 'dashboardData'])->name('dashboard-data');

    Route::resource('vendors', VendorController::class)->except(['show']);
    Route::get('vendors/{vendor}/edit-stock', [VendorController::class, 'editStock'])->name('vendors.edit-stock');
    Route::put('vendors/{vendor}/update-stock', [VendorController::class, 'updateStock'])->name('vendors.update-stock');

    Route::resource('products', ProductController::class)->except(['show']);
    Route::get('barcodes', [BarcodeLabelController::class, 'index'])->name('barcodes.index');

    Route::resource('purchases', PurchaseController::class)->except(['edit', 'update']);
    Route::resource('repackings', RepackingController::class)->except(['edit', 'update']);
    Route::resource('sales', SaleController::class)->except(['edit', 'update']);

    Route::get('stock', [StockController::class, 'index'])->name('stock.index');
    Route::get('stock/{product}/history', [StockController::class, 'history'])->name('stock.history');

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('purchases', [ReportController::class, 'purchases'])->name('purchases');
        Route::get('sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('profit', [ReportController::class, 'profit'])->name('profit');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
