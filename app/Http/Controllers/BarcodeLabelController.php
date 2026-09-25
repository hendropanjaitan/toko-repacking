<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Vendor;

class BarcodeLabelController extends Controller
{
    public function index()
    {
        $vendors = Vendor::whereNotNull('barcode')->orderBy('name')->get();
        $products = Product::whereNotNull('barcode')->orderBy('category')->orderBy('name')->get();

        return view('barcodes.index', compact('vendors', 'products'));
    }
}
