<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\Product;
use App\Models\VendorRepackConfig;
use Illuminate\Http\Request;

class VendorRepackConfigController extends Controller
{
    public function index()
    {
        $configs = VendorRepackConfig::with(['vendor', 'product'])->latest()->get();
        return view('vendor-repack-configs.index', compact('configs'));
    }

    public function create()
    {
        $vendors = Vendor::orderBy('name')->get();
        $products = Product::where('category', 'ball')->orderBy('name')->get();
        return view('vendor-repack-configs.create', compact('vendors', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'product_id' => 'required|exists:products,id',
            'qty_7000' => 'required|integer|min:0',
            'qty_2000' => 'required|integer|min:0',
        ]);

        VendorRepackConfig::create($request->only('vendor_id', 'product_id', 'qty_7000', 'qty_2000'));

        return redirect()->route('vendor-repack-configs.index')->with('success', 'Konfigurasi repack berhasil ditambahkan.');
    }

    public function edit(VendorRepackConfig $vendor_repack_config)
    {
        $vendors = Vendor::orderBy('name')->get();
        $products = Product::where('category', 'ball')->orderBy('name')->get();
        return view('vendor-repack-configs.edit', compact('vendor_repack_config', 'vendors', 'products'));
    }

    public function update(Request $request, VendorRepackConfig $vendor_repack_config)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'product_id' => 'required|exists:products,id',
            'qty_7000' => 'required|integer|min:0',
            'qty_2000' => 'required|integer|min:0',
        ]);

        $vendor_repack_config->update($request->only('vendor_id', 'product_id', 'qty_7000', 'qty_2000'));

        return redirect()->route('vendor-repack-configs.index')->with('success', 'Konfigurasi repack berhasil diupdate.');
    }

    public function destroy(VendorRepackConfig $vendor_repack_config)
    {
        $vendor_repack_config->delete();
        return redirect()->route('vendor-repack-configs.index')->with('success', 'Konfigurasi repack berhasil dihapus.');
    }
}
