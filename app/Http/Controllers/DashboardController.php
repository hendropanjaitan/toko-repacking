<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Ekspresi SQL untuk mengambil bulan (YYYY-MM) dari created_at.
     * Postgres tetap memakai TO_CHAR; sqlite (dipakai test suite) memakai strftime.
     */
    private function monthExpression(): string
    {
        return match (DB::connection()->getDriverName()) {
            'sqlite' => "strftime('%Y-%m', created_at)",
            'mysql', 'mariadb' => "DATE_FORMAT(created_at, '%Y-%m')",
            default => "TO_CHAR(created_at, 'YYYY-MM')",
        };
    }

    public function index()
    {
        $now = Carbon::now();

        $latestBalances = DB::table('inventory_transactions')
            ->select('product_id', DB::raw('MAX(id) as max_id'))
            ->groupBy('product_id')
            ->get()
            ->pluck('max_id');

        $stockPerProduct = DB::table('inventory_transactions')
            ->join('products', 'products.id', '=', 'inventory_transactions.product_id')
            ->whereIn('inventory_transactions.id', $latestBalances)
            ->select('products.category', 'inventory_transactions.running_balance')
            ->get();

        $totalStokBall = $stockPerProduct->where('category', 'ball')->sum('running_balance');
        $totalRepackSedang = $stockPerProduct->where('category', 'repack_7000')->sum('running_balance');
        $totalRepackKecil = $stockPerProduct->where('category', 'repack_2000')->sum('running_balance');

        $availableMonths = DB::table('inventory_transactions')
            ->selectRaw($this->monthExpression() . ' as month')
            ->distinct()
            ->orderBy('month', 'desc')
            ->pluck('month');

        return view('dashboard', compact(
            'totalStokBall',
            'totalRepackSedang',
            'totalRepackKecil',
            'availableMonths'
        ));
    }

    public function dashboardData($month)
    {
        $start = Carbon::parse($month . '-01')->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $transactions = DB::table('inventory_transactions')
            ->join('products', 'products.id', '=', 'inventory_transactions.product_id')
            ->where('inventory_transactions.created_at', '>=', $start)
            ->where('inventory_transactions.created_at', '<=', $end)
            ->select('products.category', 'inventory_transactions.transaction_type', DB::raw('SUM(ABS(inventory_transactions.quantity)) as total_qty'))
            ->groupBy('products.category', 'inventory_transactions.transaction_type')
            ->get();

        $ballIn = $transactions->where('category', 'ball')->where('transaction_type', 'purchase')->sum('total_qty');
        $ballOut = $transactions->where('category', 'ball')->where('transaction_type', 'repack_out')->sum('total_qty');
        $ballRemain = max($ballIn - $ballOut, 0);

        $sedangIn = $transactions->where('category', 'repack_7000')->where('transaction_type', 'repack_in')->sum('total_qty');
        $sedangOut = $transactions->where('category', 'repack_7000')->where('transaction_type', 'sale')->sum('total_qty');
        $sedangRemain = max($sedangIn - $sedangOut, 0);

        $kecilIn = $transactions->where('category', 'repack_2000')->where('transaction_type', 'repack_in')->sum('total_qty');
        $kecilOut = $transactions->where('category', 'repack_2000')->where('transaction_type', 'sale')->sum('total_qty');
        $kecilRemain = max($kecilIn - $kecilOut, 0);

        $dailyItemsSold = DB::table('sales_details')
            ->join('sales', 'sales.id', '=', 'sales_details.sale_id')
            ->join('products', 'products.id', '=', 'sales_details.product_id')
            ->select('sales.sale_date', 'products.category', DB::raw('SUM(sales_details.quantity) as total_qty'))
            ->where('sales.sale_date', '>=', $start->format('Y-m-d'))
            ->where('sales.sale_date', '<=', $end->format('Y-m-d'))
            ->groupBy('sales.sale_date', 'products.category')
            ->orderBy('sales.sale_date')
            ->get();

        $dates = $dailyItemsSold->pluck('sale_date')->unique()->sort()->values();
        $ballData = collect();
        $repack7000Data = collect();
        $repack2000Data = collect();

        foreach ($dates as $date) {
            $dayItems = $dailyItemsSold->where('sale_date', $date);
            $ballData->push($dayItems->where('category', 'ball')->sum('total_qty'));
            $repack7000Data->push($dayItems->where('category', 'repack_7000')->sum('total_qty'));
            $repack2000Data->push($dayItems->where('category', 'repack_2000')->sum('total_qty'));
        }

        return response()->json([
            'pie' => [
                'ball' => ['tersisa' => $ballRemain, 'terjual' => $ballOut],
                'repack_7000' => ['tersisa' => $sedangRemain, 'terjual' => $sedangOut],
                'repack_2000' => ['tersisa' => $kecilRemain, 'terjual' => $kecilOut],
            ],
            'bar' => [
                'labels' => $dates->map(fn($d) => Carbon::parse($d)->format('d M'))->toArray(),
                'ball' => $ballData->toArray(),
                'repack_7000' => $repack7000Data->toArray(),
                'repack_2000' => $repack2000Data->toArray(),
            ],
            'ball_stock' => $ballRemain,
            'sedang_stock' => $sedangRemain,
            'kecil_stock' => $kecilRemain,
        ]);
    }

    public function stockStatus()
    {
        $latestBalances = DB::table('inventory_transactions')
            ->select('product_id', DB::raw('MAX(id) as max_id'))
            ->groupBy('product_id')
            ->get()
            ->pluck('max_id');

        $stockPerProduct = DB::table('inventory_transactions')
            ->join('products', 'products.id', '=', 'inventory_transactions.product_id')
            ->whereIn('inventory_transactions.id', $latestBalances)
            ->select('products.category', 'inventory_transactions.running_balance')
            ->get();

        $repack7000 = $stockPerProduct->where('category', 'repack_7000')->sum('running_balance');
        $repack2000 = $stockPerProduct->where('category', 'repack_2000')->sum('running_balance');

        return response()->json([
            'repack_7000' => [
                'stock' => $repack7000,
                'threshold' => 5,
                'alert' => $repack7000 < 5,
            ],
            'repack_2000' => [
                'stock' => $repack2000,
                'threshold' => 10,
                'alert' => $repack2000 < 10,
            ],
        ]);
    }
}
