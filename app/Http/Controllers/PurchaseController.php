<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\InventoryTransaction;
use App\Support\Barcode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Purchase::with(['vendor', 'product'])->latest();

        if ($request->vendor_id && $request->product_id) {
            $query->where('vendor_id', $request->vendor_id)
                  ->where('product_id', $request->product_id);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($query->get(['id', 'purchase_date', 'quantity', 'total_cost']));
        }

        $purchases = $query->get();
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $vendors = Vendor::orderBy('name')->get();
        $products = Product::where('category', 'ball')->orderBy('name')->get();

        // Harga per ball terakhir untuk tiap vendor+barang, untuk mengisi otomatis saat scan
        $lastPrices = Purchase::join('purchase_details', 'purchase_details.purchase_id', '=', 'purchases.id')
            ->orderBy('purchases.id')
            ->get(['purchases.vendor_id', 'purchases.product_id', 'purchase_details.unit_price'])
            ->mapWithKeys(fn ($row) => [$row->vendor_id . '-' . $row->product_id => (float) $row->unit_price]);

        $barcodes = Barcode::lookupTable();

        return view('purchases.create', compact('vendors', 'products', 'lastPrices', 'barcodes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'product_id' => 'required|exists:products,id',
            'purchase_date' => 'required|date',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $totalCost = $request->quantity * $request->unit_price;

            $purchase = Purchase::create([
                'vendor_id' => $request->vendor_id,
                'product_id' => $request->product_id,
                'purchase_date' => $request->purchase_date,
                'quantity' => $request->quantity,
                'total_cost' => $totalCost,
                'notes' => $request->notes,
            ]);

            PurchaseDetail::create([
                'purchase_id' => $purchase->id,
                'unit_price' => $request->unit_price,
                'quantity' => $request->quantity,
                'subtotal' => $totalCost,
            ]);

            $lastBalance = InventoryTransaction::where('product_id', $request->product_id)
                ->latest('id')->value('running_balance') ?? 0;

            InventoryTransaction::create([
                'product_id' => $request->product_id,
                'transaction_type' => 'purchase',
                'reference_id' => $purchase->id,
                'reference_type' => Purchase::class,
                'quantity' => $request->quantity,
                'running_balance' => $lastBalance + $request->quantity,
            ]);
        });

        return redirect()->route('purchases.index')->with('success', 'Pembelian berhasil dicatat.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['vendor', 'product', 'details']);
        return view('purchases.show', compact('purchase'));
    }

    public function destroy(Purchase $purchase)
    {
        DB::transaction(function () use ($purchase) {
            InventoryTransaction::where('reference_type', Purchase::class)
                ->where('reference_id', $purchase->id)->delete();
            $purchase->delete();
        });

        return redirect()->route('purchases.index')->with('success', 'Pembelian berhasil dihapus.');
    }
}
