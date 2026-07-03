<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function purchases(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');

        $purchases = Purchase::with(['vendor', 'product'])
            ->whereBetween('purchase_date', [$startDate, $endDate])
            ->latest('purchase_date')
            ->get();

        $totalCost = $purchases->sum('total_cost');

        return view('reports.purchases', compact('purchases', 'totalCost', 'startDate', 'endDate'));
    }

    public function sales(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');

        $sales = Sale::with('details.product')
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->latest('sale_date')
            ->get();

        $totalRevenue = $sales->sum('total_amount');

        return view('reports.sales', compact('sales', 'totalRevenue', 'startDate', 'endDate'));
    }

    public function profit(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');

        $vendors = Vendor::with(['purchases' => function ($q) use ($startDate, $endDate) {
            $q->whereBetween('purchase_date', [$startDate, $endDate]);
        }])->get();

        $vendorProfits = $vendors->map(function ($vendor) {
            $totalCost = $vendor->purchases->sum('total_cost');
            $productIds = $vendor->purchases->pluck('product_id')->unique();

            return [
                'vendor' => $vendor,
                'total_cost' => $totalCost,
            ];
        });

        $totalSales = Sale::whereBetween('sale_date', [$startDate, $endDate])->sum('total_amount');
        $totalPurchases = Purchase::whereBetween('purchase_date', [$startDate, $endDate])->sum('total_cost');
        $totalProfit = $totalSales - $totalPurchases;

        return view('reports.profit', compact('vendorProfits', 'totalSales', 'totalPurchases', 'totalProfit', 'startDate', 'endDate'));
    }
}
