<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Barcode;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:ball,repack_7000,repack_2000',
            'description' => 'nullable|string',
            'default_price' => 'required|numeric|min:0',
            'barcode' => Barcode::rules(),
        ], Barcode::messages());

        Product::create([
            ...$request->only('name', 'category', 'description', 'default_price'),
            'barcode' => Barcode::normalize($request->barcode),
        ]);

        return redirect()->route('products.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:ball,repack_7000,repack_2000',
            'description' => 'nullable|string',
            'default_price' => 'required|numeric|min:0',
            'barcode' => Barcode::rules(exceptProduct: $product),
        ], Barcode::messages());

        $product->update([
            ...$request->only('name', 'category', 'description', 'default_price'),
            'barcode' => Barcode::normalize($request->barcode) ?? Barcode::forProduct($product->id),
        ]);

        return redirect()->route('products.index')->with('success', 'Barang berhasil diupdate.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Barang berhasil dihapus.');
    }
}
