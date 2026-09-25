<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\InventoryTransaction;
use App\Support\Barcode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::latest()->get();
        $barcodes = Barcode::lookupTable();
        return view('sales.index', compact('sales', 'barcodes'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        $barcodes = Barcode::lookupTable();
        return view('sales.create', compact('products', 'barcodes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sale_date' => 'required|date',
            'customer_name' => 'nullable|string|max:255',
            'payment_method' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $totalAmount = 0;
            foreach ($request->items as $item) {
                $totalAmount += $item['quantity'] * $item['unit_price'];
            }

            $sale = Sale::create([
                'sale_date' => $request->sale_date,
                'customer_name' => $request->customer_name,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'notes' => $request->notes,
            ]);

            foreach ($request->items as $item) {
                $subtotal = $item['quantity'] * $item['unit_price'];

                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $subtotal,
                ]);

                $lastBalance = InventoryTransaction::where('product_id', $item['product_id'])
                    ->latest('id')->value('running_balance') ?? 0;

                InventoryTransaction::create([
                    'product_id' => $item['product_id'],
                    'transaction_type' => 'sale',
                    'reference_id' => $sale->id,
                    'reference_type' => Sale::class,
                    'quantity' => -$item['quantity'],
                    'running_balance' => $lastBalance - $item['quantity'],
                ]);
            }
        });

        return redirect()->route('sales.index')->with('success', 'Penjualan berhasil dicatat.');
    }

    public function show(Sale $sale)
    {
        $sale->load('details.product');
        return view('sales.show', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        DB::transaction(function () use ($sale) {
            InventoryTransaction::where('reference_type', Sale::class)
                ->where('reference_id', $sale->id)->delete();
            $sale->delete();
        });

        return redirect()->route('sales.index')->with('success', 'Penjualan berhasil dihapus.');
    }
}
