<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\Product;
use App\Models\Repacking;
use App\Models\RepackingDetail;
use App\Models\InventoryTransaction;
use App\Support\Barcode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RepackingController extends Controller
{
    public function index()
    {
        $repackings = Repacking::with(['vendor', 'product'])->latest()->get();
        return view('repackings.index', compact('repackings'));
    }

    public function create()
    {
        $vendors = Vendor::orderBy('name')->get();
        $products = Product::where('category', 'ball')->orderBy('name')->get();
        $barcodes = Barcode::lookupTable();
        return view('repackings.create', compact('vendors', 'products', 'barcodes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'product_id' => 'required|exists:products,id',
            'repacking_date' => 'required|date',
            'ball_quantity' => 'required|integer|min:1',
            'qty_7000' => 'required|integer|min:0',
            'qty_2000' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $repacking = Repacking::create([
                'purchase_id' => null,
                'vendor_id' => $request->vendor_id,
                'product_id' => $request->product_id,
                'repacking_date' => $request->repacking_date,
                'ball_quantity' => $request->ball_quantity,
                'notes' => $request->notes,
            ]);

            if ($request->qty_7000 > 0) {
                $product7000 = Product::where('category', 'repack_7000')->first();
                if ($product7000) {
                    RepackingDetail::create([
                        'repacking_id' => $repacking->id,
                        'product_id' => $product7000->id,
                        'quantity' => $request->qty_7000,
                        'unit_price' => 7000,
                    ]);

                    $lastBalance = InventoryTransaction::where('product_id', $product7000->id)
                        ->latest('id')->value('running_balance') ?? 0;
                    InventoryTransaction::create([
                        'product_id' => $product7000->id,
                        'transaction_type' => 'repack_in',
                        'reference_id' => $repacking->id,
                        'reference_type' => Repacking::class,
                        'quantity' => $request->qty_7000,
                        'running_balance' => $lastBalance + $request->qty_7000,
                    ]);
                }
            }

            if ($request->qty_2000 > 0) {
                $product2000 = Product::where('category', 'repack_2000')->first();
                if ($product2000) {
                    RepackingDetail::create([
                        'repacking_id' => $repacking->id,
                        'product_id' => $product2000->id,
                        'quantity' => $request->qty_2000,
                        'unit_price' => 2000,
                    ]);

                    $lastBalance = InventoryTransaction::where('product_id', $product2000->id)
                        ->latest('id')->value('running_balance') ?? 0;
                    InventoryTransaction::create([
                        'product_id' => $product2000->id,
                        'transaction_type' => 'repack_in',
                        'reference_id' => $repacking->id,
                        'reference_type' => Repacking::class,
                        'quantity' => $request->qty_2000,
                        'running_balance' => $lastBalance + $request->qty_2000,
                    ]);
                }
            }

            $lastBallBalance = InventoryTransaction::where('product_id', $request->product_id)
                ->latest('id')->value('running_balance') ?? 0;
            InventoryTransaction::create([
                'product_id' => $request->product_id,
                'transaction_type' => 'repack_out',
                'reference_id' => $repacking->id,
                'reference_type' => Repacking::class,
                'quantity' => -$request->ball_quantity,
                'running_balance' => $lastBallBalance - $request->ball_quantity,
            ]);
        });

        return redirect()->route('repackings.index')->with('success', 'Repacking berhasil dicatat.');
    }

    public function show(Repacking $repacking)
    {
        $repacking->load(['vendor', 'product', 'details.product']);
        return view('repackings.show', compact('repacking'));
    }

    public function destroy(Repacking $repacking)
    {
        DB::transaction(function () use ($repacking) {
            InventoryTransaction::where('reference_type', Repacking::class)
                ->where('reference_id', $repacking->id)->delete();
            $repacking->delete();
        });

        return redirect()->route('repackings.index')->with('success', 'Repacking berhasil dihapus.');
    }
}
