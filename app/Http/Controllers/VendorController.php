<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Support\Barcode;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::latest()->get();
        return view('vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('vendors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
            'barcode' => Barcode::rules(),
        ], Barcode::messages());

        Vendor::create([
            ...$request->only('name', 'address', 'phone'),
            'barcode' => Barcode::normalize($request->barcode),
        ]);

        return redirect()->route('vendors.index')->with('success', 'Vendor berhasil ditambahkan.');
    }

    public function edit(Vendor $vendor)
    {
        return view('vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
            'barcode' => Barcode::rules(exceptVendor: $vendor),
        ], Barcode::messages());

        $vendor->update([
            ...$request->only('name', 'address', 'phone'),
            'barcode' => Barcode::normalize($request->barcode) ?? Barcode::forVendor($vendor->id),
        ]);

        return redirect()->route('vendors.index')->with('success', 'Vendor berhasil diupdate.');
    }

    public function destroy(Vendor $vendor)
    {
        $vendor->delete();
        return redirect()->route('vendors.index')->with('success', 'Vendor berhasil dihapus.');
    }

    public function editStock(Vendor $vendor)
    {
        return view('vendors.edit-stock', compact('vendor'));
    }

    public function updateStock(Request $request, Vendor $vendor)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $vendor->update(['stock' => $request->stock]);

        return redirect()->route('vendors.index')->with('success', "Stok {$vendor->name} berhasil diupdate.");
    }
}
