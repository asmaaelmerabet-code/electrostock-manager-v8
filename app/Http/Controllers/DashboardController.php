<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();
        $weekStart = now()->startOfWeek();
        $monthStart = now()->startOfMonth();

        $dailyProfit = Sale::where('sold_at', '>=', $today)->sum('total_profit');
        $weeklyProfit = Sale::where('sold_at', '>=', $weekStart)->sum('total_profit');
        $monthlyProfit = Sale::where('sold_at', '>=', $monthStart)->sum('total_profit');

        $dailyRevenue = Sale::where('sold_at', '>=', $today)->sum('total_amount');
        $weeklyRevenue = Sale::where('sold_at', '>=', $weekStart)->sum('total_amount');
        $monthlyRevenue = Sale::where('sold_at', '>=', $monthStart)->sum('total_amount');

        $lowStockProducts = Product::with(['category', 'brand'])
            ->lowStock()
            ->orderBy('stock_quantity')
            ->take(10)
            ->get();

        $bestProducts = DB::table('sale_items')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(sale_items.quantity) as sold_qty'))
            ->groupBy('products.name')
            ->orderByDesc('sold_qty')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'dailyProfit',
            'weeklyProfit',
            'monthlyProfit',
            'dailyRevenue',
            'weeklyRevenue',
            'monthlyRevenue',
            'lowStockProducts',
            'bestProducts'
        ));
    }
}
