<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $products = Product::with('inventoryTransactions')->get();

        $stockData = $products->map(function ($product) {
            $lastTransaction = $product->inventoryTransactions()->latest('id')->first();
            $balance = $lastTransaction ? $lastTransaction->running_balance : 0;

            return [
                'product' => $product,
                'balance' => $balance,
            ];
        });

        return view('stock.index', compact('stockData'));
    }

    public function history(Product $product)
    {
        $transactions = InventoryTransaction::where('product_id', $product->id)
            ->latest('id')
            ->get();

        return view('stock.history', compact('product', 'transactions'));
    }
}
